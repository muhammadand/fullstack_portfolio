<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\ServiceOrder;
use App\Services\QrisPaymentService;
use App\Support\DemoWebsite;
use App\Support\ServiceCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Throwable;

/**
 * API Scalify Office untuk closing jasa website, automation & konten autopilot lewat WhatsApp:
 *   GET  /api/scalify-office/services                          → katalog paket + aturan diskon
 *   POST /api/scalify-office/service-quotes                    → hitung penawaran + pesan WA siap kirim (tidak disimpan)
 *   POST /api/scalify-office/service-orders                    → buat order + QRIS DP/lunas
 *   POST /api/scalify-office/service-orders/{orderId}/confirm  → owner sudah cek uang masuk → tagihan berjalan lunas
 *   POST /api/scalify-office/service-orders/{orderId}/settlement → QRIS pelunasan sisa setelah DP
 *   GET  /api/scalify-office/service-orders/{orderId}          → status order
 *   POST /api/scalify-office/demo-websites                     → demo website untuk prospek (template kategori / umum)
 *
 * Dijaga middleware ScalifyOfficeToken (Bearer SCALIFY_OFFICE_TOKEN).
 */
class ScalifyOfficeServiceController extends Controller
{
    public function catalog(): JsonResponse
    {
        return response()->json(['success' => true, 'data' => ServiceCatalog::catalog()]);
    }

