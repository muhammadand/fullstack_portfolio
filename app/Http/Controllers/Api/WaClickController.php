<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WaClick;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

/** POST /api/track/wa-click — dicatat dari resources/js/wa-tracking.js (navigator.sendBeacon). */
class WaClickController extends Controller
{
    public function store(Request $request): Response
    {
        // sendBeacon mengirim JSON sebagai text/plain; baca body mentah bila perlu.
        $data = $request->json()->all() ?: (json_decode($request->getContent(), true) ?: $request->all());

        $path = parse_url((string) ($data['path'] ?? ''), PHP_URL_PATH) ?: '';
        $number = preg_replace('/\D/', '', (string) ($data['number'] ?? ''));

        if ($path === '' || ! in_array($number, config('services.whatsapp.numbers', []), true) || $this->isBot($request)) {
            return response()->noContent();
        }

        $referrer = parse_url((string) ($data['referrer'] ?? ''), PHP_URL_HOST);

        WaClick::create([
            'page_path' => Str::limit($path, 250, ''),
            'page_title' => isset($data['title']) ? Str::limit(strip_tags((string) $data['title']), 195, '') : null,
            'page_type' => WaClick::pageType($path),
            'placement' => isset($data['placement']) ? Str::limit(Str::slug((string) $data['placement']), 50, '') : null,
            'wa_number' => $number,
            'referrer_host' => $referrer && $referrer !== $request->getHost() ? Str::limit($referrer, 100, '') : null,
            'utm_source' => $this->clip($data['utm_source'] ?? null, 100),
            'utm_medium' => $this->clip($data['utm_medium'] ?? null, 100),
            'utm_campaign' => $this->clip($data['utm_campaign'] ?? null, 150),
        ]);

        return response()->noContent();
    }

    private function clip(mixed $v, int $max): ?string
    {
        $v = trim(strip_tags((string) $v));

        return $v === '' ? null : Str::limit($v, $max, '');
    }

    private function isBot(Request $request): bool
    {
        return (bool) preg_match('/bot|crawl|spider|slurp|preview|headless/i', (string) $request->userAgent());
    }
}
