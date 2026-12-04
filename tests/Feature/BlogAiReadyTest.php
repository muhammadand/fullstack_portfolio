<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\User;
use App\Support\BlogAuthor;
use App\Support\LlmsTxt;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BlogAiReadyTest extends TestCase
{
    use DatabaseTransactions;

    private function blog(string $authorName, array $attrs = []): Blog
    {
        $user = User::create(['name' => $authorName, 'email' => 'ai_'.uniqid().'@example.com', 'password' => bcrypt('x'), 'role' => 'admin']);
        $cat = BlogCategory::create(['name' => 'AI '.uniqid(), 'slug' => 'ai-'.uniqid(), 'display_order' => 1, 'is_active' => true]);

        return Blog::create($attrs + [
            'category_id' => $cat->id, 'author_id' => $user->id, 'title' => 'Artikel AI '.uniqid(),
            'excerpt' => 'Ringkasan artikel untuk AI.', 'content' => '<p>Isi.</p>', 'is_published' => true, 'published_at' => now()->subMinute(),
        ]);
    }

    private function jsonLd(string $html, string $type): ?array
    {
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);

        return collect($m[1])->map(fn ($j) => json_decode($j, true))->firstWhere('@type', $type);
    }

    public function test_generic_account_names_are_shown_as_the_default_author(): void
    {
        foreach (['Super Admin', 'Admin User', 'Editor User', 'admin'] as $name) {
            $this->assertTrue(BlogAuthor::isGeneric($name), $name);
        }
        $this->assertFalse(BlogAuthor::isGeneric('Rina Kartika'));

        $blog = $this->blog('Super Admin');
        $html = $this->get(route('blogs.read', $blog->slug))->assertOk()->getContent();

        $person = $this->jsonLd($html, 'BlogPosting')['author'];
        $this->assertSame('Person', $person['@type']);
        $this->assertSame(config('blog.default_author.name'), $person['name']);
        $this->assertSame(url('/#founder'), $person['@id']);
        $this->assertContains('https://www.linkedin.com/in/muhammad-andi-mubarok', $person['sameAs']);
        $this->assertNotEmpty($person['knowsAbout']);

        $this->assertStringContainsString('<meta name="author" content="'.config('blog.default_author.name').'"', $html);
        $this->assertStringContainsString('Ditulis oleh', $html);
        $this->assertStringContainsString('rel="author"', $html);
        $this->assertStringNotContainsString('>Super Admin<', $html);
    }

    public function test_real_author_name_is_kept_without_borrowed_profile(): void
    {
        $blog = $this->blog('Rina Kartika');
        $html = $this->get(route('blogs.read', $blog->slug))->getContent();

        $person = $this->jsonLd($html, 'BlogPosting')['author'];
        $this->assertSame(['@type' => 'Person', 'name' => 'Rina Kartika'], $person);
        $this->assertStringNotContainsString('Ditulis oleh', $html);
    }

    public function test_updated_date_is_visible_only_after_a_real_update(): void
    {
        $fresh = $this->blog('Admin');
        $this->assertStringNotContainsString('Diperbarui', $this->get(route('blogs.read', $fresh->slug))->getContent());

        $old = $this->blog('Admin', ['published_at' => now()->subDays(30)]);
        $html = $this->get(route('blogs.read', $old->slug))->getContent();
        $this->assertStringContainsString('Diperbarui <time datetime="'.$old->updated_at->toIso8601String().'"', $html);
    }

    public function test_llms_txt_lists_services_pages_and_articles(): void
    {
        LlmsTxt::flush();
        $blog = $this->blog('Admin', ['title' => 'Biaya Website [UMKM] 2026', 'meta_description' => 'Rincian biaya website UMKM.']);

        $res = $this->get('/llms.txt')->assertOk();
        $this->assertStringStartsWith('text/plain', $res->headers->get('Content-Type'));
        $txt = $res->getContent();

        $this->assertStringStartsWith('# Scalify Intelligence', $txt);
        $this->assertStringContainsString('**Website Gold**: Rp1.600.000', $txt);
        $this->assertStringContainsString('**Automation Growth**', $txt);
        $this->assertStringContainsString('['.'Blog]('.route('landing.blogs').')', $txt);
        $this->assertStringContainsString('- [Biaya Website (UMKM) 2026]('.route('blogs.read', $blog->slug).'): Rincian biaya website UMKM.', $txt);
    }

    public function test_llms_txt_cache_is_refreshed_when_an_article_is_saved(): void
    {
        LlmsTxt::flush();
        $this->get('/llms.txt');
        $blog = $this->blog('Admin', ['title' => 'Artikel Baru Setelah Cache']);

        $this->assertStringContainsString('Artikel Baru Setelah Cache', $this->get('/llms.txt')->getContent());

        $blog->update(['is_published' => false]);
        $this->assertStringNotContainsString('Artikel Baru Setelah Cache', $this->get('/llms.txt')->getContent());
    }
}
