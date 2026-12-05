<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ClientProposalController;

// Endpoint Webhook untuk menerima data dari Scraper WhatsApp
Route::post('/webhook/scraper-client', [ClientProposalController::class, 'handleWebhook']);

// Endpoint Webhook / Callback Pembayaran (Midtrans & Gateways)
use App\Http\Controllers\PaymentCallbackController;
use App\Services\ScalifyPayService;

Route::post('/webhook/payment', [PaymentCallbackController::class, 'handleWebhook']);
Route::match(['get', 'post'], '/v1/payments/webhook', [PaymentCallbackController::class, 'handleWebhook']);
Route::match(['get', 'post'], '/payments/webhook', [PaymentCallbackController::class, 'handleWebhook']);

// Endpoint API Baru Pembayaran Scalify Pay (charge via pay.scalifyintellegence.my.id)
Route::post('/payments/charge', function (Request $request) {
    $result = ScalifyPayService::charge($request->all());
    $status = !empty($result['success']) ? 200 : ($result['http_status'] ?? 422);
    return response()->json($result, $status);
});

// Endpoint API publik: masukkan artikel blog dari luar (AI riset konten). Tanpa kunci, dibatasi 30 request/menit per IP.
use App\Http\Controllers\Api\BlogApiController;

Route::post('/blogs', [BlogApiController::class, 'store'])->middleware('throttle:30,1')->name('api.blogs.store');

// Endpoint API untuk Bulk Insert Student Leads
use App\Http\Controllers\Api\StudentLeadApiController;

Route::post('/student-leads/bulk', [StudentLeadApiController::class, 'bulkStore']);

// Endpoint API untuk Digital Products
use App\Http\Controllers\Api\DigitalProductApiController;

// Digiflazz API Routes (File Terpisah: routes/digiflazz.php)
require __DIR__ . '/digiflazz.php';

Route::get('/digital-products', [DigitalProductApiController::class, 'index']);
Route::post('/digital-products', [DigitalProductApiController::class, 'store']);
Route::post('/digital-products/bulk', [DigitalProductApiController::class, 'bulkStore']);
Route::get('/digital-products/{id}', [DigitalProductApiController::class, 'show']);

// Endpoint API Koperasi (Scraper ODS NIK Kemenkop)
Route::match(['get', 'post'], '/koperasi/nik/{nik?}', [DigitalProductApiController::class, 'getByNIK']);
Route::match(['get', 'post'], '/koperasi/check-nik', [DigitalProductApiController::class, 'getByNIK']);


//extract
Route::post('/placeid/extract', [DigitalProductApiController::class, 'getPlaceId']);


// Endpoint Manual & Cron: Kirim Push Notification Harian
use App\Models\Affiliate;
use App\Notifications\DailyAffiliateReminder;
use Illuminate\Support\Facades\Notification;

Route::get('/cron/send-daily-push', function (Request $request) {
    @set_time_limit(300);
    @ini_set('max_execution_time', '300');

    // Keamanan sederhana menggunakan query parameter
    if ($request->get('secret') !== 'cuan-tiap-hari') {
        return response()->json(['error' => 'Unauthorized. Butuh parameter ?secret=cuan-tiap-hari'], 401);
    }

    // Cari affiliate yang sudah Allow Notifications
    $affiliates = Affiliate::whereHas('pushSubscriptions')->get();

    if ($affiliates->isEmpty()) {
        return response()->json([
            'success' => true,
            'message' => 'Belum ada affiliate yang mengizinkan notifikasi.'
        ]);
    }

    $count = 0;
    $failed = 0;

    foreach ($affiliates as $affiliate) {
        try {
            $affiliate->notify(new DailyAffiliateReminder());
            $count++;
        } catch (\Throwable $e) {
            $failed++;
            \Illuminate\Support\Facades\Log::warning("Gagal kirim broadcast push ke Affiliate #{$affiliate->id}: " . $e->getMessage());
        }
    }

    return response()->json([
        'success' => true,
        'message' => "Notifikasi berhasil dikirim ke {$count} affiliate" . ($failed > 0 ? " ({$failed} gagal)" : "") . "!"
    ]);
});

// API khusus Scalify Office: jual Google Review Card otomatis lewat WhatsApp (Bearer SCALIFY_OFFICE_TOKEN)
use App\Http\Controllers\Api\ScalifyOfficeReviewCardController;
Route::prefix('scalify-office')->middleware('throttle:60,1')->group(function () {
    Route::post('/review-card-orders', [ScalifyOfficeReviewCardController::class, 'store']);
    Route::post('/review-card-orders/{orderId}/confirm', [ScalifyOfficeReviewCardController::class, 'confirm']);
    Route::get('/review-card-orders/{orderId}', [ScalifyOfficeReviewCardController::class, 'show']);
});

// API Scalify Office: closing jasa website & automation (katalog, penawaran, order DP/lunas via QRIS)
use App\Http\Controllers\Api\ScalifyOfficeServiceController;
use App\Http\Middleware\ScalifyOfficeToken;
Route::prefix('scalify-office')->middleware([ScalifyOfficeToken::class, 'throttle:60,1'])->group(function () {
    Route::get('/services', [ScalifyOfficeServiceController::class, 'catalog']);
    Route::post('/service-quotes', [ScalifyOfficeServiceController::class, 'quote']);
    Route::post('/service-orders', [ScalifyOfficeServiceController::class, 'store']);
    Route::get('/service-orders/{orderId}', [ScalifyOfficeServiceController::class, 'show']);
    Route::post('/service-orders/{orderId}/confirm', [ScalifyOfficeServiceController::class, 'confirm']);
    Route::post('/service-orders/{orderId}/settlement', [ScalifyOfficeServiceController::class, 'settlement']);
    Route::post('/demo-websites', [ScalifyOfficeServiceController::class, 'demoWebsite']);
});

// Pelacak klik tombol WhatsApp ke nomor Scalify (dikirim navigator.sendBeacon dari halaman publik)
Route::post('/track/wa-click', [App\Http\Controllers\Api\WaClickController::class, 'store'])->middleware('throttle:30,1')->name('api.track.wa_click');
