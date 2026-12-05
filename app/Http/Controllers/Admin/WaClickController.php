<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WaClick;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Laporan "Leads WhatsApp": halaman & tombol mana yang paling banyak menghasilkan chat. */
class WaClickController extends Controller
{
    public const PERIODS = [7 => '7 hari', 30 => '30 hari', 90 => '90 hari'];

    public function index(Request $request)
    {
        $days = array_key_exists((int) $request->query('days'), self::PERIODS) ? (int) $request->query('days') : 30;
        $since = now()->subDays($days)->startOfDay();
        $base = fn () => WaClick::where('created_at', '>=', $since);

        $total = $base()->count();
        $today = WaClick::where('created_at', '>=', now()->startOfDay())->count();

        $pages = $base()->select('page_path', DB::raw('MAX(page_title) as page_title'), DB::raw('COUNT(*) as clicks'))
            ->groupBy('page_path')->orderByDesc('clicks')->limit(25)->get();
        $byType = $base()->select('page_type', DB::raw('COUNT(*) as clicks'))->groupBy('page_type')->orderByDesc('clicks')->pluck('clicks', 'page_type');
        $byPlacement = $base()->select(DB::raw("COALESCE(placement, 'lainnya') as placement"), DB::raw('COUNT(*) as clicks'))
            ->groupBy(DB::raw("COALESCE(placement, 'lainnya')"))->orderByDesc('clicks')->limit(10)->pluck('clicks', 'placement');
        $bySource = $base()->select(DB::raw("COALESCE(utm_source, referrer_host, 'langsung') as source"), DB::raw('COUNT(*) as clicks'))
            ->groupBy(DB::raw("COALESCE(utm_source, referrer_host, 'langsung')"))->orderByDesc('clicks')->limit(10)->pluck('clicks', 'source');
        $recent = WaClick::latest('id')->limit(15)->get();

        return view('admin.wa-clicks.index', compact('days', 'total', 'today', 'pages', 'byType', 'byPlacement', 'bySource', 'recent'));
    }
}
