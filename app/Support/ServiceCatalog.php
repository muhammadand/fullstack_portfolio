<?php

namespace App\Support;

use InvalidArgumentException;

/**
 * Satu sumber harga jasa Scalify: pembuatan website + automation media sosial.
 * Dipakai oleh API Scalify Office (katalog, penawaran, order QRIS) dan default harga proposal klien.
 *
 * Aturan penawaran:
 *   - Maks. 1 paket per kategori (website, automation, konten autopilot) per order.
 *   - Bundling: website Gold ke atas + automation → diskon BUNDLE_DISCOUNT_PERCENT dari biaya setup automation.
 *   - Diskon tambahan untuk closing maks. MAX_EXTRA_DISCOUNT_PERCENT dari subtotal.
 *   - Bayar DP DP_PERCENT% (dibulatkan ke atas per Rp1.000) atau lunas.
 */
class ServiceCatalog
{
    public const DP_PERCENT = 50;
    public const BUNDLE_DISCOUNT_PERCENT = 20;
    public const MAX_EXTRA_DISCOUNT_PERCENT = 10;

    public const CATEGORY_WEBSITE = 'website';
    public const CATEGORY_AUTOMATION = 'automation';
    public const CATEGORY_KONTEN = 'konten';

    /** Label kategori untuk pesan & tampilan. */
    public const CATEGORY_LABELS = [
        self::CATEGORY_WEBSITE => 'website',
        self::CATEGORY_AUTOMATION => 'automation',
        self::CATEGORY_KONTEN => 'konten autopilot',
    ];

    /** Paket website yang berhak diskon bundling automation. */
    private const BUNDLE_WEBSITE_TIERS = ['gold', 'diamond', 'platinum'];

