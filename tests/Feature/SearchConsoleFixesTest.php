<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SearchConsoleFixesTest extends TestCase
{
    use DatabaseTransactions;

    private function blog(string $title): Blog
    {
        $user = User::first() ?? User::create(['name' => 'Admin', 'email' => 'sc_'.uniqid().'@example.com', 'password' => bcrypt('x'), 'role' => 'admin']);
        $cat = BlogCategory::firstOrCreate(['slug' => 'sc-cat'], ['name' => 'SC Cat', 'display_order' => 1, 'is_active' => true]);

        return Blog::create([
            'category_id' => $cat->id, 'author_id' => $user->id, 'title' => $title,
            'excerpt' => 'x', 'content' => '<p>Isi.</p>', 'is_published' => true, 'published_at' => now()->subMinute(),
        ]);
    }

    private function canonical(string $html): ?string
    {
        return preg_match('#<link rel="canonical" href="([^"]+)"#', $html, $m) ? html_entity_decode($m[1]) : null;
    }

    public function test_old_slug_redirects_301_to_the_most_similar_article(): void
    {
        $blog = $this->blog('Cara Membuat Website Toko Online untuk UMKM Pemula Tahun Ini');

        $old = 'cara-membuat-website-toko-online-untuk-umkm-pemula';
        $this->get('/s/blog/'.$old)->assertStatus(301)->assertRedirect(route('blogs.read', $blog->slug));

        $this->get('/s/blog/'.$blog->slug.'-2')->assertStatus(301)->assertRedirect(route('blogs.read', $blog->slug));
    }

    public function test_unrelated_slug_still_returns_404(): void
    {
        $this->blog('Cara Membuat Website Toko Online untuk UMKM Pemula Tahun Ini');

        $this->get('/s/blog/resep-nasi-goreng-kampung-pedas')->assertNotFound();
        $this->get('/s/blog/abc')->assertNotFound();
    }

    public function test_paginated_blog_pages_are_self_canonical_and_search_is_noindex(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->blog('Artikel Paginasi '.$i.' '.uniqid());
        }

        $this->assertSame(route('landing.blogs'), $this->canonical($this->get(route('landing.blogs'))->getContent()));

        $page2 = $this->get(route('landing.blogs', ['page' => 2]))->assertOk()->getContent();
        $this->assertSame(route('landing.blogs', ['page' => 2]), $this->canonical($page2));
        $this->assertStringContainsString('<meta name="robots" content="index, follow', $page2);

        $search = $this->get(route('landing.blogs', ['search' => 'paginasi']))->getContent();
        $this->assertStringContainsString('<meta name="robots" content="noindex, follow"', $search);
        $this->assertSame(route('landing.blogs'), $this->canonical($search));
    }

    public function test_portfolio_index_canonical_and_search_noindex(): void
    {
        $this->assertSame(route('landing.portfolio'), $this->canonical($this->get(route('landing.portfolio'))->getContent()));
        $this->assertStringContainsString('noindex, follow', $this->get(route('landing.portfolio', ['search' => 'x']))->getContent());
    }
}
