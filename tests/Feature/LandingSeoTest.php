<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LandingSeoTest extends TestCase
{
    use DatabaseTransactions;

    private function html(): string
    {
        return $this->get(route('index.company.profile'))->assertOk()->getContent();
    }

    /** @return array<int, array<string, mixed>> */
    private function jsonLdBlocks(string $html): array
    {
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);

        return array_map(function (string $json) {
            $data = json_decode($json, true);
            $this->assertIsArray($data, 'JSON-LD harus JSON valid: '.json_last_error_msg());

            return $data;
        }, $m[1]);
    }

    public function test_title_and_description_fit_search_result_snippet(): void
    {
        $html = $this->html();

        preg_match('#<title>(.*?)</title>#s', $html, $title);
        preg_match('#<meta name="description" content="([^"]*)"#', $html, $desc);

        $this->assertSame(1, substr_count($html, '<title>'));
        $this->assertLessThanOrEqual(70, mb_strlen(html_entity_decode($title[1])));
        $this->assertStringContainsStringIgnoringCase('jasa pembuatan website', $title[1]);
        $this->assertLessThanOrEqual(160, mb_strlen(html_entity_decode($desc[1])));
        $this->assertSame(1, substr_count($html, '<h1'));
    }

    public function test_single_canonical_and_complete_open_graph(): void
    {
        $html = $this->html();

        $this->assertSame(1, substr_count($html, 'rel="canonical"'));
        foreach (['og:locale', 'og:image:width', 'og:image:height', 'og:image:alt', 'twitter:card'] as $tag) {
            $this->assertStringContainsString($tag, $html);
        }
    }

    public function test_json_ld_is_valid_and_faq_matches_visible_questions(): void
    {
        $html = $this->html();
        $nodes = collect($this->jsonLdBlocks($html))->flatMap(fn ($b) => $b['@graph'] ?? [$b]);

        $faq = $nodes->firstWhere('@type', 'FAQPage');
        $this->assertNotNull($faq);

        $visible = html_entity_decode(strip_tags($html));
        foreach ($faq['mainEntity'] as $q) {
            $this->assertStringContainsString($q['name'], $visible, 'Pertanyaan FAQ di schema harus tampil di halaman');
        }

        // Founder menunjuk ke entitas bisnis yang sama dengan layout (#organization).
        $founder = $nodes->firstWhere('@type', 'Person');
        $this->assertStringEndsWith('/#organization', $founder['worksFor']['@id']);
    }

    public function test_integration_section_is_shown_right_after_hero_with_all_channels(): void
    {
        $html = $this->html();

        $hero = strpos($html, '<h1');
        $integration = strpos($html, 'id="integrasi"');
        $this->assertNotFalse($integration);
        $this->assertGreaterThan($hero, $integration);
        // Section kedua di halaman: di antara hero dan integrasi hanya ada tag <section milik integrasi sendiri.
        $this->assertSame(1, substr_count(substr($html, $hero, $integration - $hero), "<section"));

        $section = substr($html, $integration, strpos($html, '</section>', $integration) - $integration);
        foreach (['Shopee', 'Tokopedia', 'Shopify', 'WhatsApp', 'Instagram', 'Facebook', 'Threads', 'TikTok', 'Telegram'] as $channel) {
            $this->assertStringContainsString($channel, $section);
        }
        $this->assertStringContainsString('href="#integrasi"', $html);
    }

    public function test_pages_with_own_canonical_do_not_get_a_second_one_from_layout(): void
    {
        foreach (['/s/blogs', '/s/portfolio', '/s/careers', '/google-review-card'] as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            $this->assertSame(1, substr_count($html, 'rel="canonical"'), "Canonical ganda di $path");
        }
    }

    public function test_old_service_page_redirects_permanently_to_pricing_on_home(): void
    {
        $this->get('/service')->assertStatus(301)->assertRedirect('/#layanan');
    }

    public function test_external_links_opened_in_new_tab_use_noopener(): void
    {
        preg_match_all('#<a\b[^>]*target="_blank"[^>]*>#', $this->html(), $m);

        $this->assertNotEmpty($m[0]);
        foreach ($m[0] as $tag) {
            $this->assertMatchesRegularExpression('/rel="[^"]*noopener/', $tag);
        }
    }
}
