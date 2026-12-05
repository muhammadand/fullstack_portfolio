<?php

namespace App\Http\Controllers;

use App\Support\NichePages;
use App\Support\ServiceCatalog;
use Illuminate\Support\Str;

/** Halaman "Jasa Pembuatan Website [Jenis Usaha]" untuk calon klien dari Google. */
class NicheController extends Controller
{
    public function index()
    {
        $pages = collect(NichePages::all())->map(fn ($p, $slug) => ['slug' => $slug] + $p)->values();
        $url = route('niche.index');

        $schema = ['@context' => 'https://schema.org', '@graph' => [
            [
                '@type' => 'CollectionPage', '@id' => $url, 'url' => $url,
                'name' => 'Jasa Pembuatan Website Sesuai Jenis Usaha',
                'hasPart' => $pages->map(fn ($p) => ['@type' => 'WebPage', 'name' => 'Jasa Pembuatan Website '.$p['short'], 'url' => route('niche.show', $p['slug'])])->all(),
            ],
            $this->breadcrumb([['Beranda', url('/')], ['Jasa Pembuatan Website', $url]]),
        ]];

        return view('niche.index', compact('pages', 'schema'));
    }

    public function show(string $slug)
    {
        $page = NichePages::find($slug) ?? abort(404);
        $package = ServiceCatalog::find($page['package']);
        $packages = collect(['website_silver', 'website_gold', 'website_diamond'])->map(fn ($c) => ServiceCatalog::find($c));
        $faq = NichePages::faq($page);
        $url = route('niche.show', $slug);
        $title = 'Jasa Pembuatan Website '.$page['short'];
        $description = Str::limit("{$title} profesional mulai ".ServiceCatalog::rupiah(ServiceCatalog::setupPrice('website_silver')).". ".$page['intro'], 158);
        $waText = "Halo Scalify, saya ingin konsultasi pembuatan website untuk usaha {$page['short']} saya.";
        $waUrl = 'https://wa.me/'.config('services.whatsapp.primary').'?text='.rawurlencode($waText);
        $others = collect(NichePages::all())->except($slug)->map(fn ($p, $s) => ['slug' => $s] + $p)->values();

        $schema = ['@context' => 'https://schema.org', '@graph' => [
            [
                '@type' => 'Service', '@id' => $url.'#service', 'url' => $url,
                'name' => $title, 'serviceType' => 'Pembuatan website', 'description' => $page['intro'],
                'areaServed' => ['@type' => 'Country', 'name' => 'Indonesia'],
                'audience' => ['@type' => 'BusinessAudience', 'audienceType' => $page['name']],
                'provider' => ['@type' => 'ProfessionalService', '@id' => url('/#agency'), 'name' => 'Scalify Intelligence', 'url' => url('/')],
                'offers' => $packages->map(fn ($p) => [
                    '@type' => 'Offer', 'name' => $p['name'], 'price' => $p['setup_price'], 'priceCurrency' => 'IDR',
                    'description' => implode('; ', $p['features']),
                ])->all(),
            ],
            [
                '@type' => 'FAQPage', '@id' => $url.'#faq',
                'mainEntity' => array_map(fn ($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $faq),
            ],
            $this->breadcrumb([['Beranda', url('/')], ['Jasa Pembuatan Website', route('niche.index')], [$page['short'], $url]]),
        ]];

        return view('niche.show', compact('page', 'package', 'packages', 'faq', 'title', 'description', 'waUrl', 'others', 'schema'));
    }

    /** Contoh website (template demo) dengan nama usaha contoh. Tidak diindeks. */
    public function example(string $slug)
    {
        $page = NichePages::find($slug) ?? abort(404);

        return redirect()->route('landing.dynamic', NichePages::exampleProposal($page)->slug);
    }

    private function breadcrumb(array $items): array
    {
        return ['@type' => 'BreadcrumbList', 'itemListElement' => array_map(
            fn ($item, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $item[0], 'item' => $item[1]],
            $items, array_keys($items)
        )];
    }
}
