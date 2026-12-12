{{-- ══════════════════════════════════════════════════
     INTEGRASI OMNICHANNEL — semua kanal jualan, sosial media & chat jadi SATU sistem
     Desktop: diagram hub (kanal kiri → Scalify Hub → kanal kanan) dengan garis aliran data.
     Mobile: bertumpuk (marketplace → hub → sosial & chat).
══════════════════════════════════════════════════ --}}
@php
    $marketplaces = [
        ['name' => 'Shopee', 'icon' => 'fa-solid fa-bag-shopping', 'color' => '#EE4D2D', 'desc' => 'Pesanan & stok'],
        ['name' => 'Tokopedia', 'icon' => 'fa-solid fa-store', 'color' => '#42B549', 'desc' => 'Pesanan & stok'],
        ['name' => 'Shopify', 'icon' => 'fa-brands fa-shopify', 'color' => '#95BF47', 'desc' => 'Produk & order'],
        ['name' => 'Website Anda', 'icon' => 'fa-solid fa-globe', 'color' => '#60A5FA', 'desc' => 'Toko online sendiri'],
    ];
    $socials = [
        ['name' => 'WhatsApp', 'icon' => 'fa-brands fa-whatsapp', 'color' => '#25D366', 'desc' => 'Chat & bot AI'],
        ['name' => 'Instagram', 'icon' => 'fa-brands fa-instagram', 'color' => '#E1306C', 'desc' => 'Posting & DM'],
        ['name' => 'Facebook', 'icon' => 'fa-brands fa-facebook', 'color' => '#1877F2', 'desc' => 'Posting & Messenger'],
        ['name' => 'Threads', 'icon' => 'fa-brands fa-threads', 'color' => '#FFFFFF', 'desc' => 'Posting otomatis'],
        ['name' => 'TikTok', 'icon' => 'fa-brands fa-tiktok', 'color' => '#25F4EE', 'desc' => 'Upload video'],
        ['name' => 'Telegram', 'icon' => 'fa-brands fa-telegram', 'color' => '#26A5E4', 'desc' => 'Bot & notifikasi'],
    ];
    $capabilities = [
        ['icon' => 'fa-boxes-stacked', 'color' => 'text-orange-400', 'title' => 'Stok & Pesanan Sinkron', 'desc' => 'Order masuk dari Shopee, Tokopedia, Shopify, atau website — stok di semua toko ikut terupdate otomatis. Tidak ada lagi oversell.'],
        ['icon' => 'fa-comments', 'color' => 'text-emerald-400', 'title' => 'Satu Inbox Semua Chat', 'desc' => 'Chat WhatsApp, DM Instagram, Messenger, dan Telegram masuk ke satu tempat. Bot AI membalas 24 jam, CS tinggal ambil alih.'],
        ['icon' => 'fa-calendar-check', 'color' => 'text-pink-400', 'title' => 'Konten Posting Serentak', 'desc' => 'Satu konten dijadwalkan sekali, terbit otomatis di Instagram, Facebook, Threads, dan TikTok. Digital marketing jalan sendiri.'],
        ['icon' => 'fa-chart-pie', 'color' => 'text-sky-400', 'title' => 'Laporan di Satu Dashboard', 'desc' => 'Omzet semua marketplace, performa konten, dan leads dari chat terlihat di satu dashboard — keputusan bisnis lebih cepat.'],
    ];
