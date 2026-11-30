<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\User;
use App\Support\BlogFaq;
use Gemini\Laravel\Facades\Gemini;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BlogFaqTest extends TestCase
{
    use DatabaseTransactions;

    private const HTML = '<p>Pembuka.</p>'
        . '<h2>Berapa biaya bikin website UMKM?</h2><p>Mulai Rp1,5&nbsp;juta.</p><p>Tergantung fitur.</p>'
        . '<h2>Langkah Membuat Website</h2><ol><li>Domain</li></ol>'
        . '<h3>Apakah perlu hosting sendiri?</h3><ul><li>Ya</li><li>Pilih yang cepat</li></ul>'
        . '<div><h2>Berapa lama website jadi?</h2><p>Sekitar 7 hari.</p></div>'
        . '<h2>Pertanyaan tanpa jawaban?</h2>';

    private function blog(string $content): Blog
    {
        $admin = User::first() ?? User::create([
            'name' => 'Admin FAQ', 'email' => 'faq_' . uniqid() . '@example.com', 'password' => bcrypt('x'), 'role' => 'admin',
        ]);
        $cat = BlogCategory::create(['name' => 'FAQ ' . uniqid(), 'slug' => 'faq-' . uniqid(), 'display_order' => 1, 'is_active' => true]);

        return Blog::create([
            'category_id' => $cat->id, 'author_id' => $admin->id, 'title' => 'Artikel FAQ ' . uniqid(),
            'excerpt' => 'x', 'content' => $content, 'is_published' => true, 'published_at' => now()->subMinute(),
        ]);
    }

    /** @return array<int, array> semua blok JSON-LD di halaman */
    private function jsonLdBlocks(string $html): array
    {
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);

        return array_map(fn ($j) => json_decode($j, true), $m[1]);
    }

    public function test_extracts_question_headings_with_the_answer_until_the_next_heading(): void
    {
        $this->assertSame([
            ['question' => 'Berapa biaya bikin website UMKM?', 'answer' => 'Mulai Rp1,5 juta. Tergantung fitur.'],
            ['question' => 'Apakah perlu hosting sendiri?', 'answer' => 'Ya; Pilih yang cepat'],
            ['question' => 'Berapa lama website jadi?', 'answer' => 'Sekitar 7 hari.'],
        ], BlogFaq::extract(self::HTML));
    }

    public function test_needs_at_least_two_questions(): void
    {
        $this->assertSame([], BlogFaq::extract('<h2>Satu-satunya pertanyaan?</h2><p>Jawaban.</p><h2>Biasa</h2><p>x</p>'));
        $this->assertNull(BlogFaq::jsonLd('<p>Tanpa subjudul.</p>'));
        $this->assertSame([], BlogFaq::extract(null));
    }

    public function test_read_page_outputs_faqpage_json_ld_matching_the_content(): void
    {
        $blog = $this->blog(self::HTML);

        $blocks = $this->jsonLdBlocks($this->get(route('blogs.read', $blog->slug))->assertOk()->getContent());
        $faq = collect($blocks)->firstWhere('@type', 'FAQPage');

        $this->assertNotNull($faq, 'FAQPage harus dicetak');
        $this->assertNotNull(collect($blocks)->firstWhere('@type', 'BlogPosting'), 'BlogPosting tetap ada');
        $this->assertCount(3, $faq['mainEntity']);
        $this->assertSame('Question', $faq['mainEntity'][0]['@type']);
        $this->assertSame('Berapa biaya bikin website UMKM?', $faq['mainEntity'][0]['name']);
        $this->assertSame('Mulai Rp1,5 juta. Tergantung fitur.', $faq['mainEntity'][0]['acceptedAnswer']['text']);
    }

    public function test_read_page_without_enough_questions_has_no_faqpage(): void
    {
        $blog = $this->blog('<h2>Pendahuluan</h2><p>Isi biasa tanpa pertanyaan.</p>');

        $blocks = $this->jsonLdBlocks($this->get(route('blogs.read', $blog->slug))->assertOk()->getContent());
        $this->assertNull(collect($blocks)->firstWhere('@type', 'FAQPage'));
    }

    public function test_api_json_faq_is_converted_to_question_headings_and_faqpage(): void
    {
        User::first() ?? User::create(['name' => 'A', 'email' => 'a_' . uniqid() . '@example.com', 'password' => bcrypt('x'), 'role' => 'admin']);
        Gemini::fake([new \RuntimeException('AI down')]); // pakai konverter tanpa AI

        $res = $this->postJson('/api/blogs', [
            'title' => 'FAQ dari API ' . uniqid(),
            'category' => 'FAQ API ' . uniqid(),
            'content' => [
                'sections' => [['heading' => 'Pendahuluan', 'text' => 'Website penting untuk UMKM.']],
                'faq' => [
                    ['question' => 'Apakah perlu hosting sendiri', 'answer' => 'Tidak, kami siapkan.'],
                    ['q' => 'Berapa lama website jadi?', 'a' => 'Sekitar 7 hari kerja.'],
                ],
            ],
        ])->assertCreated()->assertJsonPath('data.content_source', 'fallback');

        $blog = Blog::find($res->json('data.id'));
        $this->assertStringContainsString(
            '<h2>Pertanyaan yang Sering Diajukan</h2><h3>Apakah perlu hosting sendiri?</h3><p>Tidak, kami siapkan.</p><h3>Berapa lama website jadi?</h3><p>Sekitar 7 hari kerja.</p>',
            $blog->content
        );

        $faq = collect($this->jsonLdBlocks($this->get(route('blogs.read', $blog->slug))->getContent()))->firstWhere('@type', 'FAQPage');
        $this->assertCount(2, $faq['mainEntity']);
    }
}
