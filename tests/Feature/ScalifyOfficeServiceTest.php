<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\ServiceOrder;
use App\Support\ServiceCatalog;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ScalifyOfficeServiceTest extends TestCase
{
    use DatabaseTransactions;

    private const TOKEN = 'office_token_1234567890_abcdefghijklmnop';

    private bool $qrisDown = false;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.scalify_office.token' => self::TOKEN]);
        Http::fake(['*' => function ($request) {
            if ($this->qrisDown) {
                return Http::response(['message' => 'down'], 500);
            }
            return Http::response(['data' => [
                'id' => 'trx_'.$request['order_id'],
                'order_id' => $request['order_id'],
                'total_amount' => $request['amount'],
                'unique_code' => 0,
                'qris_payload' => 'QRIS-'.$request['order_id'].'-'.$request['amount'],
                'expires_at' => now()->addMinutes(30)->toIso8601String(),
            ]]);
        }]);
    }

    private function api(): self
    {
        return $this->withHeader('Authorization', 'Bearer '.self::TOKEN);
    }

    private function order(array $override = []): array
    {
        return $this->api()->postJson('/api/scalify-office/service-orders', $override + [
            'business_name' => 'Klinik Sehat',
            'customer_name' => 'Bu Rina',
            'phone' => '0812-3456-7890',
            'packages' => ['website_gold', 'automation_growth'],
        ])->assertCreated()->json('data');
    }

    public function test_token_is_required(): void
    {
        $this->getJson('/api/scalify-office/services')->assertUnauthorized();
        $this->withHeader('Authorization', 'Bearer salah')->getJson('/api/scalify-office/services')->assertUnauthorized();

        config(['services.scalify_office.token' => '']);
        $this->api()->getJson('/api/scalify-office/services')->assertNotFound()->assertJsonPath('error', 'api_nonaktif');
    }

    public function test_catalog_lists_website_and_automation_packages(): void
    {
        $data = $this->api()->getJson('/api/scalify-office/services')->assertOk()->json('data');

        $this->assertSame(['website_silver', 'website_gold', 'website_diamond', 'website_platinum'], array_column($data['website'], 'code'));
        $this->assertContains('automation_growth', array_column($data['automation'], 'code'));
        $this->assertSame(1600000, collect($data['website'])->firstWhere('code', 'website_gold')['setup_price']);
        $this->assertFalse(collect($data['automation'])->firstWhere('code', 'automation_custom')['orderable']);
        $this->assertNotEmpty($data['automation_notes']);
        $this->assertSame(['konten_starter', 'konten_growth', 'konten_custom'], array_column($data['konten'], 'code'));
        $this->assertFalse(collect($data['konten'])->firstWhere('code', 'konten_custom')['orderable']);
        $this->assertNotEmpty($data['konten_notes']);
    }

    public function test_quote_with_konten_package_combines_with_website_and_automation(): void
    {
        $q = $this->api()->postJson('/api/scalify-office/service-quotes', [
            'business_name' => 'PT Maju',
            'packages' => ['website_silver', 'automation_starter', 'konten_growth'],
            'payment_type' => 'full',
        ])->assertOk()->json('data');

        $this->assertSame(700000 + 1500000 + 3000000, $q['subtotal']);
        $this->assertSame($q['total'], $q['amount_due_now']);
        $this->assertCount(5, $q['notes']); // 2 catatan automation + 3 catatan konten
        $this->assertStringContainsString('Konten Autopilot Growth', $q['wa_message']);

        $this->api()->postJson('/api/scalify-office/service-quotes', ['packages' => ['konten_starter', 'konten_growth']])->assertStatus(422);
        $this->api()->postJson('/api/scalify-office/service-quotes', ['packages' => ['konten_custom']])->assertStatus(422);
    }

    public function test_quote_applies_bundle_discount_and_dp(): void
    {
        $q = $this->api()->postJson('/api/scalify-office/service-quotes', [
            'packages' => ['website_gold', 'automation_growth'], 'business_name' => 'Klinik Sehat',
        ])->assertOk()->json('data');

        // 1.600.000 + 3.500.000, bundling 20% x 3.500.000 = 700.000
        $this->assertSame(5100000, $q['subtotal']);
        $this->assertSame(700000, $q['bundle_discount']);
        $this->assertSame(4400000, $q['total']);
        $this->assertSame(2200000, $q['amount_due_now']);
        $this->assertSame(2200000, $q['remaining_after_payment']);
        $this->assertStringContainsString('Klinik Sehat', $q['wa_message']);
        $this->assertStringContainsString('Rp4.400.000', $q['wa_message']);
        $this->assertStringContainsString('kabari saja', $q['wa_message']);
        $this->assertStringNotContainsString('LANJUT', $q['wa_message']);
        $this->assertCount(2, $q['notes']);
    }

    public function test_quote_without_bundle_and_with_extra_discount_rounds_dp_up(): void
    {
        // Silver tidak dapat bundling; diskon 5% dari 2.200.000 = 110.000 → total 2.090.000 → DP 1.045.000
        $q = ServiceCatalog::quote(['website_silver', 'automation_starter'], 'dp', 5);
        $this->assertSame(0, $q['bundle_discount']);
        $this->assertSame(110000, $q['extra_discount']);
        $this->assertSame(2090000, $q['total']);
        $this->assertSame(1045000, $q['amount_due_now']);

        $full = ServiceCatalog::quote(['website_diamond'], 'full');
        $this->assertSame(2000000, $full['amount_due_now']);
        $this->assertSame(0, $full['remaining_after_payment']);
        $this->assertSame([], $full['notes']);
    }

    public function test_invalid_quotes_are_rejected(): void
    {
        $post = fn (array $body) => $this->api()->postJson('/api/scalify-office/service-quotes', $body);

        $post(['packages' => ['website_gold', 'website_silver']])->assertStatus(422)->assertJsonPath('message', 'Maksimal 1 paket per kategori (website, automation, konten autopilot) per order.');
        $post(['packages' => ['automation_custom']])->assertStatus(422);
        $post(['packages' => ['tidak_ada']])->assertStatus(422);
        $post(['packages' => ['website_gold'], 'extra_discount_percent' => 30])->assertStatus(422);
    }

    public function test_full_flow_dp_confirm_settlement_confirm(): void
    {
        $data = $this->order();

        $this->assertSame('pending', $data['payment_status']);
        $this->assertSame(2200000, $data['invoice']['amount']);
        $this->assertSame('QRIS-'.$data['order_id'].'-2200000', $data['invoice']['qris_payload']);
        $this->assertStringContainsString('Klinik Sehat', $data['wa_message']);
        Http::assertSent(fn ($r) => $r['amount'] === 2200000 && $r['use_unique_code'] === false);

        $customer = Customer::find(ServiceOrder::where('order_id', $data['order_id'])->value('customer_id'));
        $this->assertSame(Customer::SOURCE_SERVICE, $customer->source);
        $this->assertSame('081234567890', $customer->phone);

        // DP masuk
        $dp = $this->api()->postJson("/api/scalify-office/service-orders/{$data['order_id']}/confirm")->assertOk()->json('data');
        $this->assertSame('dp_paid', $dp['payment_status']);
        $this->assertSame(2200000, $dp['paid_amount']);
        $this->assertSame(2200000, $dp['remaining']);
        $this->assertNotNull($dp['dp_paid_at']);
        $this->assertNull($dp['invoice']['qris_payload']);

        // Konfirmasi ganda tidak menambah pembayaran
        $this->api()->postJson("/api/scalify-office/service-orders/{$data['order_id']}/confirm")->assertJsonPath('data.paid_amount', 2200000);

        // Pelunasan
        $settle = $this->api()->postJson("/api/scalify-office/service-orders/{$data['order_id']}/settlement")->assertOk()->json('data');
        $this->assertSame('settlement', $settle['invoice']['stage']);
        $this->assertSame(2200000, $settle['invoice']['amount']);
        $this->assertSame('QRIS-'.$data['order_id'].'-L-2200000', $settle['invoice']['qris_payload']);
        $this->assertStringContainsString('Rp2.200.000', $settle['wa_message']);

        $paid = $this->api()->postJson("/api/scalify-office/service-orders/{$data['order_id']}/confirm")->assertOk()->json('data');
        $this->assertSame('paid', $paid['payment_status']);
        $this->assertSame(4400000, $paid['paid_amount']);
        $this->assertSame(0, $paid['remaining']);
        $this->assertNotNull($paid['paid_at']);

        $this->api()->postJson("/api/scalify-office/service-orders/{$data['order_id']}/settlement")->assertStatus(422);
        $this->api()->getJson("/api/scalify-office/service-orders/{$data['order_id']}")->assertOk()->assertJsonPath('data.payment_status', 'paid');
    }

    public function test_full_payment_is_paid_after_one_confirm(): void
    {
        $data = $this->order(['packages' => ['website_silver'], 'payment_type' => 'full']);
        $this->assertSame(700000, $data['invoice']['amount']);

        $paid = $this->api()->postJson("/api/scalify-office/service-orders/{$data['order_id']}/confirm")->json('data');
        $this->assertSame('paid', $paid['payment_status']);
        $this->assertNull($paid['dp_paid_at']);
    }

    public function test_settlement_requires_dp_paid_and_unknown_order_is_404(): void
    {
        $data = $this->order();
        $this->api()->postJson("/api/scalify-office/service-orders/{$data['order_id']}/settlement")->assertStatus(422);
        $this->api()->getJson('/api/scalify-office/service-orders/SVC-TIDAK-ADA')->assertNotFound();
        $this->api()->postJson('/api/scalify-office/service-orders/SVC-TIDAK-ADA/confirm')->assertNotFound();
    }

    public function test_qris_failure_marks_order_failed(): void
    {
        $this->qrisDown = true;

        $this->api()->postJson('/api/scalify-office/service-orders', [
            'business_name' => 'Toko A', 'phone' => '0811111111', 'packages' => ['website_gold'],
        ])->assertStatus(422);

        $order = ServiceOrder::where('business_name', 'Toko A')->latest('id')->firstOrFail();
        $this->assertSame('failed', $order->payment_status);
        $this->api()->postJson("/api/scalify-office/service-orders/{$order->order_id}/confirm")->assertStatus(422);
    }

    public function test_client_proposal_defaults_follow_the_catalog(): void
    {
        $proposal = new \App\Models\ClientProposal();
        $this->assertSame(ServiceCatalog::setupPrice('website_gold'), $proposal->gold_price);
        $this->assertSame(3000000, $proposal->platinum_price);
    }
}
