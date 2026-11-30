<?php

namespace Tests\Feature;

use App\Models\ClientProposal;
use App\Support\DemoWebsite;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ScalifyOfficeDemoWebsiteTest extends TestCase
{
    use DatabaseTransactions;

    private string $token = 'test-token-scalify-office-1234567890abcdef';

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.scalify_office.token' => $this->token]);
    }

    private function demo(array $body)
    {
        return $this->withHeaders(['Authorization' => "Bearer {$this->token}", 'Accept' => 'application/json'])->postJson('/api/scalify-office/demo-websites', $body);
    }

    public function test_matcher_picks_category_or_null(): void
    {
        $this->assertSame('cafe', DemoWebsite::match('coffee shop'));
        $this->assertSame('klinik', DemoWebsite::match('Klinik Gigi'));
        $this->assertSame('sport', DemoWebsite::match('gym'));
        $this->assertNull(DemoWebsite::match('bengkel motor'));
    }

    public function test_requires_token(): void
    {
        $this->postJson('/api/scalify-office/demo-websites', ['business_name' => 'X', 'phone' => '1'])->assertStatus(401);
    }

    public function test_matched_category_demo_renders(): void
    {
        $d = $this->demo(['business_name' => 'Kopi Senja Tes', 'phone' => '6281200000001', 'business_type' => 'coffee shop', 'city' => 'Bandung'])
            ->assertCreated()->json('data');
        $this->assertTrue($d['matched']);
        $this->assertSame('cafe', $d['category']);
        $this->get(parse_url($d['landing_url'], PHP_URL_PATH))->assertOk()->assertSee('Kopi Senja Tes');
    }

    public function test_unknown_type_uses_generic_template_with_maps_data_and_is_reused(): void
    {
        $body = ['business_name' => 'Bengkel Maju Jaya Tes', 'phone' => '6281200000002', 'business_type' => 'bengkel motor', 'city' => 'Ciamis', 'rating' => 4.7, 'reviews' => 38, 'address' => 'Jl. Merdeka 1', 'maps_url' => 'https://maps.app.goo.gl/abc'];
        $d = $this->demo($body)->assertCreated()->json('data');
        $this->assertFalse($d['matched']);
        $this->assertSame('umum', $d['category']);

        $this->get(parse_url($d['landing_url'], PHP_URL_PATH))->assertOk()
            ->assertSee('Bengkel Maju Jaya Tes')->assertSee('Bengkel Motor')->assertSee('Ciamis')->assertSee('38 ulasan Google')->assertSee('wa.me/6281200000002', false);
        $this->get(parse_url($d['proposal_url'], PHP_URL_PATH))->assertOk()->assertSee('Website Gold');

        $again = $this->demo($body)->assertCreated()->json('data');
        $this->assertSame($d['slug'], $again['slug']);
        $this->assertSame(1, ClientProposal::where('wa_number', '6281200000002')->count());
    }
}