@endphp
<section id="integrasi" class="bg-brand-dark py-16 sm:py-24 px-4 sm:px-6 lg:px-8 border-t border-white/5 relative z-20 overflow-hidden">
    <div class="absolute top-1/3 left-1/2 -translate-x-1/2 w-[760px] h-[420px] bg-blue-600/15 blur-[140px] rounded-full pointer-events-none"></div>
    <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 28px 28px;"></div>

    <div class="max-w-7xl mx-auto relative z-10">

        {{-- Header --}}
        <div class="text-center mb-12 sm:mb-16">
            <div class="mb-4"><span class="eyebrow">INTEGRASI SISTEM TERPADU</span></div>
            <h2 class="section-title mb-4">
                Bukan Sekadar Website.<br class="hidden sm:inline" />
                <span class="text-shimmer bg-gradient-to-r from-blue-400 via-cyan-300 to-indigo-400 bg-clip-text text-transparent">Semua Kanal Bisnis Jadi Satu Sistem.</span>
            </h2>
            <p class="section-lead max-w-2xl mx-auto">
                Marketplace, toko online, sosial media, dan chat pelanggan biasanya diurus terpisah. Kami menghubungkan semuanya ke satu sistem — pesanan, stok, chat, dan konten berjalan otomatis dari satu dashboard.
            </p>
        </div>

        {{-- Diagram hub --}}
        <div class="grid grid-cols-1 lg:grid-cols-[1fr_minmax(300px,360px)_1fr] gap-6 lg:gap-14 items-center mb-14 sm:mb-20">

            {{-- Kiri: marketplace & toko --}}
            <div>
                <p class="text-[11px] font-bold tracking-[0.16em] uppercase text-white/45 mb-3 lg:text-right">Marketplace & Toko Online</p>
                <ul class="grid grid-cols-2 lg:grid-cols-1 gap-3" aria-label="Integrasi marketplace">
                    @foreach ($marketplaces as $i => $ch)
                    <li class="integration-chip integration-chip--left card-ui" style="--chip: {{ $ch['color'] }}; --flow-delay: {{ $i * 0.35 }}s">
                        <span class="integration-chip__icon"><i class="{{ $ch['icon'] }}" aria-hidden="true"></i></span>
                        <span class="min-w-0">
                            <span class="block text-white font-bold text-sm leading-tight">{{ $ch['name'] }}</span>
                            <span class="block text-white/50 text-xs mt-0.5">{{ $ch['desc'] }}</span>
                        </span>
                        <span class="integration-flow" aria-hidden="true"></span>
                    </li>
                    @endforeach
                </ul>
            </div>

            {{-- Tengah: Scalify Hub --}}
            <div class="relative order-first lg:order-none">
                <div class="integration-hub-ring" aria-hidden="true"></div>
                <div class="relative rounded-3xl border border-brand-accent/40 bg-gradient-to-b from-blue-600/25 via-indigo-600/15 to-brand-navy/90 p-6 sm:p-7 shadow-glow-blue">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-12 h-12 rounded-2xl bg-btn-gradient flex items-center justify-center shadow-glow-sm shrink-0">
                            <i class="fa-solid fa-diagram-project text-white text-lg" aria-hidden="true"></i>
                        </div>
                        <div>
                            <p class="text-white font-extrabold text-base leading-tight">Scalify Integration Hub</p>
                            <p class="text-emerald-300 text-xs font-semibold flex items-center gap-1.5 mt-0.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Semua kanal tersinkron
                            </p>
                        </div>
                    </div>

                    <ul class="grid grid-cols-2 gap-2 mb-5 text-xs">
                        @foreach ([['fa-receipt', 'Pesanan'], ['fa-boxes-stacked', 'Stok'], ['fa-comments', 'Chat'], ['fa-photo-film', 'Konten'], ['fa-users', 'Data Pelanggan'], ['fa-chart-line', 'Laporan']] as [$icon, $label])
                        <li class="flex items-center gap-2 rounded-xl bg-white/[0.05] border border-white/10 px-3 py-2 text-white/80">
                            <i class="fa-solid {{ $icon }} text-brand-accent w-3.5 text-center" aria-hidden="true"></i>{{ $label }}
                        </li>
                        @endforeach
                    </ul>

                    {{-- Contoh alur kerja otomatis --}}
                    <p class="text-[10px] font-bold tracking-[0.16em] uppercase text-white/40 mb-2">Contoh alur otomatis</p>
                    <ol class="space-y-2 text-xs text-white/70">
                        <li class="integration-event" style="--event-delay: 0s"><i class="fa-solid fa-bag-shopping text-[#EE4D2D]" aria-hidden="true"></i><span>Order masuk dari Shopee → stok Tokopedia & Shopify ikut berkurang</span></li>
                        <li class="integration-event" style="--event-delay: 1.2s"><i class="fa-brands fa-instagram text-[#E1306C]" aria-hidden="true"></i><span>DM Instagram dibalas bot AI → leads diteruskan ke WhatsApp CS</span></li>
                        <li class="integration-event" style="--event-delay: 2.4s"><i class="fa-solid fa-calendar-check text-pink-400" aria-hidden="true"></i><span>1 konten dijadwalkan → terbit di IG, FB, Threads & TikTok</span></li>
                    </ol>
                </div>
            </div>

            {{-- Kanan: sosial media & chat --}}
            <div>
                <p class="text-[11px] font-bold tracking-[0.16em] uppercase text-white/45 mb-3">Sosial Media & Chat</p>
                <ul class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-1 gap-3" aria-label="Integrasi sosial media dan chat">
                    @foreach ($socials as $i => $ch)
                    <li class="integration-chip integration-chip--right card-ui" style="--chip: {{ $ch['color'] }}; --flow-delay: {{ $i * 0.3 }}s">
                        <span class="integration-chip__icon"><i class="{{ $ch['icon'] }}" aria-hidden="true"></i></span>
                        <span class="min-w-0">
                            <span class="block text-white font-bold text-sm leading-tight">{{ $ch['name'] }}</span>
                            <span class="block text-white/50 text-xs mt-0.5 truncate">{{ $ch['desc'] }}</span>
                        </span>
                        <span class="integration-flow" aria-hidden="true"></span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- Kemampuan integrasi --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6 mb-12">
            @foreach ($capabilities as $cap)
            <div class="card-ui bg-brand-navy/60 border border-white/10 rounded-2xl p-6 shadow-card hover:-translate-y-1 transition-all duration-300 flex flex-col h-full group">
                <div class="w-11 h-11 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center mb-4 {{ $cap['color'] }} group-hover:scale-110 transition-transform duration-300">
                    <i class="fa-solid {{ $cap['icon'] }} text-lg" aria-hidden="true"></i>
                </div>
                <h3 class="font-bold text-base text-white mb-2">{{ $cap['title'] }}</h3>
                <p class="text-white/60 text-[13px] sm:text-sm leading-relaxed">{{ $cap['desc'] }}</p>
            </div>
            @endforeach
        </div>

        {{-- CTA --}}
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3.5">
            <a href="https://wa.me/6285221694067?text={{ rawurlencode('Halo Scalify, saya ingin konsultasi integrasi sistem (marketplace / sosial media / chat) untuk bisnis saya') }}" target="_blank" rel="noopener" class="btn-shine inline-flex items-center gap-2.5 bg-btn-gradient text-white text-sm font-bold px-7 py-3.5 rounded-full shadow-glow-blue hover:-translate-y-0.5 transition-all duration-300">
                <i class="fa-brands fa-whatsapp text-base text-emerald-300" aria-hidden="true"></i>
                <span>Konsultasi Integrasi Bisnis Saya</span>
                <span class="btn-arrow w-5 h-5 bg-white/20 rounded-full flex items-center justify-center text-[10px]" aria-hidden="true">→</span>
            </a>
            <a href="#layanan" class="inline-flex items-center gap-2 bg-white/5 border border-white/15 hover:bg-white/10 hover:border-brand-accent/40 text-white/90 hover:text-white text-sm font-semibold px-6 py-3.5 rounded-full hover:-translate-y-0.5 transition-all duration-300">
                <i class="fa-solid fa-tags text-cyan-400 text-xs" aria-hidden="true"></i>
                <span>Lihat Paket &amp; Harga</span>
            </a>
        </div>
        <p class="text-center text-[11px] text-white/35 mt-6">Shopee, Tokopedia, Shopify, Meta, TikTok, dan Telegram adalah merek milik pemiliknya masing-masing.</p>
    </div>
</section>
