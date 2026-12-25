<style>[x-cloak]{display:none!important}</style>
@php
    $isTopupArea = request()->routeIs('topup.*');
    // Beranda: Top Up Game & Google Review Card disembunyikan sementara (config/landing.php), halaman lain tetap.
    $isHome = request()->routeIs('index.company.profile');
    $hideTopup = $isHome && config('landing.hide_topup');
    $hideReviewCard = $isHome && config('landing.hide_review_card');
    $customer = auth('customer')->user();
@endphp

{{-- Top Announcement Bar: di halaman top up mengajak daftar customer, selain itu promo --}}
@if($isTopupArea)
<div class="bg-gradient-to-r from-blue-700 via-indigo-600 to-blue-600 text-white text-[11px] sm:text-xs font-semibold py-2 px-3 sm:px-4 text-center relative z-50 overflow-hidden shadow-sm">
    @if($customer)
    <div class="flex items-center justify-center gap-2">
        <i class="fa-solid fa-circle-user shrink-0"></i>
        <span class="truncate">Halo, {{ \Illuminate\Support\Str::of($customer->name)->before(' ') }}! Pesanan top up kamu tercatat di akun ini.</span>
    </div>
    @else
    <a href="{{ route('customer.register') }}" class="flex items-center justify-center gap-2 hover:underline transition-all group">
        <span class="shrink-0 whitespace-nowrap bg-white/20 px-2 py-0.5 rounded-full text-[10px] uppercase tracking-wider font-extrabold group-hover:bg-white/30 transition-colors">Gratis</span>
        <span class="min-w-0 text-left sm:text-center leading-tight">Daftar akun, pesanan &amp; poin top up tersimpan</span>
        <i class="fa-solid fa-arrow-right shrink-0 text-[10px] transition-transform group-hover:translate-x-0.5"></i>
    </a>
    @endif
</div>
@elseif(! $hideReviewCard)
{{-- Top Announcement Bar (Promo Banner) --}}
<div class="bg-gradient-to-r from-blue-700 via-indigo-600 to-blue-600 text-white text-[11px] sm:text-xs font-semibold py-2 px-3 sm:px-4 text-center relative z-50 overflow-hidden shadow-sm">
    <a href="{{ route('landing.google_review_card') }}" class="flex items-center justify-center gap-2 hover:underline transition-all group">
        <span class="shrink-0 whitespace-nowrap bg-white/20 px-2 py-0.5 rounded-full text-[10px] uppercase tracking-wider font-extrabold group-hover:bg-white/30 transition-colors">Promo</span>
        {{-- Mobile: pesan singkat, tidak terpotong. Desktop: pesan lengkap. --}}
        <span class="min-w-0 text-left sm:text-center leading-tight sm:hidden">Google Review Card cuma <span class="font-extrabold">Rp 20.000</span></span>
        <span class="hidden sm:inline">Bikin Google Review Card Siap Cetak Cuma Rp 20.000 · Scan QR, Pelanggan Auto Kasih Bintang 5!</span>
        <i class="fa-solid fa-arrow-right shrink-0 text-[10px] transition-transform group-hover:translate-x-0.5"></i>
    </a>
</div>
@endif

