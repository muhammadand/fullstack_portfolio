@php
    // Proposal untuk demo template umum: paket website dari ServiceCatalog (satu sumber dengan agent WA Scalify Office).
    $name = $client->brand_name ?? 'Usaha Anda';
    $catalog = \App\Support\ServiceCatalog::catalog();
    $rp = fn ($n) => \App\Support\ServiceCatalog::rupiah((int) $n);
    $scalifyWa = '6285221694067';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penawaran Website untuk {{ $name }} — Scalify Intelligence</title>
    <meta name="robots" content="noindex">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>body{font-family:'Plus Jakarta Sans',system-ui,sans-serif;background:#F7F5F0;color:#1B1F2A}.serif{font-family:'Fraunces',Georgia,serif}</style>
</head>
<body class="antialiased">
    <main class="max-w-6xl mx-auto px-4 py-12 sm:py-16">
        <p class="text-sm font-semibold text-[#1E4BFF] mb-3">Penawaran Scalify Intelligence</p>
        <h1 class="serif text-3xl sm:text-5xl leading-tight mb-4">Website untuk {{ $name }}</h1>
        <p class="text-black/65 max-w-2xl mb-6">Contoh tampilannya sudah kami siapkan. Pilih paket yang paling pas, mulai dengan DP {{ $catalog['rules']['dp_percent'] }}% dan sisanya saat website siap dipakai.</p>
        <a href="{{ route('landing.dynamic', $client->slug) }}" class="inline-flex items-center gap-2 bg-white border border-black/10 font-semibold px-5 py-3 rounded-full hover:border-black/30 mb-12"><i class="fas fa-eye text-[#1E4BFF]"></i> Lihat contoh website</a>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ($catalog['website'] as $p)
                <div class="bg-white rounded-3xl p-6 flex flex-col border {{ $p['popular'] ? 'border-[#1E4BFF] shadow-lg' : 'border-black/5' }}">
                    @if ($p['popular'])<span class="self-start text-[11px] font-bold uppercase tracking-wide bg-[#1E4BFF] text-white px-3 py-1 rounded-full mb-3">Paling dipilih</span>@endif
                    <h2 class="font-bold text-lg mb-1">{{ $p['name'] }}</h2>
                    <p class="text-xs text-black/55 mb-4">{{ $p['best_for'] }}</p>
                    <p class="text-2xl font-bold">{{ $rp($p['setup_price']) }}</p>
                    <p class="text-[11px] text-black/50 mb-4">{{ $p['recurring_label'] }}</p>
                    <ul class="space-y-2 text-sm text-black/70 mb-5 flex-1">
                        @foreach ($p['features'] as $f)<li class="flex gap-2"><i class="fas fa-check text-[#1E4BFF] mt-1 text-xs"></i><span>{{ $f }}</span></li>@endforeach
                    </ul>
                    <a href="https://wa.me/{{ $scalifyWa }}?text={{ rawurlencode('Halo Scalify, saya dari '.$name.', tertarik paket '.$p['name'].'.') }}" target="_blank" rel="noopener" class="text-center bg-[#1E4BFF] text-white font-semibold py-3 rounded-full hover:bg-[#1838d6]">Pilih paket ini</a>
                </div>
            @endforeach
        </div>
        <p class="text-xs text-black/50 mt-6">{{ $catalog['rules']['bundle_rule'] }}</p>
    </main>
</body>
</html>