    /** @return array<string, array<string, mixed>> */
    public static function packages(): array
    {
        return [
            'website_silver' => [
                'category' => self::CATEGORY_WEBSITE, 'tier' => 'silver', 'name' => 'Website Silver',
                'setup_price' => 700000, 'recurring_price' => 500000, 'recurring_period' => 'tahun',
                'recurring_label' => 'Perpanjangan Rp500rb/tahun (domain + hosting)',
                'delivery' => '3–5 hari kerja',
                'best_for' => 'Usaha yang baru mau tampil di Google dan punya link resmi untuk dibagikan.',
                'features' => [
                    'Landing page 1 halaman, tampil rapi di HP',
                    'Domain + hosting 1 tahun',
                    'Tombol WhatsApp, Google Maps, dan media sosial',
                    'SEO dasar agar mudah ditemukan di Google',
                ],
            ],
            'website_gold' => [
                'category' => self::CATEGORY_WEBSITE, 'tier' => 'gold', 'name' => 'Website Gold',
                'setup_price' => 1600000, 'recurring_price' => 600000, 'recurring_period' => 'tahun',
                'recurring_label' => 'Perpanjangan Rp600rb/tahun (domain + hosting)',
                'delivery' => '5–7 hari kerja', 'popular' => true,
                'best_for' => 'Bisnis yang ingin pelanggan melihat katalog, harga, dan langsung booking.',
                'features' => [
                    'Hingga 5 halaman (Beranda, Tentang, Layanan, Galeri, Kontak)',
                    'Domain .com + hosting 1 tahun',
                    'Katalog produk/layanan lengkap dengan harga',
                    'Form booking/pesan langsung ke WhatsApp',
                    'Blog artikel SEO + Google Analytics',
                ],
            ],
            'website_diamond' => [
                'category' => self::CATEGORY_WEBSITE, 'tier' => 'diamond', 'name' => 'Website Diamond',
                'setup_price' => 2000000, 'recurring_price' => 1000000, 'recurring_period' => 'tahun',
                'recurring_label' => 'Perpanjangan Rp1jt/tahun',
                'delivery' => '7–10 hari kerja',
                'best_for' => 'Bisnis yang mau jualan online dan update isi website sendiri.',
                'features' => [
                    'Semua fitur Gold',
                    'Panel admin untuk update produk & konten sendiri',
                    'Toko online / katalog dengan keranjang ke WhatsApp',
                    'Pembayaran QRIS otomatis',
                    'Email bisnis + backup harian',
                ],
            ],
            'website_platinum' => [
                'category' => self::CATEGORY_WEBSITE, 'tier' => 'platinum', 'name' => 'Website Platinum',
                'setup_price' => 3000000, 'recurring_price' => 1500000, 'recurring_period' => 'tahun',
                'recurring_label' => 'Perpanjangan 50% dari harga per tahun',
                'delivery' => '14–30 hari kerja',
                'best_for' => 'Bisnis dengan alur khusus: booking, membership, kasir, atau multi-cabang.',
                'features' => [
                    'Web app sesuai alur bisnis (booking, membership, kasir)',
                    'Multi-user dengan hak akses',
                    'Integrasi API pihak ketiga',
                    'Prioritas support & maintenance',
                ],
            ],
            'automation_starter' => [
                'category' => self::CATEGORY_AUTOMATION, 'tier' => 'starter', 'name' => 'Automation Starter',
                'setup_price' => 1500000, 'recurring_price' => 300000, 'recurring_period' => 'bulan',
                'recurring_label' => 'Rp300rb/bulan (maintenance, mulai setelah aktif)',
                'delivery' => '3–5 hari kerja',
                'best_for' => 'Usaha yang kewalahan membalas chat yang sama berulang-ulang.',
                'features' => [
                    '1 platform: WhatsApp atau Instagram',
                    'Balas otomatis berdasarkan kata kunci',
                    'Pesan sambutan & jam operasional',
                    'Daftar harga/katalog terkirim otomatis',
                ],
            ],
            'automation_growth' => [
                'category' => self::CATEGORY_AUTOMATION, 'tier' => 'growth', 'name' => 'Automation Growth',
                'setup_price' => 3500000, 'recurring_price' => 750000, 'recurring_period' => 'bulan',
                'recurring_label' => 'Rp750rb/bulan (maintenance + AI, mulai setelah aktif)',
                'delivery' => '7–10 hari kerja', 'popular' => true,
                'best_for' => 'Bisnis yang ramai chat dari beberapa media sosial dan sering kehilangan calon pembeli.',
                'features' => [
                    '3 platform: WhatsApp, Instagram, Facebook',
                    'Chatbot AI yang menjawab FAQ bisnis 24 jam',
                    'Komentar dibalas otomatis lewat DM',
                    'Data calon pembeli masuk ke Google Sheet',
                ],
            ],
            'automation_business' => [
                'category' => self::CATEGORY_AUTOMATION, 'tier' => 'business', 'name' => 'Automation Business',
                'setup_price' => 7500000, 'recurring_price' => 1500000, 'recurring_period' => 'bulan',
                'recurring_label' => 'Rp1,5jt/bulan (maintenance + AI, mulai setelah aktif)',
                'delivery' => '14–21 hari kerja',
                'best_for' => 'Bisnis yang jualan di banyak platform dan ingin semua berjalan dari satu alur.',
                'features' => [
                    'WhatsApp, Instagram, Facebook, Threads, TikTok, Shopee',
                    'Jadwal posting otomatis ke banyak platform',
                    'Sinkron pesanan Shopee + notifikasi ke admin',
                    'Chatbot AI + dashboard ringkasan',
                ],
            ],
            'automation_custom' => [
                'category' => self::CATEGORY_AUTOMATION, 'tier' => 'custom', 'name' => 'Automation Custom',
                'setup_price' => 15000000, 'recurring_price' => null, 'recurring_period' => null,
                'recurring_label' => 'Biaya bulanan sesuai alur', 'price_prefix' => 'mulai',
                'delivery' => 'Sesuai ruang lingkup', 'orderable' => false,
                'best_for' => 'Integrasi ke sistem klien (CRM, kasir, ERP) atau alur yang sangat spesifik.',
                'features' => [
                    'Alur automation khusus',
                    'Integrasi ke sistem internal klien',
                    'Perlu konsultasi & penawaran terpisah',
                ],
            ],
            // Konten Autopilot: sistem Scalify Office dipasang untuk brand klien — konten dibuat AI tiap hari
            // lalu diposting otomatis ke semua platform, plus bot WhatsApp & laporan. Cocok untuk perusahaan.
            'konten_starter' => [
                'category' => self::CATEGORY_KONTEN, 'tier' => 'starter', 'name' => 'Konten Autopilot Starter',
                'setup_price' => 1500000, 'recurring_price' => 1500000, 'recurring_period' => 'bulan',
                'recurring_label' => 'Rp1,5jt/bulan (konten + posting + laporan, kontrak min. 3 bulan)',
                'delivery' => '5–7 hari kerja',
                'best_for' => 'Perusahaan yang akun media sosialnya jarang update dan belum punya admin konten.',
                'features' => [
                    '12–16 konten/bulan (carousel + caption) sesuai brand',
                    'Posting otomatis ke Instagram, Facebook, dan Threads',
                    'Riset topik & hashtag tiap konten',
                    'Laporan performa bulanan',
                ],
            ],
            'konten_growth' => [
                'category' => self::CATEGORY_KONTEN, 'tier' => 'growth', 'name' => 'Konten Autopilot Growth',
                'setup_price' => 3000000, 'recurring_price' => 3500000, 'recurring_period' => 'bulan',
                'recurring_label' => 'Rp3,5jt/bulan (konten + video + bot WA + laporan, kontrak min. 3 bulan)',
                'delivery' => '7–10 hari kerja', 'popular' => true,
                'best_for' => 'Perusahaan yang ingin tampil konsisten di semua platform dan chat calon pelanggan terjawab 24 jam.',
                'features' => [
                    'Semua fitur Starter',
                    '8–12 video pendek/bulan untuk Reels, YouTube Shorts, dan TikTok',
                    'Bot WhatsApp AI membalas chat & mencatat calon pembeli',
                    'Konten tumbuh (followers) + konten jualan (closing) bergantian',
                    'Satu dashboard untuk semua platform',
                ],
            ],
            'konten_custom' => [
                'category' => self::CATEGORY_KONTEN, 'tier' => 'custom', 'name' => 'Konten Autopilot Custom',
                'setup_price' => 7500000, 'recurring_price' => 6000000, 'recurring_period' => 'bulan',
                'recurring_label' => 'mulai Rp6jt/bulan, sesuai ruang lingkup', 'price_prefix' => 'mulai',
                'delivery' => 'Sesuai ruang lingkup', 'orderable' => false,
                'best_for' => 'Perusahaan dengan banyak brand/cabang atau butuh integrasi ke CRM, stok, dan order.',
                'features' => [
                    'Banyak brand/cabang dalam satu sistem',
                    'Integrasi ke sistem internal (CRM, stok, order)',
                    'WhatsApp Business API resmi',
                    'Perlu konsultasi & penawaran terpisah',
                ],
            ],
        ];
    }

