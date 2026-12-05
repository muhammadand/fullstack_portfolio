<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\ClientProposal;
use App\Models\User;
use App\Models\WaClick;
use App\Support\LlmsTxt;
use App\Support\NichePages;
use App\Support\SitemapBuilder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LeadCaptureTest extends TestCase
{
    use DatabaseTransactions;

    private function blog(array $attrs = []): Blog
    {
        $user = User::first() ?? User::create(['name' => 'Admin', 'email' => 'lc_'.uniqid().'@example.com', 'password' => bcrypt('x'), 'role' => 'admin']);
        $cat = BlogCategory::create(['name' => 'LC '.uniqid(), 'slug' => 'lc-'.uniqid(), 'display_order' => 1, 'is_active' => true]);

        return Blog::create($attrs + [
            'category_id' => $cat->id, 'author_id' => $user->id, 'title' => 'Artikel Lead '.uniqid(),
            'excerpt' => 'x', 'content' => '<p>Isi.</p>', 'is_published' => true, 'published_at' => now()->subMinute(),
        ]);
    }

    public function test_every_article_has_consultation_buttons_even_without_business_category(): void
    {
        $blog = $this->blog();
        $this->assertNull($blog->business_category_id);

        $html = $this->get(route('blogs.read', $blog->slug))->assertOk()->getContent();

        $this->assertStringContainsString('Butuh website yang mendatangkan pelanggan?', $html);
        foreach (['blog-cta', 'blog-sidebar', 'blog-floating'] as $placement) {
            $this->assertStringContainsString('data-wa-placement="'.$placement.'"', $html);
        }
        $this->assertStringContainsString('https://wa.me/6285221694067?text='.rawurlencode($blog->cta()['text']), $html);
    }

    public function test_public_layout_enables_wa_tracking_for_scalify_numbers_only(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('data-wa-track data-wa-numbers="6285221694067,6287761036385,6285254009888"', $html);
        $this->assertStringContainsString("import './wa-tracking';", file_get_contents(resource_path('js/app.js')));
    }

    public function test_wa_click_is_recorded_with_page_type_and_source(): void
    {
        $this->postJson('/api/track/wa-click', [
            'path' => '/s/blog/biaya-website?x=1', 'title' => 'Biaya Website UMKM', 'placement' => 'Blog CTA',
            'number' => '6285221694067', 'referrer' => 'https://www.google.com/search?q=x', 'utm_source' => 'google-ads',
        ])->assertNoContent();

        $click = WaClick::latest('id')->firstOrFail();
        $this->assertSame('/s/blog/biaya-website', $click->page_path);
        $this->assertSame('blog', $click->page_type);
        $this->assertSame('blog-cta', $click->placement);
        $this->assertSame('www.google.com', $click->referrer_host);
        $this->assertSame('google-ads', $click->utm_source);
    }

    public function test_beacon_text_plain_body_is_accepted(): void
    {
        $before = WaClick::count();
        $this->call('POST', '/api/track/wa-click', [], [], [], ['CONTENT_TYPE' => 'text/plain'],
            json_encode(['path' => '/jasa-pembuatan-website/klinik', 'number' => '6285221694067']))->assertNoContent();

        $this->assertSame($before + 1, WaClick::count());
        $this->assertSame('jasa', WaClick::latest('id')->value('page_type'));
    }

    public function test_clicks_to_other_numbers_or_from_bots_are_ignored(): void
    {
        $before = WaClick::count();
        $this->postJson('/api/track/wa-click', ['path' => '/', 'number' => '628111111111'])->assertNoContent();
        $this->withHeader('User-Agent', 'Googlebot/2.1')->postJson('/api/track/wa-click', ['path' => '/', 'number' => '6285221694067'])->assertNoContent();
        $this->postJson('/api/track/wa-click', ['number' => '6285221694067'])->assertNoContent();

        $this->assertSame($before, WaClick::count());
    }

    public function test_admin_report_lists_top_pages(): void
    {
        $admin = User::create(['name' => 'Adm', 'email' => 'adm_'.uniqid().'@example.com', 'password' => bcrypt('x'), 'role' => 'admin']);
        WaClick::create(['page_path' => '/jasa-pembuatan-website/cafe', 'page_title' => 'Jasa Website Cafe Uji', 'page_type' => 'jasa', 'placement' => 'niche-hero']);
        WaClick::create(['page_path' => '/jasa-pembuatan-website/cafe', 'page_title' => 'Jasa Website Cafe Uji', 'page_type' => 'jasa', 'placement' => 'niche-cta']);

        $this->get(route('admin.wa_clicks.index'))->assertRedirect();
        $this->actingAs($admin)->get(route('admin.wa_clicks.index', ['days' => 7]))
            ->assertOk()->assertSee('Leads WhatsApp')->assertSee('Jasa Website Cafe Uji')->assertSee('niche-hero');
    }

    public function test_niche_pages_render_with_prices_faq_schema_and_wa(): void
    {
        $this->get(route('niche.index'))->assertOk()->assertSee('Website Klinik & Praktik Dokter')->assertSee(route('niche.show', 'cafe'));

        $html = $this->get(route('niche.show', 'klinik'))->assertOk()
            ->assertSee('Jasa Pembuatan Website')->assertSee('Rp1.600.000')->assertSee('Disarankan untuk Klinik')
            ->assertSee('data-wa-placement="niche-hero"', false)->getContent();

        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $graph = collect($m[1])->map(fn ($j) => json_decode($j, true))->firstWhere('@graph')['@graph'] ?? [];
        $types = array_column($graph, '@type');
        $this->assertContains('Service', $types);
        $this->assertContains('FAQPage', $types);
        $this->assertContains('BreadcrumbList', $types);
        $faq = collect($graph)->firstWhere('@type', 'FAQPage');
        $this->assertSame('Berapa biaya pembuatan website klinik?', $faq['mainEntity'][0]['name']);

        $this->get(route('niche.show', 'tidak-ada'))->assertNotFound();
    }

    public function test_example_page_reuses_one_demo_proposal_and_is_noindex(): void
    {
        $this->get(route('niche.example', 'cafe'))->assertRedirect(route('landing.dynamic', 'contoh-cafe'));
        $this->get(route('niche.example', 'cafe'));
        $this->assertSame(1, ClientProposal::where('slug', 'contoh-cafe')->count());

        $proposal = ClientProposal::where('slug', 'contoh-cafe')->first();
        $this->assertSame('demo', $proposal->status);
        $this->assertSame('6285221694067', $proposal->wa_number);

        $res = $this->get(route('landing.dynamic', 'contoh-cafe'))->assertOk();
        $this->assertSame('noindex, nofollow', $res->headers->get('X-Robots-Tag'));
    }

    public function test_every_niche_template_exists(): void
    {
        foreach (NichePages::all() as $slug => $p) {
            $this->assertTrue(view()->exists("client-proposals.{$p['template']}.landing"), $slug);
            $this->assertNotNull(\App\Support\ServiceCatalog::find($p['package']), $slug);
        }
    }

    public function test_niche_pages_are_in_sitemap_llms_homepage_and_footer(): void
    {
        SitemapBuilder::write();
        $xml = file_get_contents(SitemapBuilder::path());
        $this->assertStringContainsString('/jasa-pembuatan-website/klinik</loc>', $xml);
        $this->assertStringContainsString('/jasa-pembuatan-website</loc>', $xml);

        LlmsTxt::flush();
        $this->assertStringContainsString('[Jasa Pembuatan Website Cafe]('.route('niche.show', 'cafe').')', $this->get('/llms.txt')->getContent());

        $home = $this->get('/')->getContent();
        $this->assertStringContainsString('id="jenis-usaha"', $home);
        $this->assertStringContainsString('Semua jenis usaha', $home);
    }
}