{{-- Main Navbar --}}
<nav class="sticky top-0 left-0 right-0 z-40 bg-[#0B1120]/85 backdrop-blur-xl border-b border-white/[0.08] transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-18 sm:h-20 gap-4">

            {{-- Brand Logo --}}
            <a href="{{ route('index.company.profile') }}" class="flex items-center gap-3 cursor-pointer shrink-0 group">
                <div class="w-9 h-9 sm:w-10 sm:h-10 overflow-hidden rounded-xl shadow-lg shadow-blue-500/10 border border-white/15 bg-white/5 p-0.5 group-hover:border-brand-accent/50 transition-colors">
                    <img src="{{ asset('scalify.png') }}" alt="Scalify Intelligence Logo" class="w-full h-full object-cover rounded-[10px]">
                </div>
                <div class="flex flex-col">
                    <span class="font-display font-bold text-lg sm:text-xl tracking-tight text-white group-hover:text-white transition-colors">
                        Scalify<span class="text-brand-accent"> Intelligence</span>
                    </span>
                    <span class="text-[10px] text-white/40 tracking-wider font-medium uppercase -mt-0.5 hidden sm:block">Digital & Tech Agency</span>
                </div>
            </a>

            {{-- Desktop Navigation Links with Dropdowns --}}
            <div class="hidden lg:flex items-center gap-1 xl:gap-2">

                {{-- Home --}}
                <a href="{{ route('index.company.profile') }}" class="px-3 xl:px-3.5 py-2 rounded-xl text-xs xl:text-sm font-medium text-white/80 hover:text-white hover:bg-white/5 transition-all whitespace-nowrap">
                    Home
                </a>

                @unless($isTopupArea)
                {{-- Dropdown: Layanan & Solusi --}}
                <div class="relative group py-2">
                    <button class="px-3 xl:px-3.5 py-2 rounded-xl text-xs xl:text-sm font-medium text-white/80 hover:text-white hover:bg-white/5 transition-all flex items-center gap-1.5 focus:outline-none cursor-pointer whitespace-nowrap">
                        <span>Layanan & Solusi</span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-white/40 transition-transform duration-300 group-hover:rotate-180 group-hover:text-brand-accent"></i>
                    </button>

                    {{-- Mega Dropdown Menu --}}
                    <div class="absolute top-full left-1/2 -translate-x-1/2 w-[520px] pt-3 hidden group-hover:block transition-all duration-200 z-50">
                        <div class="bg-[#0B1120]/95 backdrop-blur-2xl border border-white/10 rounded-2xl p-3.5 shadow-2xl shadow-black/80">

                            <div class="text-[10px] uppercase font-bold tracking-wider text-white/40 px-3 py-1 mb-1.5 flex items-center justify-between">
                                <span>Solusi Pembuatan Website & Bisnis</span>
                                <span class="text-brand-accent font-semibold lowercase">scalify services</span>
                            </div>

                            <div class="grid grid-cols-2 gap-1.5 mb-2">
                                {{-- Company Profile --}}
                                <a href="{{ route('index.company.profile') }}#layanan" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-white/5 transition-all group/item">
                                    <div class="w-8 h-8 rounded-lg bg-blue-500/15 text-blue-400 flex items-center justify-center shrink-0 mt-0.5 border border-blue-500/20 group-hover/item:scale-105 transition-transform">
                                        <i class="fa-solid fa-laptop-code text-xs"></i>
                                    </div>
                                    <div>
                                        <span class="text-xs font-semibold text-white group-hover/item:text-brand-accent block transition-colors">Company Profile</span>
                                        <p class="text-[11px] text-white/50 leading-snug mt-0.5">Website elegan untuk citra bisnis & korporasi</p>
                                    </div>
                                </a>

                                {{-- Landing Page Sales --}}
                                <a href="{{ route('index.company.profile') }}#layanan" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-white/5 transition-all group/item">
                                    <div class="w-8 h-8 rounded-lg bg-emerald-500/15 text-emerald-400 flex items-center justify-center shrink-0 mt-0.5 border border-emerald-500/20 group-hover/item:scale-105 transition-transform">
                                        <i class="fa-solid fa-bullhorn text-xs"></i>
                                    </div>
                                    <div>
                                        <span class="text-xs font-semibold text-white group-hover/item:text-brand-accent block transition-colors">Landing Page Sales</span>
                                        <p class="text-[11px] text-white/50 leading-snug mt-0.5">Halaman promosi konversi tinggi untuk iklan</p>
                                    </div>
                                </a>

                                {{-- E-Commerce --}}
                                <a href="{{ route('index.company.profile') }}#layanan" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-white/5 transition-all group/item">
                                    <div class="w-8 h-8 rounded-lg bg-indigo-500/15 text-indigo-400 flex items-center justify-center shrink-0 mt-0.5 border border-indigo-500/20 group-hover/item:scale-105 transition-transform">
                                        <i class="fa-solid fa-cart-shopping text-xs"></i>
                                    </div>
                                    <div>
                                        <span class="text-xs font-semibold text-white group-hover/item:text-brand-accent block transition-colors">Toko Online</span>
                                        <p class="text-[11px] text-white/50 leading-snug mt-0.5">Katalog produk, keranjang & payment gateway</p>
                                    </div>
                                </a>

                                {{-- Web App & SaaS --}}
                                <a href="{{ route('index.company.profile') }}#produk-live" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-white/5 transition-all group/item">
                                    <div class="w-8 h-8 rounded-lg bg-cyan-500/15 text-cyan-400 flex items-center justify-center shrink-0 mt-0.5 border border-cyan-500/20 group-hover/item:scale-105 transition-transform">
                                        <i class="fa-solid fa-cubes text-xs"></i>
                                    </div>
                                    <div>
                                        <span class="text-xs font-semibold text-white group-hover/item:text-brand-accent block transition-colors">Web App & SaaS</span>
                                        <p class="text-[11px] text-white/50 leading-snug mt-0.5">Sistem custom, portal dashboard & automasi</p>
                                    </div>
                                </a>
                            </div>

                            {{-- Featured Promo Card: Google Review Card --}}
                            @unless($hideReviewCard)
                            <div class="pt-2 border-t border-white/5">
                                <a href="{{ route('landing.google_review_card') }}" class="flex items-center justify-between p-2.5 rounded-xl bg-gradient-to-r from-blue-600/15 to-indigo-600/15 hover:from-blue-600/25 hover:to-indigo-600/25 border border-blue-500/30 transition-all group/card">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-blue-500/20 text-brand-accent flex items-center justify-center shrink-0 border border-blue-400/30 group-hover/card:scale-105 transition-transform">
                                            <i class="fa-solid fa-qrcode text-xs"></i>
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <span class="text-xs font-bold text-white group-hover/card:text-brand-accent transition-colors">Google Review Card Siap Cetak</span>
                                                <span class="px-2 py-0.5 rounded-full bg-cyan-400/20 text-cyan-300 border border-cyan-400/30 text-[9px] font-extrabold uppercase tracking-wide">Hot Promo</span>
                                            </div>
                                            <p class="text-[11px] text-white/50 leading-snug mt-0.5">Tingkatkan bintang 5 Google Maps · File siap cetak kirim WA</p>
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0 ml-3">
                                        <span class="text-xs font-black text-brand-accent font-mono block">Rp 20.000</span>
                                        <span class="text-[10px] text-white/40 block line-through">Rp 75.000</span>
                                    </div>
                                </a>
                            </div>
                            @endunless

                            {{-- Footer Dropdown --}}
                            <div class="mt-2 pt-2 border-t border-white/5 flex items-center justify-between px-2.5 text-[11px]">
                                <a href="{{ route('index.company.profile') }}#layanan" class="text-brand-accent hover:underline flex items-center gap-1 font-medium">
                                    <i class="fa-solid fa-tag text-[10px]"></i> Lihat Semua Paket Harga
                                </a>
                                <span class="text-white/40">Mulai Rp 700rb-an</span>
                            </div>

                        </div>
                    </div>
                </div>

                @endunless

                @unless($isTopupArea)
                {{-- Portofolio --}}
                <a href="{{ route('landing.portfolio') }}" class="px-3 xl:px-3.5 py-2 rounded-xl text-xs xl:text-sm font-medium text-white/80 hover:text-white hover:bg-white/5 transition-all whitespace-nowrap">
                    Portofolio
                </a>
                @endunless
                @unless($hideTopup)
                <a href="{{ route('topup.index') }}" class="px-3 xl:px-3.5 py-2 rounded-xl text-xs xl:text-sm font-medium text-white/80 hover:text-white hover:bg-white/5 transition-all whitespace-nowrap">
                    Top-Up Game
                </a>
                @endunless

                @unless($isTopupArea)
                {{-- Dropdown: Program & Karir --}}
                <div class="relative group py-2">
                    <button class="px-3 xl:px-3.5 py-2 rounded-xl text-xs xl:text-sm font-medium text-white/80 hover:text-white hover:bg-white/5 transition-all flex items-center gap-1.5 focus:outline-none cursor-pointer whitespace-nowrap">
                        <span>Program & Karir</span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-white/40 transition-transform duration-300 group-hover:rotate-180 group-hover:text-brand-accent"></i>
                    </button>

                    <div class="absolute top-full right-0 w-72 pt-3 hidden group-hover:block transition-all duration-200 z-50">
                        <div class="bg-[#0B1120]/95 backdrop-blur-2xl border border-white/10 rounded-2xl p-2.5 shadow-2xl shadow-black/80 space-y-1">

                            {{-- Sobat Scalify --}}
                            <a href="{{ route('sobat-scalify') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-white/5 transition-all group/item">
                                <div class="w-8 h-8 rounded-lg bg-amber-500/15 text-amber-400 flex items-center justify-center shrink-0 mt-0.5 border border-amber-500/20 group-hover/item:scale-105 transition-transform">
                                    <i class="fa-solid fa-handshake text-xs"></i>
                                </div>
                                <div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-xs font-semibold text-white group-hover/item:text-brand-accent">Sobat Scalify</span>
                                        <span class="px-1.5 py-0.2 bg-amber-500/20 text-amber-300 text-[9px] font-bold rounded-full border border-amber-500/30">Partner</span>
                                    </div>
                                    <p class="text-[11px] text-white/50 leading-tight mt-0.5">Program kemitraan & raih penghasilan komisi</p>
                                </div>
                            </a>

                            {{-- Karir --}}
                            <a href="{{ route('landing.careers') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-white/5 transition-all group/item">
                                <div class="w-8 h-8 rounded-lg bg-emerald-500/15 text-emerald-400 flex items-center justify-center shrink-0 mt-0.5 border border-emerald-500/20 group-hover/item:scale-105 transition-transform">
                                    <i class="fa-solid fa-briefcase text-xs"></i>
                                </div>
                                <div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-xs font-semibold text-white group-hover/item:text-brand-accent">Karir & Lowongan</span>
                                        <span class="px-1.5 py-0.2 bg-emerald-500/20 text-emerald-300 text-[9px] font-bold rounded-full border border-emerald-500/30">Hiring</span>
                                    </div>
                                    <p class="text-[11px] text-white/50 leading-tight mt-0.5">Bergabung dengan tim tech & digital agency</p>
                                </div>
                            </a>

                            {{-- Template CV & AI Builder --}}
                            <a href="{{ route('layanan.cv') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-white/5 transition-all group/item">
                                <div class="w-8 h-8 rounded-lg bg-cyan-500/15 text-cyan-400 flex items-center justify-center shrink-0 mt-0.5 border border-cyan-500/20 group-hover/item:scale-105 transition-transform">
                                    <i class="fa-solid fa-file-invoice text-xs"></i>
                                </div>
                                <div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-xs font-semibold text-white group-hover/item:text-brand-accent">Template CV & AI</span>
                                        <span class="px-1.5 py-0.2 bg-cyan-500/20 text-cyan-300 text-[9px] font-bold rounded-full border border-cyan-500/30">AI Tools</span>
                                    </div>
                                    <p class="text-[11px] text-white/50 leading-tight mt-0.5">Buat CV profesional standar HRD & ATS</p>
                                </div>
                            </a>

                            {{-- Tentang Kami --}}
                            <a href="{{ route('index.company.profile') }}#ownerprofile" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-white/5 transition-all group/item">
                                <div class="w-8 h-8 rounded-lg bg-blue-500/15 text-blue-400 flex items-center justify-center shrink-0 mt-0.5 border border-blue-500/20 group-hover/item:scale-105 transition-transform">
                                    <i class="fa-solid fa-user-tie text-xs"></i>
                                </div>
                                <div>
                                    <span class="text-xs font-semibold text-white group-hover/item:text-brand-accent">Tentang Kami & Founder</span>
                                    <p class="text-[11px] text-white/50 leading-tight mt-0.5">Profil agensi dan visi Scalify Intelligence</p>
                                </div>
                            </a>

                        </div>
                    </div>
                </div>

                @endunless

                {{-- Blog --}}
                <a href="{{ route('landing.blogs') }}" class="px-3 xl:px-3.5 py-2 rounded-xl text-xs xl:text-sm font-medium text-white/80 hover:text-white hover:bg-white/5 transition-all whitespace-nowrap">
                    Blog
                </a>

            </div>

            {{-- Right Actions (Search Icon + WA CTA + Mobile Toggle) --}}
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">

                {{-- Compact Search Button / Modal Trigger (Desktop) --}}
                <div class="relative group/search hidden md:block">
                    <button type="button" id="search-desktop-trigger" onclick="toggleDesktopSearch()" class="w-9 h-9 rounded-full bg-white/5 hover:bg-white/10 border border-white/10 text-white/70 hover:text-white flex items-center justify-center transition-all cursor-pointer" title="Cari di Blog & Layanan">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </button>

                    {{-- Floating Search Popover --}}
                    <div id="desktop-search-popover" class="absolute top-full right-0 mt-2 w-80 hidden z-50">
                        <div class="bg-[#0B1120]/95 backdrop-blur-xl border border-white/15 rounded-2xl p-2 shadow-2xl shadow-black/90">
                            <form action="{{ route('landing.blogs') }}" method="GET" class="relative flex items-center">
                                <i class="fa-solid fa-magnifying-glass text-white/40 text-xs ml-3 mr-2"></i>
                                <input type="text" name="search" placeholder="Cari artikel, topik, layanan..." class="w-full bg-transparent text-xs text-white placeholder-white/40 py-1.5 pr-2 focus:outline-none" autofocus>
                                <button type="submit" class="bg-brand-accent hover:opacity-90 text-white text-[10px] font-bold px-3 py-1.5 rounded-xl shrink-0 transition-opacity">
                                    Cari
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                @if($isTopupArea)
                {{-- Akun customer (desktop) --}}
                <div class="hidden md:flex items-center gap-2 pl-3 ml-1 border-l border-white/10">
                    @if($customer)
                    <div class="relative group py-1">
                        <button type="button" class="flex items-center gap-2 pl-1 pr-3 py-1 rounded-full bg-white/5 hover:bg-white/10 border border-white/10 transition-colors focus:outline-none">
                            <span class="w-7 h-7 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-white text-xs font-bold flex items-center justify-center">{{ mb_strtoupper(mb_substr($customer->name, 0, 1)) }}</span>
                            <span class="text-xs font-semibold text-white max-w-[96px] truncate whitespace-nowrap">{{ \Illuminate\Support\Str::of($customer->name)->before(' ') }}</span>
                            <i class="fa-solid fa-chevron-down text-[9px] text-white/40 transition-transform group-hover:rotate-180"></i>
                        </button>
                        <div class="absolute top-full right-0 w-56 pt-2 hidden group-hover:block z-50">
                            <div class="bg-[#0B1120]/95 backdrop-blur-2xl border border-white/10 rounded-2xl p-2 shadow-2xl shadow-black/80">
                                <div class="px-3 py-2 border-b border-white/5 mb-1">
                                    <p class="text-xs font-semibold text-white truncate">{{ $customer->name }}</p>
                                    <p class="text-[11px] text-white/45 truncate">{{ $customer->email }}</p>
                                    <p class="text-[11px] text-amber-300 mt-1"><i class="fa-solid fa-gift mr-1"></i>{{ number_format($customer->points, 0, ',', '.') }} poin</p>
                                </div>
                                <a href="{{ route('customer.account') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs text-white/80 hover:text-white hover:bg-white/5 transition-colors"><i class="fa-solid fa-clock-rotate-left w-4 text-center text-brand-accent"></i> Riwayat Pesanan</a>
                                <form action="{{ route('customer.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs text-white/80 hover:text-white hover:bg-white/5 transition-colors"><i class="fa-solid fa-arrow-right-from-bracket w-4 text-center text-white/40"></i> Keluar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @else
                    <a href="{{ route('customer.login') }}" class="whitespace-nowrap text-sm font-medium text-white/75 hover:text-white px-3 py-2 rounded-full hover:bg-white/5 transition-all">Masuk</a>
                    <a href="{{ route('customer.register') }}" class="inline-flex items-center gap-1.5 whitespace-nowrap text-sm font-semibold text-white px-4 py-2 rounded-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 shadow-lg shadow-blue-500/20 border border-white/10 active:scale-95 transition-all">
                        <i class="fa-solid fa-gift text-[11px] text-amber-300"></i> Daftar
                    </a>
                    @endif
                </div>

                {{-- Akun customer (mobile): ikon + petunjuk reward --}}
                @unless($customer)
                <div class="md:hidden relative"
                     x-data="{ tip: false, init() { if (!localStorage.getItem('rewardTipSeen')) setTimeout(() => this.tip = true, 800); }, close() { this.tip = false; localStorage.setItem('rewardTipSeen', '1'); } }">
                    <a href="{{ route('customer.login') }}" aria-label="Masuk atau daftar, dapat reward" class="relative flex items-center justify-center w-10 h-10 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-white transition-colors">
                        <i class="fa-regular fa-user text-sm"></i>
                        <span class="absolute -top-1 -right-1 flex h-3 w-3" aria-hidden="true">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-amber-400 border border-[#0B1120]"></span>
                        </span>
                    </a>

                    {{-- Bubble petunjuk --}}
                    <div x-show="tip" x-cloak x-transition.opacity.duration.200ms
                         class="absolute top-full right-0 mt-3 w-56 z-50">
                        <span class="absolute -top-1.5 right-3.5 w-3 h-3 rotate-45 bg-indigo-600 border-l border-t border-white/20" aria-hidden="true"></span>
                        <div class="relative rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 border border-white/20 shadow-xl shadow-black/50 p-3 pr-8">
                            <a href="{{ route('customer.register') }}" @click="close()" class="block">
                                <span class="block text-xs font-bold text-white"><i class="fa-solid fa-gift text-amber-300 mr-1"></i> Daftar, dapat reward!</span>
                                <span class="block text-[11px] text-white/80 mt-0.5 leading-snug">Bonus {{ \App\Http\Controllers\CustomerAuthController::WELCOME_POINTS }} poin gratis untuk akun baru.</span>
                            </a>
                            <button type="button" @click="close()" aria-label="Tutup petunjuk" class="absolute top-1.5 right-1.5 w-6 h-6 flex items-center justify-center text-white/70 hover:text-white">
                                <i class="fa-solid fa-xmark text-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @endunless
                @endif

                {{-- WhatsApp Consultation Button (disembunyikan di halaman top up) --}}
                @unless($isTopupArea)
                <a href="https://wa.me/6285221694067?text=Halo%20Scalify,%20saya%20ingin%20konsultasi%20pembuatan%20website" target="_blank" rel="noopener" class="hidden sm:inline-flex items-center gap-2 whitespace-nowrap bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white text-xs sm:text-sm font-semibold px-5 py-2.5 rounded-full shadow-lg shadow-blue-500/20 hover:shadow-blue-500/35 border border-white/10 active:scale-95 transition-all">
                    <i class="fa-brands fa-whatsapp text-sm text-emerald-300"></i>
                    <span>Konsultasi Web</span>
                </a>
                @endunless

                {{-- Mobile Hamburger Toggle --}}
                <button id="nav-toggle" aria-label="Toggle menu" aria-expanded="false" class="lg:hidden flex items-center justify-center w-10 h-10 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-white focus:outline-none transition-colors">
                    <svg id="icon-open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg id="icon-close" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" class="w-5 h-5 hidden">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

            </div>

        </div>
    </div>

    {{-- Mobile Menu Drawer --}}
    <div id="mobile-menu" class="lg:hidden overflow-hidden max-h-0 transition-all duration-300 ease-in-out border-t border-transparent bg-[#0B1120]/98 backdrop-blur-2xl">
        <div class="px-4 py-5 flex flex-col gap-2 max-h-[80vh] overflow-y-auto">

            {{-- Search Bar (Mobile) --}}
            <form action="{{ route('landing.blogs') }}" method="GET" class="mb-2">
                <div class="flex items-center bg-white/5 border border-white/15 rounded-xl px-3.5 py-2 focus-within:border-brand-accent">
                    <i class="fa-solid fa-magnifying-glass text-white/40 text-xs mr-2"></i>
                    <input type="text" name="search" placeholder="Cari layanan, artikel..." class="w-full bg-transparent text-xs text-white placeholder-white/40 focus:outline-none">
                    <button type="submit" class="bg-brand-accent text-white text-[11px] font-bold px-3 py-1 rounded-lg shrink-0">Cari</button>
                </div>
            </form>

            @if($isTopupArea)
            {{-- Akun customer (mobile) --}}
            <div class="rounded-xl bg-gradient-to-r from-blue-600/15 to-indigo-600/15 border border-blue-500/30 p-3">
                @if($customer)
                <div class="flex items-center justify-between gap-3">
                    <a href="{{ route('customer.account') }}" class="mobile-nav-link text-xs font-semibold text-white truncate"><i class="fa-solid fa-circle-user mr-1.5 text-brand-accent"></i>{{ $customer->name }}</a>
                    <form action="{{ route('customer.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-[11px] font-bold text-white/80 px-3 py-1.5 rounded-lg border border-white/15">Keluar</button>
                    </form>
                </div>
                @else
                <p class="text-xs text-white/70 mb-2.5">Daftar gratis &amp; dapat bonus {{ \App\Http\Controllers\CustomerAuthController::WELCOME_POINTS }} poin reward. Riwayat pesanan juga tersimpan.</p>
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('customer.login') }}" class="mobile-nav-link text-center text-xs font-semibold text-white py-2.5 rounded-lg border border-white/20 hover:bg-white/5">Masuk</a>
                    <a href="{{ route('customer.register') }}" class="mobile-nav-link text-center text-xs font-bold text-white py-2.5 rounded-lg bg-gradient-to-r from-blue-600 to-indigo-600">Daftar</a>
                </div>
                @endif
            </div>
            @endif

            <a href="{{ route('index.company.profile') }}" class="mobile-nav-link text-sm text-white/90 font-medium px-3.5 py-2.5 rounded-xl hover:bg-white/5 transition-all">Home</a>

            @unless($hideTopup)
            {{-- Top-Up Game: selalu tampil di menu HP (sama seperti desktop). --}}
            <a href="{{ route('topup.index') }}" class="mobile-nav-link flex items-center justify-between text-sm font-medium px-3.5 py-2.5 rounded-xl transition-all {{ $isTopupArea ? 'bg-white/5 text-white' : 'text-white/90 hover:bg-white/5' }}" data-mobile-topup>
                <span class="flex items-center gap-2.5"><i class="fa-solid fa-gamepad text-indigo-400 w-4 text-center"></i> Top-Up Game</span>
                <span class="px-2 py-0.5 bg-indigo-500/20 text-indigo-300 border border-indigo-400/30 text-[10px] font-bold rounded-full">Instan</span>
            </a>
            @endunless

            @unless($isTopupArea)
            {{-- Mobile Collapsible: Layanan --}}
            <div class="rounded-xl bg-white/[0.02] border border-white/5 p-2">
                <div class="text-[10px] uppercase font-bold text-white/40 px-2 py-1 tracking-wider">Layanan & Solusi</div>
                <div class="flex flex-col gap-1 mt-1">
                    <a href="{{ route('index.company.profile') }}#layanan" class="mobile-nav-link flex items-center gap-2.5 text-xs text-white/80 font-medium px-2.5 py-2 rounded-lg hover:bg-white/5">
                        <i class="fa-solid fa-laptop-code text-blue-400 w-4 text-center"></i> Company Profile
                    </a>
                    <a href="{{ route('index.company.profile') }}#layanan" class="mobile-nav-link flex items-center gap-2.5 text-xs text-white/80 font-medium px-2.5 py-2 rounded-lg hover:bg-white/5">
                        <i class="fa-solid fa-bullhorn text-emerald-400 w-4 text-center"></i> Landing Page Sales
                    </a>
                    <a href="{{ route('index.company.profile') }}#layanan" class="mobile-nav-link flex items-center gap-2.5 text-xs text-white/80 font-medium px-2.5 py-2 rounded-lg hover:bg-white/5">
                        <i class="fa-solid fa-cart-shopping text-indigo-400 w-4 text-center"></i> Toko Online / E-Commerce
                    </a>
                    <a href="{{ route('index.company.profile') }}#produk-live" class="mobile-nav-link flex items-center gap-2.5 text-xs text-white/80 font-medium px-2.5 py-2 rounded-lg hover:bg-white/5">
                        <i class="fa-solid fa-cubes text-cyan-400 w-4 text-center"></i> Web App & SaaS
                    </a>
                    <a href="{{ route('index.company.profile') }}#layanan" class="mobile-nav-link flex items-center justify-between text-xs text-brand-accent font-semibold px-2.5 py-2 rounded-lg hover:bg-white/5">
                        <span class="flex items-center gap-2.5"><i class="fa-solid fa-tag text-brand-accent w-4 text-center"></i> Semua Paket Harga</span>
                        <span class="text-[10px] text-white/50">Mulai 700rb</span>
                    </a>
                </div>
            </div>

            @unless($hideReviewCard)
            {{-- Google Review Card Mobile Banner --}}
            <a href="{{ route('landing.google_review_card') }}" class="mobile-nav-link flex items-center justify-between text-xs font-semibold text-white/90 bg-white/5 border border-white/10 px-3.5 py-2.5 rounded-xl hover:bg-white/10 transition-all">
                <span class="flex items-center gap-2.5"><i class="fa-solid fa-qrcode text-brand-accent text-sm"></i> Google Review Card Siap Cetak</span>
                <span class="px-2 py-0.5 bg-blue-500/20 text-brand-accent border border-blue-400/30 text-[10px] font-bold rounded-full">Rp 20.000</span>
            </a>
            @endunless

            <a href="{{ route('landing.portfolio') }}" class="mobile-nav-link text-sm text-white/90 font-medium px-3.5 py-2.5 rounded-xl hover:bg-white/5 transition-all">Portofolio Klien</a>
            <a href="{{ route('index.company.profile') }}#produk-live" class="mobile-nav-link text-sm text-white/90 font-medium px-3.5 py-2.5 rounded-xl hover:bg-white/5 transition-all">Produk Live</a>

            {{-- Mobile Collapsible: Program & Karir --}}
            <div class="rounded-xl bg-white/[0.02] border border-white/5 p-2">
                <div class="text-[10px] uppercase font-bold text-white/40 px-2 py-1 tracking-wider">Program & Info</div>
                <div class="flex flex-col gap-1 mt-1">
                    <a href="{{ route('sobat-scalify') }}" class="mobile-nav-link flex items-center justify-between text-xs text-white/80 font-medium px-2.5 py-2 rounded-lg hover:bg-white/5">
                        <span class="flex items-center gap-2.5"><i class="fa-solid fa-handshake text-amber-400 w-4 text-center"></i> Sobat Scalify (Partner)</span>
                        <span class="px-2 py-0.2 bg-amber-500/20 text-amber-300 text-[9px] font-bold rounded-full">Cuan</span>
                    </a>
                    <a href="{{ route('landing.careers') }}" class="mobile-nav-link flex items-center justify-between text-xs text-white/80 font-medium px-2.5 py-2 rounded-lg hover:bg-white/5">
                        <span class="flex items-center gap-2.5"><i class="fa-solid fa-briefcase text-emerald-400 w-4 text-center"></i> Karir & Lowongan</span>
                        <span class="px-2 py-0.2 bg-emerald-500/20 text-emerald-300 text-[9px] font-bold rounded-full">Hiring</span>
                    </a>
                    <a href="{{ route('layanan.cv') }}" class="mobile-nav-link flex items-center justify-between text-xs text-white/80 font-medium px-2.5 py-2 rounded-lg hover:bg-white/5">
                        <span class="flex items-center gap-2.5"><i class="fa-solid fa-file-invoice text-cyan-400 w-4 text-center"></i> Template CV & AI Builder</span>
                        <span class="px-2 py-0.2 bg-cyan-500/20 text-cyan-300 text-[9px] font-bold rounded-full">Baru</span>
                    </a>
                    <a href="{{ route('index.company.profile') }}#ownerprofile" class="mobile-nav-link flex items-center gap-2.5 text-xs text-white/80 font-medium px-2.5 py-2 rounded-lg hover:bg-white/5">
                        <i class="fa-solid fa-user-tie text-blue-400 w-4 text-center"></i> Tentang Kami & Founder
                    </a>
                </div>
            </div>

            @endunless

            <a href="{{ route('landing.blogs') }}" class="mobile-nav-link text-sm text-white/90 font-medium px-3.5 py-2.5 rounded-xl hover:bg-white/5 transition-all">Blog & Insight</a>

            @unless($isTopupArea)
            {{-- WhatsApp Consultation Mobile Button --}}
            <div class="mt-2 pt-2">
                <a href="https://wa.me/6285221694067?text=Halo%20Scalify,%20saya%20ingin%20konsultasi%20pembuatan%20website" target="_blank" rel="noopener" class="flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-xs font-semibold px-5 py-3 rounded-xl shadow-lg shadow-blue-500/20 active:scale-95 transition-all">
                    <i class="fa-brands fa-whatsapp text-base text-emerald-300"></i>
                    <span>Konsultasi via WhatsApp</span>
                </a>
            </div>
            @endunless

        </div>
    </div>