    public function quote(Request $request): JsonResponse
    {
        $v = $this->validateQuote($request);

        try {
            $quote = ServiceCatalog::quote($v['packages'], $v['payment_type'] ?? 'dp', (int) ($v['extra_discount_percent'] ?? 0), $v['business_name'] ?? '');
        } catch (InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json(['success' => true, 'data' => $quote]);
    }

    public function store(Request $request): JsonResponse
    {
        $v = $this->validateQuote($request, true);

        try {
            $quote = ServiceCatalog::quote($v['packages'], $v['payment_type'] ?? 'dp', (int) ($v['extra_discount_percent'] ?? 0), $v['business_name']);
        } catch (InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        $name = trim($v['customer_name'] ?? '') ?: $v['business_name'];

        try {
            [$customer] = Customer::findOrCreateByPhone($v['phone'], Customer::SOURCE_SERVICE, $name);

            $order = ServiceOrder::create([
                'order_id' => 'SVC-'.date('ymd').'-'.strtoupper(Str::random(5)),
                'customer_id' => $customer->id,
                'business_name' => $v['business_name'],
                'customer_name' => $name,
                'phone' => $v['phone'],
                'items' => $quote['items'],
                'subtotal' => $quote['subtotal'],
                'discount' => $quote['bundle_discount'] + $quote['extra_discount'],
                'total' => $quote['total'],
                'payment_type' => $quote['payment_type'],
                'invoice_stage' => $quote['payment_type'],
                'invoice_amount' => $quote['amount_due_now'],
                'quote' => $quote,
                'notes' => $v['notes'] ?? null,
            ]);

            if ($failed = $this->issueQris($order)) {
                $order->update(['payment_status' => ServiceOrder::STATUS_FAILED]);

                return $failed;
            }

            return response()->json(['success' => true, 'data' => $this->present($order->fresh()) + ['wa_message' => $quote['wa_message']]], 201);
        } catch (Throwable $e) {
            Log::error('ScalifyOffice service order gagal: '.$e->getMessage());

            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat membuat order'], 500);
        }
    }

    public function confirm(string $orderId): JsonResponse
    {
        $result = DB::transaction(function () use ($orderId) {
            $order = ServiceOrder::where('order_id', $orderId)->lockForUpdate()->first();
            if (! $order) {
                return null;
            }
            // Idempoten: tagihan yang sudah lunas tidak dihitung dua kali.
            if ($order->invoice_status !== 'paid' && $order->payment_status !== ServiceOrder::STATUS_FAILED) {
                $paid = min($order->total, $order->paid_amount + $order->invoice_amount);
                $fullyPaid = $paid >= $order->total;
                $order->update([
                    'paid_amount' => $paid,
                    'invoice_status' => 'paid',
                    'payment_status' => $fullyPaid ? ServiceOrder::STATUS_PAID : ServiceOrder::STATUS_DP_PAID,
                    'dp_paid_at' => $order->dp_paid_at ?? ($order->invoice_stage === 'dp' ? now() : null),
                    'paid_at' => $fullyPaid ? now() : null,
                ]);
            }

            return $order;
        });

        if (! $result) {
            return response()->json(['success' => false, 'message' => 'Order tidak ditemukan'], 404);
        }
        if ($result->payment_status === ServiceOrder::STATUS_FAILED) {
            return response()->json(['success' => false, 'message' => 'Order gagal dibuat, tidak bisa dikonfirmasi'], 422);
        }

        return response()->json(['success' => true, 'data' => $this->present($result)]);
    }

    public function settlement(string $orderId): JsonResponse
    {
        $order = ServiceOrder::where('order_id', $orderId)->first();
        if (! $order) {
            return response()->json(['success' => false, 'message' => 'Order tidak ditemukan'], 404);
        }
        if ($order->payment_status !== ServiceOrder::STATUS_DP_PAID) {
            return response()->json(['success' => false, 'message' => 'Pelunasan hanya untuk order yang sudah bayar DP dan belum lunas'], 422);
        }
        // Tagihan pelunasan yang masih berjalan dipakai ulang.
        if (! ($order->invoice_stage === 'settlement' && $order->invoice_status === 'pending')) {
            $order->update(['invoice_stage' => 'settlement', 'invoice_amount' => $order->remaining(), 'invoice_status' => 'pending']);
            if ($failed = $this->issueQris($order, '-L')) {
                $order->update(['invoice_status' => 'failed']);

                return $failed;
            }
        }

        $order->refresh();
        $message = "*Pelunasan {$order->business_name}*\nSisa pembayaran: *".ServiceCatalog::rupiah((int) $order->invoice_amount)."*\nSilakan scan QRIS berikut. Terima kasih sudah mempercayakan project ini ke Scalify Intelligence.";

        return response()->json(['success' => true, 'data' => $this->present($order) + ['wa_message' => $message]]);
    }

    /** Demo website untuk prospek: template kategori yang cocok dengan jenis usaha, atau template umum. */
    public function demoWebsite(Request $request): JsonResponse
    {
        $v = $request->validate([
            'business_name' => 'required|string|max:150',
            'phone' => 'required|string|max:30',
            'business_type' => 'nullable|string|max:120',
            'city' => 'nullable|string|max:120',
            'rating' => 'nullable|numeric|min:0|max:5',
            'reviews' => 'nullable|integer|min:0',
            'address' => 'nullable|string|max:300',
            'maps_url' => 'nullable|url|max:900',
        ]);

        $r = DemoWebsite::createFor($v);
        $p = $r['proposal'];

        return response()->json(['success' => true, 'data' => [
            'slug' => $p->slug,
            'category' => $r['category'],
            'matched' => $r['matched'],            // false = pakai template umum (jenis usaha belum punya template khusus)
            'business_type' => $v['business_type'] ?? null,
            'landing_url' => route('landing.dynamic', $p->slug),
            'proposal_url' => route('proposal.dynamic', $p->slug),
        ]], 201);
    }

    public function show(string $orderId): JsonResponse
    {
        $order = ServiceOrder::where('order_id', $orderId)->first();

        return $order
            ? response()->json(['success' => true, 'data' => $this->present($order)])
            : response()->json(['success' => false, 'message' => 'Order tidak ditemukan'], 404);
    }

    private function validateQuote(Request $request, bool $forOrder = false): array
    {
        return $request->validate([
            'packages' => 'required|array|min:1|max:3',
            'packages.*' => 'required|string|max:50',
            'payment_type' => 'nullable|in:dp,full',
            'extra_discount_percent' => 'nullable|integer|min:0|max:'.ServiceCatalog::MAX_EXTRA_DISCOUNT_PERCENT,
            'business_name' => ($forOrder ? 'required' : 'nullable').'|string|max:150',
            'customer_name' => 'nullable|string|max:100',
            'phone' => ($forOrder ? 'required' : 'nullable').'|string|max:30',
            'notes' => 'nullable|string|max:2000',
        ]);
    }

    /** Buat QRIS dinamis nominal pas untuk tagihan berjalan. Return response error, atau null bila berhasil. */
    private function issueQris(ServiceOrder $order, string $suffix = ''): ?JsonResponse
    {
        $qris = QrisPaymentService::createDynamicQris(
            $order->order_id.$suffix,
            (int) $order->invoice_amount,
            ['name' => $order->customer_name, 'phone' => $order->phone],
            'DANA',
            false // dikonfirmasi manual oleh owner
        );

        if (empty($qris['success'])) {
            $order->update(['raw_response' => $qris]);

            return response()->json(['success' => false, 'message' => $qris['message'] ?? 'Gagal membuat QRIS dinamis'], 422);
        }

        $d = $qris['data'];
        $order->update([
            'qris_payload' => $d['qris_payload'] ?? null,
            'transaction_id' => $d['id'] ?? null,
            'expires_at' => $d['expires_at'] ?? now()->addMinutes(30),
            'raw_response' => $d,
        ]);

        return null;
    }

    private function present(ServiceOrder $order): array
    {
        return [
            'order_id' => $order->order_id,
            'business_name' => $order->business_name,
            'customer_name' => $order->customer_name,
            'items' => $order->items,
            'subtotal' => (int) $order->subtotal,
            'discount' => (int) $order->discount,
            'total' => (int) $order->total,
            'payment_type' => $order->payment_type,
            'paid_amount' => (int) $order->paid_amount,
            'remaining' => $order->remaining(),
            'payment_status' => $order->payment_status,
            'invoice' => [
                'stage' => $order->invoice_stage,
                'amount' => (int) $order->invoice_amount,
                'status' => $order->invoice_status,
                'qris_payload' => $order->invoice_status === 'pending' ? $order->qris_payload : null,
                'expires_at' => optional($order->expires_at)->toIso8601String(),
            ],
            'dp_paid_at' => optional($order->dp_paid_at)->toIso8601String(),
            'paid_at' => optional($order->paid_at)->toIso8601String(),
        ];
    }
}
