{{-- Website sesuai jenis usaha → halaman /jasa-pembuatan-website/{slug} (data: App\Support\NichePages) --}}
<section id="jenis-usaha" class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 bg-[#090d29] relative z-20 border-t border-white/5">
    <div class="max-w-6xl mx-auto">
        <div class="mb-10 text-left">
            <div class="text-cyan-400 font-extrabold text-[11px] sm:text-xs tracking-[0.2em] uppercase mb-1.5 flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span><span>SESUAI JENIS USAHA</span>
            </div>
            <h2 class="font-sans font-black text-2xl sm:text-3xl lg:text-4xl text-white tracking-tight mb-3">Website untuk usaha kamu</h2>
            <p class="text-white/60 text-xs sm:text-sm leading-relaxed max-w-3xl">Pilih jenis usaha untuk melihat fitur, harga, dan contoh website yang sudah kami siapkan.</p>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
            @foreach (\App\Support\NichePages::all() as $slug => $niche)
            <a href="{{ route('niche.show', $slug) }}" class="group bg-brand-navy/60 border border-white/10 rounded-2xl p-4 sm:p-5 hover:border-brand-accent/50 hover:-translate-y-1 transition-all duration-300 flex items-center gap-3">
                <span class="w-10 h-10 shrink-0 rounded-xl bg-brand-accent/15 border border-brand-accent/30 flex items-center justify-center text-brand-accent"><i class="fa-solid {{ $niche['icon'] }}"></i></span>
                <span class="text-white font-semibold text-xs sm:text-sm leading-snug">Website {{ $niche['short'] }}</span>
            </a>
            @endforeach
        </div>
    </div>
</section>