</nav>

<script>
    (function() {
        const toggle = document.getElementById('nav-toggle');
        const menu = document.getElementById('mobile-menu');
        const iconOpen = document.getElementById('icon-open');
        const iconClose = document.getElementById('icon-close');
        let open = false;

        if (!toggle || !menu) return;

        function openMenu() {
            open = true;
            toggle.setAttribute('aria-expanded', 'true');
            menu.style.maxHeight = menu.scrollHeight + 'px';
            menu.style.borderTopColor = 'rgba(255,255,255,0.08)';
            if (iconOpen) iconOpen.style.display = 'none';
            if (iconClose) iconClose.style.display = 'block';
        }

        function closeMenu() {
            open = false;
            toggle.setAttribute('aria-expanded', 'false');
            menu.style.maxHeight = '0';
            menu.style.borderTopColor = 'transparent';
            if (iconOpen) iconOpen.style.display = 'block';
            if (iconClose) iconClose.style.display = 'none';
        }

        toggle.addEventListener('click', function() {
            open ? closeMenu() : openMenu();
        });

        document.querySelectorAll('.mobile-nav-link').forEach(function(link) {
            link.addEventListener('click', closeMenu);
        });

        document.addEventListener('click', function(e) {
            if (open && !menu.contains(e.target) && !toggle.contains(e.target)) {
                closeMenu();
            }
        });
    })();

    function toggleDesktopSearch() {
        const popover = document.getElementById('desktop-search-popover');
        if (!popover) return;
        popover.classList.toggle('hidden');
        if (!popover.classList.contains('hidden')) {
            const input = popover.querySelector('input');
            if (input) input.focus();
        }
    }

    // Close search popover when clicking outside
    document.addEventListener('click', function(e) {
        const popover = document.getElementById('desktop-search-popover');
        const trigger = document.getElementById('search-desktop-trigger');
        if (popover && !popover.classList.contains('hidden')) {
            if (!popover.contains(e.target) && trigger && !trigger.contains(e.target)) {
                popover.classList.add('hidden');
            }
        }
    });

</script>
