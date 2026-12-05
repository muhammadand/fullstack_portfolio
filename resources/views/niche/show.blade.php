@extends('layouts.app')

{{-- Data SEO, harga & JSON-LD disiapkan di NicheController::show(). --}}
@section('meta_tags')
<title>{{ $title }} Profesional — Scalify Intelligence</title>
<meta name="title" content="{{ $title }} Profesional — Scalify Intelligence" />
<meta name="description" content="{{ $description }}" />
<meta name="keywords" content="{{ $page['keywords'] }}" />
<meta name="robots" content="index, follow" />
<link rel="canonical" href="{{ route('niche.show', $page['slug']) }}" />
<meta property="og:type" content="website" />
<meta property="og:url" content="{{ route('niche.show', $page['slug']) }}" />
<meta property="og:title" content="{{ $title }} — Scalify Intelligence" />
<meta property="og:description" content="{{ $description }}" />
<meta property="og:image" content="{{ asset('og-image.png') }}" />
<meta name="twitter:card" content="summary_large_image" />
<script type="application/ld+json">@json($schema)</script>
@endsection

@section('content')
<div data-motion>
    {{-- Hero --}}
    <section class="relative pt-12 pb-16 sm:pt-16 sm:pb-20 px-4 sm:px-6 lg:px-8 overflow-hidden">
        <div class="absolute inset-0 bg-hero-gradient pointer-events-none"></div>
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-brand-blue/15 rounded-full blur-[140px] pointer-events-none motion-drift"></div>

        <div class="motion-hero relative z-10 max-w-6xl mx-auto">
            <nav class="text-xs text-white/50 mb-5" aria-label="Breadcrumb">
                <a href="{{ url('/') }}" class="hover:text-white">Beranda</a> <span class="mx-1">/</span>
                <a href="{{ route('niche.index') }}" class="hover:text-white">Jasa Pembuatan Website</a> <span class="mx-1">/</span>
                <span class="text-white/80">{{ $page['short'] }}</span>
            </nav>

            <h1 class="font-sans font-black text-3xl sm:text-5xl text-white leading-[1.15] tracking-[-0.03em] max-w-3xl mb-4">
                Jasa Pembuatan Website <span class="bg-gradient-to-r from-blue-400 via-cyan-300 to-indigo-400 bg-clip-text text-transparent">{{ $page['name'] }}</span>
            </h1>

            <p class="text-white/70 text-sm sm:text-base max-w-2xl leading-relaxed mb-8">{{ $page['intro'] }}</p>

            <div class="flex flex-wrap items-center gap-3.5 mb-10">
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" data-wa-placement="niche-hero" class="inline-flex items-center gap-2.5 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-bold px-6 py-3.5 rounded-full shadow-[0_0_24px_rgba(16,185,129,0.4)] hover:scale-105 transition-all">
                    <i class="fa-brands fa-whatsapp text-lg"></i> Konsultasi Gratis
                </a>
                <a href="{{ route('niche.example', $page['slug']) }}" target="_blank" rel="nofollow" class="inline-flex items-center gap-2 bg-white/5 border border-white/15 hover:bg-white/10 text-white/90 text-sm font-semibold px-6 py-3.5 rounded-full transition-all">
                    <i class="fa-solid fa-eye text-cyan-400 text-xs"></i> Lihat Contoh Website {{ $page['short'] }}
                </a>
            </div>

            <div class="flex flex-wrap gap-x-6 gap-y-2 text-xs sm:text-sm text-white/60">
                <span><i class="fa-solid fa-check text-emerald-400 mr-1.5"></i>Mulai {{ \App\Support\ServiceCatalog::rupiah($packages->first()['setup_price']) }}</span>
                <span><i class="fa-solid fa-check text-emerald-400 mr-1.5"></i>Selesai mulai 3–5 hari kerja</span>
                <span><i class="fa-solid fa-check text-emerald-400 mr-1.5"></i>Domain + hosting 1 tahun</span>
                <span><i class="fa-solid fa-check text-emerald-400 mr-1.5"></i>DP 50% via QRIS</span>
            </div>
        </div>
    </section>

    {{-- Masalah & solusi --}}
    <section class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 bg-[#090d29] border-t border-white/5">
        <div class="max-w-6xl mx-auto">
            <h2 class="font-black text-2xl sm:text-3xl text-white tracking-tight mb-3">Masalah yang sering dialami usaha {{ strtolower($page['short']) }}</h2>
            <p class="text-white/60 text-sm max-w-2xl mb-8">Kalau salah satu ini terasa familiar, website yang tepat bisa langsung membantu.</p>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                @foreach ($page['problems'] as $problem)
                <div class="bg-white/[0.04] border border-white/10 rounded-2xl p-5 text-white/80 text-sm leading-relaxed">
                    <i class="fa-solid fa-circle-exclamation text-amber-400 mb-3 block"></i>{{ $problem }}
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 bg-brand-dark border-t border-white/5">
        <div class="max-w-6xl mx-auto">
            <h2 class="font-black text-2xl sm:text-3xl text-white tracking-tight mb-3">Fitur website {{ strtolower($page['short']) }} dari Scalify</h2>
            <p class="text-white/60 text-sm max-w-2xl mb-8">Disusun khusus untuk cara pelanggan {{ strtolower($page['short']) }} mencari dan memesan.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($page['features'] as $feature)
                <div class="bg-brand-navy/60 border border-white/10 rounded-2xl p-5 flex gap-3 items-start hover:border-brand-accent/40 hover:-translate-y-1 transition-all duration-300">
                    <i class="fa-solid {{ $page['icon'] }} text-brand-accent mt-0.5"></i>
                    <span class="text-white/85 text-sm leading-relaxed">{{ $feature }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Paket harga --}}
    <section id="harga" class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 bg-[#090d29] border-t border-white/5">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-10">
                <h2 class="font-black text-2xl sm:text-3xl text-white tracking-tight mb-3">Harga website {{ strtolower($page['short']) }}</h2>
                <p class="text-white/60 text-sm max-w-xl mx-auto">Harga transparan, tanpa biaya tersembunyi. Untuk usaha {{ strtolower($page['short']) }} kami sarankan <strong class="text-white">{{ $package['name'] }}</strong>.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 items-stretch">
                @foreach ($packages as $p)
                @php $recommended = $p['code'] === $package['code']; @endphp
                <div class="relative rounded-3xl p-6 flex flex-col {{ $recommended ? 'bg-gradient-to-b from-blue-600/30 via-indigo-600/20 to-[#0A0E2A]/70 border-2 border-brand-accent/80' : 'bg-white/[0.04] border border-white/10' }}">
                    @if ($recommended)
                    <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-gradient-to-r from-amber-400 to-amber-500 text-slate-950 text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full whitespace-nowrap">Disarankan untuk {{ $page['short'] }}</div>
                    @endif
                    <h3 class="font-bold text-white text-lg">{{ $p['name'] }}</h3>
                    <p class="text-3xl font-black text-white mt-2">{{ \App\Support\ServiceCatalog::rupiah($p['setup_price']) }}</p>
                    <p class="text-xs text-white/50 mt-1 mb-4">{{ $p['recurring_label'] }} · {{ $p['delivery'] }}</p>
                    <ul class="space-y-2 text-sm text-white/75 mb-6 flex-1">
                        @foreach ($p['features'] as $f)
                        <li class="flex gap-2"><i class="fa-solid fa-check text-emerald-400 mt-1 text-xs"></i><span>{{ $f }}</span></li>
                        @endforeach
                    </ul>
                    <a href="https://wa.me/{{ config('services.whatsapp.primary') }}?text={{ rawurlencode('Halo Scalify, saya tertarik ' . $p['name'] . ' untuk usaha ' . $page['short'] . ' saya.') }}" target="_blank" rel="noopener" data-wa-placement="niche-pricing" class="block text-center py-3 rounded-xl font-bold text-sm transition-colors {{ $recommended ? 'bg-emerald-500 hover:bg-emerald-600 text-white' : 'bg-white/10 hover:bg-white/20 text-white' }}">Pesan {{ $p['name'] }}</a>
                </div>
                @endforeach
            </div>
            <p class="text-center text-xs text-white/50 mt-6">Butuh sistem lengkap (booking otomatis, membership, kasir)? Tanyakan paket Platinum mulai {{ \App\Support\ServiceCatalog::rupiah(\App\Support\ServiceCatalog::setupPrice('website_platinum')) }}.</p>
        </div>
    </section>

    {{-- FAQ (sama persis dengan FAQPage JSON-LD) --}}
    <section class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 bg-brand-dark border-t border-white/5">
        <div class="max-w-3xl mx-auto">
            <h2 class="font-black text-2xl sm:text-3xl text-white tracking-tight mb-8 text-center">Pertanyaan yang Sering Diajukan</h2>
            <div class="space-y-3">
                @foreach ($faq as $item)
                <details class="group bg-white/[0.04] border border-white/10 rounded-2xl p-5 open:border-brand-accent/40">
                    <summary class="flex items-center justify-between gap-4 cursor-pointer list-none font-semibold text-white text-sm sm:text-base">
                        <h3>{{ $item[0] }}</h3>
                        <i class="fa-solid fa-chevron-down text-xs text-white/50 transition-transform group-open:rotate-180"></i>
                    </summary>
                    <p class="text-white/70 text-sm leading-relaxed mt-3">{{ $item[1] }}</p>
                </details>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA + jenis usaha lain --}}
    <section class="py-16 sm:py-20 px-4 sm:px-6 lg:px-8 bg-[#0c1033] border-t border-white/5 text-center">
        <div class="max-w-3xl mx-auto">
            <h2 class="font-black text-2xl sm:text-3xl text-white tracking-tight mb-3">Siap punya website {{ strtolower($page['short']) }} sendiri?</h2>
            <p class="text-white/65 text-sm mb-7">Ceritakan usaha kamu, kami kirimkan rekomendasi paket dan contoh tampilannya. Gratis.</p>
            <a href="{{ $waUrl }}" target="_blank" rel="noopener" data-wa-placement="niche-cta" class="inline-flex items-center gap-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold px-7 py-3.5 rounded-full shadow-[0_0_24px_rgba(16,185,129,0.4)] hover:scale-105 transition-all">
                <i class="fa-brands fa-whatsapp text-lg"></i> Chat WhatsApp Sekarang
            </a>
            <div class="mt-12">
                <p class="text-[11px] font-bold text-white/40 uppercase tracking-widest mb-3">Jenis usaha lain</p>
                <div class="flex flex-wrap justify-center gap-2">
                    @foreach ($others as $o)
                    <a href="{{ route('niche.show', $o['slug']) }}" class="px-4 py-1.5 bg-white/5 border border-white/10 text-white/70 rounded-full text-sm hover:bg-brand-accent hover:text-white transition-colors">Website {{ $o['short'] }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
