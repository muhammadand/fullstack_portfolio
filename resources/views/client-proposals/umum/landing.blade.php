@php
    // Template umum (company profile netral) — dipakai demo website otomatis kalau jenis usaha tidak punya template khusus.
    // Semua isi diambil dari data prospek (nama, jenis usaha, kota, data Google Maps); tidak ada klaim karangan.
    $name = $client->brand_name ?? 'Nama Usaha';
    $type = trim((string) ($client->business_type ?? '')) ?: 'Usaha';
    $typeTitle = \Illuminate\Support\Str::title($type);
    $city = trim((string) ($client->city ?? ''));
    $meta = is_array($client->meta ?? null) ? $client->meta : [];
    $rating = isset($meta['rating']) ? (float) $meta['rating'] : null;
    $reviews = isset($meta['reviews']) ? (int) $meta['reviews'] : null;
    $address = $meta['address'] ?? null;
    $maps = $meta['maps_url'] ?? null;
    $wa = preg_replace('/\D/', '', (string) ($client->wa_number ?? ''));
    if (str_starts_with($wa, '0')) { $wa = '62'.substr($wa, 1); }
    $waLink = $wa ? 'https://wa.me/'.$wa.'?text='.rawurlencode("Halo {$name}, saya mau tanya.") : '#kontak';
    $initial = mb_strtoupper(mb_substr($name, 0, 1));
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $name }}{{ $city ? ' — '.$typeTitle.' di '.$city : ' — '.$typeTitle }}</title>
    <meta name="description" content="{{ $name }}, {{ $type }}{{ $city ? ' di '.$city : '' }}. Hubungi kami langsung lewat WhatsApp.">
    <meta name="robots" content="noindex">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; background: #F7F5F0; color: #1B1F2A; }
        .serif { font-family: 'Fraunces', Georgia, serif; }
    </style>