    /** Catatan yang wajib disampaikan ke calon klien automation. */
    public static function automationNotes(): array
    {
        return [
            'Biaya percakapan WhatsApp Business API resmi dari Meta ditagih terpisah sesuai pemakaian.',
            'Integrasi TikTok dan Shopee tergantung persetujuan partner dari masing-masing platform.',
        ];
    }

    /** Catatan yang wajib disampaikan ke calon klien konten autopilot. */
    public static function kontenNotes(): array
    {
        return [
            'Kontrak minimal 3 bulan; biaya bulanan mulai ditagih setelah sistem aktif.',
            'Video TikTok disiapkan otomatis, posting akhirnya dari aplikasi TikTok.',
            'Biaya iklan berbayar dan biaya pesan WhatsApp Business API resmi (bila dipakai) ditanggung klien.',
        ];
    }

    public static function find(string $code): ?array
    {
        $pkg = static::packages()[$code] ?? null;

        return $pkg ? ['code' => $code] + $pkg + ['orderable' => true, 'popular' => false, 'price_prefix' => null] : null;
    }

    public static function setupPrice(string $code): int
    {
        return (int) (static::find($code)['setup_price'] ?? 0);
    }

    /** Katalog untuk API / tampilan, dikelompokkan per kategori. */
    public static function catalog(): array
    {
        $grouped = [self::CATEGORY_WEBSITE => [], self::CATEGORY_AUTOMATION => [], self::CATEGORY_KONTEN => []];
        foreach (array_keys(static::packages()) as $code) {
            $pkg = static::find($code);
            $grouped[$pkg['category']][] = $pkg;
        }

        return [
            'currency' => 'IDR',
            'website' => $grouped[self::CATEGORY_WEBSITE],
            'automation' => $grouped[self::CATEGORY_AUTOMATION],
            'automation_notes' => static::automationNotes(),
            'konten' => $grouped[self::CATEGORY_KONTEN],
            'konten_notes' => static::kontenNotes(),
            'rules' => [
                'dp_percent' => self::DP_PERCENT,
                'bundle_discount_percent' => self::BUNDLE_DISCOUNT_PERCENT,
                'bundle_rule' => 'Website Gold/Diamond/Platinum + paket automation → diskon '.self::BUNDLE_DISCOUNT_PERCENT.'% biaya setup automation.',
                'max_extra_discount_percent' => self::MAX_EXTRA_DISCOUNT_PERCENT,
            ],
        ];
    }

