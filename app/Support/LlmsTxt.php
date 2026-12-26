<?php

namespace App\Support;

use App\Models\Blog;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * /llms.txt (format llmstxt.org): ringkasan situs dalam Markdown untuk asisten AI
 * (ChatGPT, Claude, Gemini, Perplexity) — siapa Scalify, layanan & harga, halaman penting, artikel blog.
 * Di-cache; dibersihkan otomatis saat artikel disimpan/dihapus.
 */
class LlmsTxt
{
    public const CACHE_KEY = 'llms_txt_v2';
    private const MAX_ARTICLES = 100;

    public static function render(): string
    {
        return Cache::remember(self::CACHE_KEY, now()->addHours(6), fn () => static::build());
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public static function build(): string
    {
        $author = config('blog.default_author');
        $rp = fn (?int $v) => $v ? ServiceCatalog::rupiah($v) : null;

        $out = [
            '# Scalify Intelligence',
            '',
            '> Digital agency di Indonesia (sejak 2020) untuk pembuatan website UMKM & bisnis, web app kustom, automation WhatsApp & media sosial, Konten Autopilot, dan Google Review Card. Harga transparan, pembayaran DP 50% via QRIS.',
            '',
            "Situs berbahasa Indonesia. Pendiri & penulis utama: {$author['name']} ({$author['job_title']}). Kontak: WhatsApp +62 852-2169-4067.",
            '',
            '## Halaman utama',
            '',
            '- [Beranda]('.url('/').'): layanan, paket harga, portofolio, profil pendiri, FAQ',
            '- [Paket layanan]('.url('/').'#layanan): paket harga pembuatan website',
            '- [Portofolio]('.route('landing.portfolio').'): contoh website dan sistem yang sudah dibuat',
            // Halaman Google Review Card sedang dinonaktifkan (routes/web.php):
            // '- [Google Review Card]('.route('landing.google_review_card').'): kartu QR untuk menambah ulasan Google, Rp20.000',
            '- [Blog]('.route('landing.blogs').'): artikel seputar website, SEO, dan digitalisasi UMKM',
            '- [Jasa pembuatan website per jenis usaha]('.route('niche.index').'): fitur, harga, dan contoh website untuk tiap jenis usaha',
            '',
            '## Website per jenis usaha',
            '',
            ...collect(NichePages::all())->map(fn ($p, $slug) => '- [Jasa Pembuatan Website '.$p['short'].']('.route('niche.show', $slug).'): '.$p['intro'])->values()->all(),
            '',
            '## Layanan & harga',
            '',
        ];

        $catalog = ServiceCatalog::catalog();
        foreach (array_keys(ServiceCatalog::packages()) as $code) {
            $p = ServiceCatalog::find($code);
            $price = trim(($p['price_prefix'] ? $p['price_prefix'].' ' : '').$rp($p['setup_price']));
            $out[] = "- **{$p['name']}**: {$price}. {$p['recurring_label']}. {$p['best_for']} Fitur: ".implode('; ', $p['features']).'.';
        }
        $out[] = '';
        $out[] = 'Aturan: '.$catalog['rules']['bundle_rule'].' DP '.$catalog['rules']['dp_percent'].'%, sisa dibayar saat sistem siap dipakai.';
        foreach ($catalog['automation_notes'] as $note) {
            $out[] = "Catatan: {$note}";
        }

        $tags = BlogTags::popular(20);
        if ($tags->isNotEmpty()) {
            $out[] = '';
            $out[] = '## Topik blog';
            $out[] = '';
            foreach ($tags as $t) {
                $out[] = "- [{$t['name']}](".BlogTags::url($t['name'])."): {$t['count']} artikel";
            }
        }

        $blogs = Blog::published()->with('category:id,name')->latest('published_at')
            ->limit(self::MAX_ARTICLES)->get(['id', 'title', 'slug', 'excerpt', 'meta_description', 'content', 'category_id', 'published_at', 'updated_at']);
        if ($blogs->isNotEmpty()) {
            $out[] = '';
            $out[] = '## Artikel';
            $out[] = '';
            foreach ($blogs as $b) {
                $summary = trim(strip_tags((string) ($b->meta_description ?: $b->excerpt ?: Str::limit(strip_tags((string) $b->content), 160))));
                $summary = Str::limit(preg_replace('/\s+/u', ' ', html_entity_decode($summary, ENT_QUOTES | ENT_HTML5, 'UTF-8')), 200);
                $date = ($b->updated_at ?? $b->published_at)?->format('Y-m-d');
                $out[] = '- ['.static::escape($b->title).']('.route('blogs.read', $b->slug).')'
                    .($summary !== '' ? ": {$summary}" : '')
                    .' ('.trim(($b->category->name ?? '').($date ? ", diperbarui {$date}" : ''), ', ').')';
            }
        }

        $out[] = '';
        $out[] = '## Opsional';
        $out[] = '';
        $out[] = '- [Sitemap]('.url('/sitemap.xml').')';
        $out[] = '- [Tentang]('.route('about').')';

        return implode("\n", $out)."\n";
    }

    private static function escape(string $text): string
    {
        return str_replace(['[', ']'], ['(', ')'], trim($text));
    }
}
