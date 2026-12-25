{{-- ══════════════════════════════════════════════════
     HERO SECTION (Left-Aligned Layout & Crisp Typography Sesuai Referensi)
══════════════════════════════════════════════════ --}}
<section class="relative pt-14 pb-16 sm:pt-20 sm:pb-24 px-4 sm:px-6 lg:px-8 overflow-hidden border-b border-white/5">
    <div class="absolute inset-0 bg-hero-gradient pointer-events-none"></div>
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-brand-blue/15 rounded-full blur-[140px] pointer-events-none motion-drift"></div>

    {{-- Subtle Lattice / Japanese Geometric Pattern Background --}}
    <div class="absolute inset-0 opacity-[0.035] pointer-events-none" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 28px 28px;"></div>

    <div class="motion-hero relative z-10 max-w-7xl mx-auto">

        {{-- Tagline / Eyebrow Pill --}}
        <div class="mb-4">
            <div class="eyebrow"><span>Discover Scalify · Digital Agency #1 Indonesia</span></div>
        </div>

        {{-- Main Headline (Left-Aligned, Tight Tracking, Bold Hierarchy) --}}
        <h1 class="font-extrabold text-[2rem] sm:text-5xl lg:text-[3.5rem] text-white leading-[1.12] tracking-[-0.035em] max-w-4xl mb-5 text-balance">
            Partner Pembuatan Website<br class="hidden sm:inline" />
            <span class="text-shimmer bg-gradient-to-r from-blue-400 via-cyan-300 to-indigo-400 bg-clip-text text-transparent">#1 untuk Bisnis & UMKM</span> Indonesia
        </h1>

        {{-- Subtitle / Description --}}
        <p class="section-lead max-w-2xl mb-9">
            Sejak 2020, kami membangun website, web app, dan sistem automasi untuk bisnis Indonesia — lalu <strong class="text-white font-semibold">menghubungkan Shopee, Tokopedia, Shopify, WhatsApp, Instagram, Facebook, Threads, TikTok &amp; Telegram jadi satu sistem terintegrasi</strong>. Harga transparan, performa kilat, didampingi tim ahli.
        </p>

        {{-- CTA Buttons --}}
        <div class="flex flex-wrap items-center gap-3.5 mb-14 sm:mb-16">
            <a href="https://wa.me/6285221694067?text=Halo%20Scalify,%20saya%20ingin%20konsultasi%20pembuatan%20website" target="_blank" rel="noopener" class="btn-shine inline-flex items-center gap-2.5 bg-btn-gradient text-white text-sm font-bold px-6 sm:px-7 py-3.5 rounded-full shadow-glow-blue hover:-translate-y-0.5 hover:shadow-[0_0_40px_rgba(59,130,246,0.55)] transition-all duration-300">
                <i class="fa-brands fa-whatsapp text-base text-emerald-300"></i>
                <span>Konsultasi Proyek Sekarang</span>
                <span class="btn-arrow w-5 h-5 bg-white/20 rounded-full flex items-center justify-center text-[10px]" aria-hidden="true">→</span>
            </a>
            <a href="#integrasi" class="inline-flex items-center gap-2 bg-white/5 border border-white/15 hover:bg-white/10 text-white/90 hover:text-white text-sm font-semibold px-5 sm:px-6 py-3.5 rounded-full hover:-translate-y-0.5 transition-all duration-300">
                <i class="fa-solid fa-diagram-project text-cyan-400 text-xs"></i>
                <span>Lihat Integrasi Sistem</span>
            </a>
            {{-- Disembunyikan sementara di beranda (config/landing.php) --}}
            @unless(config('landing.hide_review_card'))
            <a href="#google-review-card" class="inline-flex items-center gap-2 bg-white/5 border border-white/15 hover:border-brand-accent/40 hover:bg-white/10 text-white/90 hover:text-white text-sm font-semibold px-5 sm:px-6 py-3.5 rounded-full hover:-translate-y-0.5 transition-all duration-300">
                <i class="fa-solid fa-qrcode text-brand-accent text-xs"></i>
                <span>Google Review Card</span>
                <span class="px-2 py-0.5 bg-blue-500/20 text-brand-accent border border-blue-400/30 text-[10px] font-bold rounded-full">Rp 20.000</span>
            </a>
            @endunless
        </div>

        {{-- ══════════════════════════════════════════════════
             4 STATS BAR (Bersih, Rapi & Elegan - Harmonisasi Warna Sempurna)
        ══════════════════════════════════════════════════ --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8 pt-8 border-t border-white/10">
            <div>
                <div class="font-extrabold text-3xl sm:text-4xl lg:text-[2.5rem] text-white tracking-tight mb-1 flex items-baseline gap-0.5">
                    <span data-count="500">500</span><span class="text-cyan-400 font-extrabold">+</span>
                </div>
                <div class="text-white/55 text-[13px] sm:text-sm">
                    Klien & proyek sukses
                </div>
            </div>

            <div>
                <div class="font-extrabold text-3xl sm:text-4xl lg:text-[2.5rem] text-white tracking-tight mb-1 flex items-baseline gap-1">
                    <span data-count="4.9" data-decimals="1">4.9</span><span class="text-white/40 text-xl font-bold">/5.0</span>
                    <span class="text-amber-400 text-lg">★</span>
                </div>
                <div class="text-white/55 text-[13px] sm:text-sm">
                    Rating kepuasan klien
                </div>
            </div>

            <div>
                <div class="font-extrabold text-3xl sm:text-4xl lg:text-[2.5rem] text-white tracking-tight mb-1">
                    Sejak 2020
                </div>
                <div class="text-white/55 text-[13px] sm:text-sm">
                    Melayani bisnis Indonesia
                </div>
            </div>

            <div>
                <div class="font-extrabold text-3xl sm:text-4xl lg:text-[2.5rem] text-white tracking-tight mb-1 flex items-center gap-2">
                    <span>24/7</span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-400 bg-emerald-500/15 border border-emerald-500/25 px-2 py-0.5 rounded-full">Live</span>
                </div>
                <div class="text-white/55 text-[13px] sm:text-sm">
                    Customer support & garansi
                </div>
            </div>
        </div>

    </div>
</section>
