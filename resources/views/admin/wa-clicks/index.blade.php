@extends('layouts.admin.app')

@section('content')
<x-admin.page-header title="Leads WhatsApp" subtitle="Klik tombol WhatsApp ke nomor Scalify dari website: halaman dan tombol mana yang paling banyak menghasilkan calon klien." />

<div class="flex flex-wrap gap-2 mb-4">
    @foreach (\App\Http\Controllers\Admin\WaClickController::PERIODS as $d => $label)
    <a href="{{ route('admin.wa_clicks.index', ['days' => $d]) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold border {{ $days === $d ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-600 border-slate-200 hover:border-blue-300' }}">{{ $label }}</a>
    @endforeach
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 lg:gap-4 mb-5 lg:mb-6">
    <x-admin.stat label="Klik WA ({{ $days }} hari)" :value="$total" icon="fa-brands fa-whatsapp" tone="emerald" />
    <x-admin.stat label="Hari ini" :value="$today" icon="fa-solid fa-bolt" tone="amber" />
    <x-admin.stat label="Dari blog" :value="$byType['blog'] ?? 0" icon="fa-solid fa-newspaper" tone="blue" />
    <x-admin.stat label="Dari halaman jasa" :value="$byType['jasa'] ?? 0" icon="fa-solid fa-store" tone="purple" />
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 lg:gap-6 mb-5 lg:mb-6">
    <x-admin.card title="Halaman teratas" icon="fa-solid fa-ranking-star" :padding="false" class="lg:col-span-2">
        @forelse ($pages as $p)
        <div class="flex items-center justify-between gap-3 px-4 lg:px-5 py-2.5 border-b border-slate-100 last:border-0">
            <div class="min-w-0">
                <a href="{{ url($p->page_path) }}" target="_blank" class="block text-sm font-medium text-slate-900 hover:text-blue-600 truncate">{{ $p->page_title ?: $p->page_path }}</a>
                <span class="block text-xs text-slate-400 font-mono truncate">{{ $p->page_path }}</span>
            </div>
            <span class="shrink-0 text-sm font-bold text-slate-900">{{ number_format($p->clicks) }}</span>
        </div>
        @empty
        <p class="px-5 py-8 text-center text-sm text-slate-500">Belum ada klik WhatsApp di periode ini.</p>
        @endforelse
    </x-admin.card>

    <div class="space-y-4 lg:space-y-6">
        @foreach (['Tombol' => $byPlacement, 'Sumber pengunjung' => $bySource, 'Jenis halaman' => $byType] as $title => $rows)
        <x-admin.card :title="$title" :padding="false">
            @forelse ($rows as $label => $clicks)
            <div class="flex items-center justify-between gap-3 px-4 lg:px-5 py-2 border-b border-slate-100 last:border-0 text-sm">
                <span class="text-slate-600 truncate">{{ $label }}</span>
                <span class="font-semibold text-slate-900">{{ number_format($clicks) }}</span>
            </div>
            @empty
            <p class="px-5 py-4 text-sm text-slate-400">-</p>
            @endforelse
        </x-admin.card>
        @endforeach
    </div>
</div>

<x-admin.card title="Klik terbaru" icon="fa-solid fa-clock-rotate-left" :padding="false">
    @forelse ($recent as $c)
    <div class="flex items-center justify-between gap-3 px-4 lg:px-5 py-2.5 border-b border-slate-100 last:border-0 text-sm">
        <div class="min-w-0">
            <span class="block text-slate-900 truncate">{{ $c->page_title ?: $c->page_path }}</span>
            <span class="block text-xs text-slate-400 truncate">{{ $c->placement ?: 'tombol lain' }} · {{ $c->utm_source ?: ($c->referrer_host ?: 'langsung') }}</span>
        </div>
        <span class="shrink-0 text-xs text-slate-500 whitespace-nowrap">{{ $c->created_at->diffForHumans() }}</span>
    </div>
    @empty
    <p class="px-5 py-8 text-center text-sm text-slate-500">Belum ada data.</p>
    @endforelse
</x-admin.card>
@endsection