    /**
     * Hitung penawaran. Melempar InvalidArgumentException bila paket tidak valid.
     *
     * @param  array<int, string>  $codes
     */
    public static function quote(array $codes, string $paymentType = 'dp', int $extraDiscountPercent = 0, string $businessName = ''): array
    {
        $codes = array_values(array_unique(array_filter(array_map('strval', $codes))));
        if ($codes === []) {
            throw new InvalidArgumentException('Pilih minimal 1 paket.');
        }
        if (! in_array($paymentType, ['dp', 'full'], true)) {
            throw new InvalidArgumentException('payment_type harus dp atau full.');
        }
        if ($extraDiscountPercent < 0 || $extraDiscountPercent > self::MAX_EXTRA_DISCOUNT_PERCENT) {
            throw new InvalidArgumentException('Diskon tambahan maksimal '.self::MAX_EXTRA_DISCOUNT_PERCENT.'%.');
        }

        $items = [];
        $perCategory = [];
        foreach ($codes as $code) {
            $pkg = static::find($code);
            if (! $pkg) {
                throw new InvalidArgumentException("Paket {$code} tidak dikenal.");
            }
            if (! $pkg['orderable']) {
                throw new InvalidArgumentException("Paket {$pkg['name']} perlu konsultasi, tidak bisa dipesan langsung.");
            }
            if (isset($perCategory[$pkg['category']])) {
                throw new InvalidArgumentException('Maksimal 1 paket per kategori (website, automation, konten autopilot) per order.');
            }
            $perCategory[$pkg['category']] = $pkg;
            $items[] = [
                'code' => $code, 'name' => $pkg['name'], 'category' => $pkg['category'],
                'setup_price' => $pkg['setup_price'], 'discount' => 0,
                'recurring_price' => $pkg['recurring_price'], 'recurring_period' => $pkg['recurring_period'],
                'recurring_label' => $pkg['recurring_label'],
            ];
        }

        // Diskon bundling: website Gold+ bersama automation → potong setup automation.
        $bundle = 0;
        $web = $perCategory[self::CATEGORY_WEBSITE] ?? null;
        if ($web && isset($perCategory[self::CATEGORY_AUTOMATION]) && in_array($web['tier'], self::BUNDLE_WEBSITE_TIERS, true)) {
            foreach ($items as &$item) {
                if ($item['category'] === self::CATEGORY_AUTOMATION) {
                    $item['discount'] = $bundle = (int) round($item['setup_price'] * self::BUNDLE_DISCOUNT_PERCENT / 100);
                }
            }
            unset($item);
        }

        $subtotal = array_sum(array_column($items, 'setup_price'));
        $extra = (int) round(($subtotal - $bundle) * $extraDiscountPercent / 100);
        $total = $subtotal - $bundle - $extra;
        $due = $paymentType === 'full' ? $total : (int) (ceil($total * self::DP_PERCENT / 100 / 1000) * 1000);

        $quote = [
            'items' => $items,
            'subtotal' => $subtotal,
            'bundle_discount' => $bundle,
            'extra_discount_percent' => $extraDiscountPercent,
            'extra_discount' => $extra,
            'total' => $total,
            'payment_type' => $paymentType,
            'amount_due_now' => $due,
            'remaining_after_payment' => $total - $due,
            'notes' => array_merge(
                isset($perCategory[self::CATEGORY_AUTOMATION]) ? static::automationNotes() : [],
                isset($perCategory[self::CATEGORY_KONTEN]) ? static::kontenNotes() : [],
            ),
        ];
        $quote['wa_message'] = static::waMessage($quote, $businessName);

        return $quote;
    }

    public static function rupiah(int $amount): string
    {
        return 'Rp'.number_format($amount, 0, ',', '.');
    }

    /** Pesan penawaran siap kirim lewat WhatsApp. */
    private static function waMessage(array $q, string $businessName): string
    {
        $lines = ['*Penawaran Scalify Intelligence'.($businessName !== '' ? " untuk {$businessName}" : '').'*', ''];
        foreach ($q['items'] as $item) {
            $pkg = static::find($item['code']);
            $lines[] = "*{$item['name']}*: ".static::rupiah($item['setup_price']).($item['discount'] ? ' → '.static::rupiah($item['setup_price'] - $item['discount']).' (hemat bundling)' : '');
            foreach ($pkg['features'] as $f) {
                $lines[] = "✓ {$f}";
            }
            $lines[] = "Pengerjaan {$pkg['delivery']}. {$item['recurring_label']}.";
            $lines[] = '';
        }
        if ($q['extra_discount']) {
            $lines[] = "Diskon khusus {$q['extra_discount_percent']}%: -".static::rupiah($q['extra_discount']);
        }
        $lines[] = '*Total: '.static::rupiah($q['total']).'*';
        $lines[] = $q['payment_type'] === 'dp'
            ? 'Mulai dengan DP '.self::DP_PERCENT.'%: *'.static::rupiah($q['amount_due_now']).'*, sisanya '.static::rupiah($q['remaining_after_payment']).' saat website/automation siap dipakai.'
            : 'Pembayaran lunas: *'.static::rupiah($q['amount_due_now']).'*';
        foreach ($q['notes'] as $note) {
            $lines[] = "_Catatan: {$note}_";
        }
        $lines[] = '';
        $lines[] = 'Kalau sudah cocok, kabari saja ya, nanti kami kirim QRIS pembayarannya.';

        return implode("\n", $lines);
    }
}
