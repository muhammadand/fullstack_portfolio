{{-- ══════════════════════════════════════════════════
     PAKET KONTEN AUTOPILOT & AUTOMATION (+ website opsional)
     Satu sumber dengan API Scalify Office: App\Support\ServiceCatalog — harga di sini = harga yang ditawarkan agent WA.
     Pemakaian: @include('company.partials.service_catalog', ['categories' => ['konten', 'automation']])
══════════════════════════════════════════════════ --}}
@php
    $catalog = \App\Support\ServiceCatalog::catalog();
    $categories = $categories ?? ['konten', 'automation'];
    $meta = [
        'konten' => ['title' => 'Konten Autopilot untuk Perusahaan', 'icon' => 'fa-bullhorn',
            'desc' => 'Konten dibuat tiap hari sesuai brand Anda, lalu diposting otomatis ke Instagram, Facebook, Threads, YouTube Shorts, dan TikTok. Chat calon pelanggan dibalas bot WhatsApp 24 jam. Lebih hemat dari menggaji admin konten.',
            'notes' => $catalog['konten_notes']],
        'automation' => ['title' => 'Automation Chat & Sosial Media', 'icon' => 'fa-robot',
            'desc' => 'Balas chat WhatsApp, Instagram, dan Facebook otomatis supaya calon pembeli tidak hilang saat Anda sibuk.',
            'notes' => $catalog['automation_notes']],
        'website' => ['title' => 'Pembuatan Website', 'icon' => 'fa-globe',
            'desc' => 'Website rapi di HP, mudah ditemukan di Google, dengan tombol WhatsApp untuk pelanggan.', 'notes' => []],
    ];
    $rp = fn ($n) => \App\Support\ServiceCatalog::rupiah((int) $n);
@endphp
<section id="paket-autopilot" class="bg-[#090d29] py-16 sm:py-24 px-4 sm:px-6 lg:px-8 border-t border-white/5 relative z-20 overflow-hidden">
    <div class="absolute top-1/4 right-0 w-[500px] h-[350px] bg-indigo-600/10 blur-[140px] rounded-full pointer-events-none"></div>
    <div class="max-w-7xl mx-auto relative z-10">
        <div class="text-center mb-14">
            <span class="text-brand-accent font-extrabold text-[11px] sm:text-xs tracking-[0.25em] uppercase bg-brand-accent/10 border border-brand-accent/25 px-4 py-1.5 rounded-full inline-block mb-3">
                AUTOMASI BISNIS
            </span>
            <h2 class="font-sans font-black text-3xl sm:text-4xl md:text-5xl text-white mb-4 leading-tight tracking-tight">Sosial Media &amp; Chat Jalan Sendiri</h2>
            <p class="text-white/60 max-w-2xl mx-auto text-xs sm:text-sm leading-relaxed">
                Harga transparan. Mulai dengan DP {{ $catalog['rules']['dp_percent'] }}%, sisanya saat sistem siap dipakai.
            </p>
        </div>

        @foreach ($categories as $key)
            @php $g = $meta[$key]; @endphp
            <div class="mb-14 last:mb-6">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-11 h-11 rounded-xl bg-brand-accent/15 border border-brand-accent/30 flex items-center justify-center text-brand-accent text-lg"><i class="fas {{ $g['icon'] }}"></i></div>
                    <h3 class="font-bold text-xl sm:text-2xl text-white">{{ $g['title'] }}</h3>
                </div>
                <p class="text-white/60 text-xs sm:text-sm mb-7 max-w-3xl leading-relaxed">{{ $g['desc'] }}</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 items-stretch">
                    @foreach ($catalog[$key] as $p)
                        <div class="relative {{ $p['popular'] ? 'bg-gradient-to-b from-blue-600/30 via-indigo-600/20 to-[#0A0E2A]/70 border-2 border-brand-accent/80' : 'bg-white/[0.04] border border-white/10 hover:border-white/20' }} rounded-3xl p-6 flex flex-col text-white backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-glow-sm">
                            @if ($p['popular'])
                                <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-gradient-to-r from-amber-400 to-amber-500 text-slate-950 text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full">Paling dipilih</div>
                            @endif
                            <h4 class="font-bold text-lg text-white mb-1">{{ $p['name'] }}</h4>
                            <p class="text-xs text-white/60 leading-relaxed mb-4">{{ $p['best_for'] }}</p>
                            <p class="text-2xl font-extrabold text-white">
                                @if ($p['price_prefix'])<span class="text-xs font-medium text-white/50">{{ $p['price_prefix'] }} </span>@endif{{ $rp($p['setup_price']) }}
                            </p>
                            <p class="text-[11px] text-white/50 mb-4">biaya awal · {{ $p['recurring_label'] }}</p>
                            <ul class="space-y-2 text-xs text-white/80 mb-5 flex-1">
                                @foreach ($p['features'] as $f)
                                    <li class="flex items-start gap-2"><i class="fas fa-check text-brand-accent mt-0.5"></i><span>{{ $f }}</span></li>
                                @endforeach
                            </ul>
                            <p class="text-[11px] text-white/50 mb-3">Pengerjaan {{ $p['delivery'] }}</p>
                            <a href="https://wa.me/6285221694067?text={{ rawurlencode('Halo Scalify, saya tertarik paket '.$p['name'].'. Boleh dijelaskan lebih lanjut?') }}" target="_blank" rel="noopener"
                               class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white text-xs sm:text-sm font-bold flex items-center justify-center gap-2 transition">
                                <i class="fab fa-whatsapp text-base text-green-400"></i> {{ $p['orderable'] ? 'Tanya / pesan paket ini' : 'Konsultasi dulu' }}
                            </a>
                        </div>
                    @endforeach
                </div>
                @if ($g['notes'])
                    <ul class="mt-4 text-[11px] text-white/45 space-y-1">
                        @foreach ($g['notes'] as $n)<li>• {{ $n }}</li>@endforeach
                    </ul>
                @endif
            </div>
        @endforeach

        @if (in_array('automation', $categories, true))
            <p class="text-center text-xs text-white/50">{{ $catalog['rules']['bundle_rule'] }}</p>
        @endif
    </div>
</section>