</head>
<body class="antialiased">
    {{-- Pita demo: jelas bahwa ini contoh dari Scalify, bukan situs resmi usaha --}}
    <div class="bg-[#1B1F2A] text-white text-xs sm:text-sm">
        <div class="max-w-6xl mx-auto px-4 py-2.5 flex flex-wrap items-center justify-center gap-x-3 gap-y-1 text-center">
            <span><i class="fas fa-wand-magic-sparkles text-amber-300"></i> Contoh tampilan website untuk <b>{{ $name }}</b>, dibuat oleh Scalify Intelligence.</span>
            <a href="{{ route('proposal.dynamic', $client->slug) }}" class="underline underline-offset-2 text-amber-300 hover:text-amber-200">Lihat paket &amp; harga</a>
        </div>
    </div>

    <header class="sticky top-0 z-30 bg-[#F7F5F0]/90 backdrop-blur border-b border-black/5">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="#" class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-[#1E4BFF] text-white flex items-center justify-center font-bold">{{ $initial }}</span>
                <span class="font-bold">{{ $name }}</span>
            </a>
            <nav class="hidden md:flex items-center gap-7 text-sm text-black/70">
                <a href="#tentang" class="hover:text-black">Tentang</a>
                <a href="#layanan" class="hover:text-black">Layanan</a>
                @if ($address || $maps)<a href="#lokasi" class="hover:text-black">Lokasi</a>@endif
            </nav>
            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="text-sm font-semibold bg-[#1E4BFF] text-white px-4 py-2 rounded-full hover:bg-[#1838d6]"><i class="fab fa-whatsapp"></i> Chat</a>
        </div>
    </header>

    <main>
        {{-- Hero --}}
        <section class="max-w-6xl mx-auto px-4 pt-14 pb-16 sm:pt-20 sm:pb-24 grid md:grid-cols-2 gap-10 items-center">
            <div>
                <p class="text-sm font-semibold text-[#1E4BFF] mb-4">{{ $typeTitle }}{{ $city ? ' · '.$city : '' }}</p>
                <h1 class="serif text-4xl sm:text-5xl lg:text-6xl leading-[1.05] mb-6">{{ $name }}</h1>
                <p class="text-black/65 text-base sm:text-lg leading-relaxed mb-8 max-w-lg">
                    {{ $typeTitle }} {{ $city ? 'di '.$city.' ' : '' }}yang siap melayani Anda. Tanya ketersediaan, harga, atau jadwal langsung lewat WhatsApp, dibalas cepat.
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ $waLink }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 bg-[#1E4BFF] text-white font-semibold px-6 py-3.5 rounded-full hover:bg-[#1838d6] transition"><i class="fab fa-whatsapp text-lg"></i> Hubungi via WhatsApp</a>
                    @if ($maps)
                        <a href="{{ $maps }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 bg-white border border-black/10 font-semibold px-6 py-3.5 rounded-full hover:border-black/30 transition"><i class="fas fa-location-dot text-[#1E4BFF]"></i> Petunjuk arah</a>
                    @endif
                </div>
            </div>
            <div class="relative">
                <div class="aspect-[4/3] rounded-3xl bg-gradient-to-br from-[#1E4BFF] to-[#0A1230] p-8 flex flex-col justify-between text-white shadow-2xl">
                    <span class="w-14 h-14 rounded-2xl bg-white/15 flex items-center justify-center text-2xl font-bold">{{ $initial }}</span>
                    <div>
                        <p class="serif text-3xl sm:text-4xl leading-tight mb-2">{{ $name }}</p>
                        <p class="text-white/70">{{ $typeTitle }}{{ $city ? ' · '.$city : '' }}</p>
                    </div>
                </div>
                @if ($rating)
                    <div class="absolute -bottom-6 -left-4 sm:-left-6 bg-white rounded-2xl shadow-xl px-5 py-4 flex items-center gap-3">
                        <span class="text-3xl font-bold">{{ number_format($rating, 1, ',', '') }}</span>
                        <span>
                            <span class="text-amber-400 text-sm">@for ($i = 1; $i <= 5; $i++)<i class="fas fa-star{{ $i > round($rating) ? ' text-black/15' : '' }}"></i>@endfor</span>
                            <span class="block text-xs text-black/55">{{ $reviews ? $reviews.' ulasan Google' : 'Rating Google' }}</span>
                        </span>
                    </div>
                @endif
            </div>
        </section>

        {{-- Tentang --}}
        <section id="tentang" class="bg-white border-y border-black/5">
            <div class="max-w-6xl mx-auto px-4 py-16 sm:py-20 grid md:grid-cols-3 gap-10">
                <div>
                    <p class="text-sm font-semibold text-[#1E4BFF] mb-3">Tentang kami</p>
                    <h2 class="serif text-3xl sm:text-4xl leading-tight">Melayani dengan sepenuh hati</h2>
                </div>
                <p class="md:col-span-2 text-black/65 text-base sm:text-lg leading-relaxed self-end">
                    {{ $name }} adalah {{ \Illuminate\Support\Str::lower($type) }}{{ $city ? ' di '.$city : '' }}.
                    @if ($rating && $reviews) Dipercaya pelanggan dengan rating {{ number_format($rating, 1, ',', '') }} dari {{ $reviews }} ulasan di Google. @endif
                    Kami ingin setiap pelanggan mendapat pelayanan yang ramah, jelas, dan tepat waktu.
                </p>
            </div>
        </section>

        {{-- Layanan --}}
        <section id="layanan" class="max-w-6xl mx-auto px-4 py-16 sm:py-20">
            <p class="text-sm font-semibold text-[#1E4BFF] mb-3">Kenapa memilih kami</p>
            <h2 class="serif text-3xl sm:text-4xl leading-tight mb-10 max-w-xl">Mudah dihubungi, jelas, dan terpercaya</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ([
                    ['fa-comments', 'Respon cepat', 'Tanya apa pun lewat WhatsApp, kami balas secepatnya.'],
                    ['fa-tags', 'Harga jelas', 'Info harga dan layanan disampaikan terbuka sebelum Anda memutuskan.'],
                    ['fa-star', 'Ulasan nyata', $rating ? 'Rating '.number_format($rating, 1, ',', '').' di Google dari pelanggan kami.' : 'Ulasan pelanggan kami bisa dilihat di Google Maps.'],
                    ['fa-location-dot', 'Mudah ditemukan', $city ? 'Berlokasi di '.$city.', petunjuk arah lewat Google Maps.' : 'Petunjuk arah tersedia lewat Google Maps.'],
                ] as [$icon, $title, $desc])
                    <div class="bg-white rounded-2xl p-6 border border-black/5">
                        <span class="w-11 h-11 rounded-xl bg-[#1E4BFF]/10 text-[#1E4BFF] flex items-center justify-center mb-4"><i class="fas {{ $icon }}"></i></span>
                        <h3 class="font-bold mb-1.5">{{ $title }}</h3>
                        <p class="text-sm text-black/60 leading-relaxed">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Lokasi --}}
        @if ($address || $maps)
            <section id="lokasi" class="max-w-6xl mx-auto px-4 pb-16 sm:pb-20">
                <div class="bg-white rounded-3xl border border-black/5 p-8 sm:p-10 flex flex-col md:flex-row md:items-center gap-6 justify-between">
                    <div>
                        <p class="text-sm font-semibold text-[#1E4BFF] mb-2">Lokasi</p>
                        <p class="text-lg font-semibold max-w-xl">{{ $address ?: ($city ?: $name) }}</p>
                    </div>
                    @if ($maps)
                        <a href="{{ $maps }}" target="_blank" rel="noopener" class="shrink-0 inline-flex items-center gap-2 bg-[#0A1230] text-white font-semibold px-6 py-3.5 rounded-full hover:bg-black"><i class="fas fa-map-location-dot"></i> Buka di Google Maps</a>
                    @endif
                </div>
            </section>
        @endif

        {{-- CTA --}}
        <section id="kontak" class="bg-[#0A1230] text-white">
            <div class="max-w-6xl mx-auto px-4 py-16 sm:py-20 text-center">
                <h2 class="serif text-3xl sm:text-5xl mb-4">Ada yang ingin ditanyakan?</h2>
                <p class="text-white/65 mb-8">Chat {{ $name }} langsung, kami siap membantu.</p>
                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 bg-[#1E4BFF] font-semibold px-8 py-4 rounded-full hover:bg-[#3a62ff]"><i class="fab fa-whatsapp text-lg"></i> Chat via WhatsApp</a>
            </div>
        </section>
    </main>

    <footer class="bg-[#070D24] text-white/50 text-xs">
        <div class="max-w-6xl mx-auto px-4 py-6 flex flex-col sm:flex-row gap-2 justify-between">
            <span>© {{ date('Y') }} {{ $name }}</span>
            <span>Contoh website oleh <a href="{{ url('/') }}" class="text-white/80 underline underline-offset-2">Scalify Intelligence</a></span>
        </div>
    </footer>

    <a href="{{ $waLink }}" target="_blank" rel="noopener" class="fixed bottom-5 right-5 w-14 h-14 rounded-full bg-[#25D366] text-white text-2xl flex items-center justify-center shadow-xl md:hidden" aria-label="Chat WhatsApp"><i class="fab fa-whatsapp"></i></a>
</body>
</html>
