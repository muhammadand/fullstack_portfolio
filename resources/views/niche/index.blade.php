@extends('layouts.app')

@section('meta_tags')
<title>Jasa Pembuatan Website Sesuai Jenis Usaha — Scalify Intelligence</title>
<meta name="title" content="Jasa Pembuatan Website Sesuai Jenis Usaha — Scalify Intelligence" />
<meta name="description" content="Jasa pembuatan website untuk klinik, cafe, kursus, toko parfum, rental mobil, sport center, travel, dan wedding organizer. Mulai {{ \App\Support\ServiceCatalog::rupiah(\App\Support\ServiceCatalog::setupPrice('website_silver')) }}, lengkap dengan contoh website." />
<meta name="robots" content="index, follow" />
<link rel="canonical" href="{{ route('niche.index') }}" />
<meta property="og:title" content="Jasa Pembuatan Website Sesuai Jenis Usaha — Scalify Intelligence" />
<meta property="og:image" content="{{ asset('og-image.png') }}" />
<script type="application/ld+json">@json($schema)</script>
@endsection

@section('content')
<div data-motion>
    <section class="relative pt-12 pb-16 sm:pt-16 sm:pb-24 px-4 sm:px-6 lg:px-8 overflow-hidden">
        <div class="absolute inset-0 bg-hero-gradient pointer-events-none"></div>
        <div class="motion-hero relative z-10 max-w-6xl mx-auto">
            <h1 class="font-black text-3xl sm:text-5xl text-white leading-[1.15] tracking-[-0.03em] max-w-3xl mb-4">
                Jasa Pembuatan Website <span class="bg-gradient-to-r from-blue-400 via-cyan-300 to-indigo-400 bg-clip-text text-transparent">Sesuai Jenis Usaha</span>
            </h1>
            <p class="text-white/70 text-sm sm:text-base max-w-2xl leading-relaxed mb-10">Setiap usaha punya cara berbeda mendapatkan pelanggan. Pilih jenis usaha kamu untuk melihat fitur, harga, dan contoh website yang sudah kami siapkan.</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($pages as $p)
                <a href="{{ route('niche.show', $p['slug']) }}" class="group bg-brand-navy/60 border border-white/10 rounded-2xl p-6 hover:border-brand-accent/50 hover:-translate-y-1 transition-all duration-300">
                    <div class="w-11 h-11 rounded-xl bg-brand-accent/15 border border-brand-accent/30 flex items-center justify-center text-brand-accent text-lg mb-4"><i class="fa-solid {{ $p['icon'] }}"></i></div>
                    <h2 class="font-bold text-white text-base mb-1.5">Website {{ $p['name'] }}</h2>
                    <p class="text-white/55 text-xs leading-relaxed line-clamp-3">{{ $p['intro'] }}</p>
                    <span class="inline-block mt-4 text-xs font-semibold text-brand-accent group-hover:translate-x-1 transition-transform">Lihat harga & contoh &rarr;</span>
                </a>
                @endforeach
            </div>

            <p class="text-white/60 text-sm mt-10">Jenis usaha kamu tidak ada di daftar?
                <a href="https://wa.me/{{ config('services.whatsapp.primary') }}?text={{ rawurlencode('Halo Scalify, saya ingin konsultasi pembuatan website untuk usaha saya.') }}" target="_blank" rel="noopener" data-wa-placement="niche-index" class="text-emerald-400 font-semibold hover:underline">Konsultasi gratis lewat WhatsApp</a>, semua jenis usaha bisa kami buatkan.
            </p>
        </div>
    </section>
</div>
@endsection
