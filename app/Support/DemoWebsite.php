<?php

namespace App\Support;

use App\Models\BusinessCategory;
use App\Models\ClientProposal;
use Illuminate\Support\Str;

/**
 * Demo website otomatis untuk prospek Scalify Office: pilih template kategori yang paling cocok dari jenis usaha,
 * kalau tidak ada yang cocok pakai template "umum" (company profile netral yang diisi data Google Maps).
 */
class DemoWebsite
{
    public const GENERIC = 'umum';

    /** Kata kunci jenis usaha → slug template (folder resources/views/client-proposals/{slug}). */
    public const KEYWORDS = [
        'cafe' => ['cafe', 'kafe', 'coffee', 'kopi', 'kedai', 'coffeeshop', 'tea', 'boba', 'bakery', 'roti', 'dessert'],
        'klinik' => ['klinik', 'dokter', 'gigi', 'dental', 'kecantikan', 'skincare', 'estetik', 'aesthetic', 'apotek', 'bidan', 'fisioterapi', 'praktek'],
        'lpk' => ['lpk', 'kursus', 'pelatihan', 'bimbel', 'bimbingan belajar', 'les ', 'training', 'akademi', 'institut bahasa'],
        'parfum' => ['parfum', 'perfume', 'fragrance', 'minyak wangi'],
        'rental-mobil' => ['rental mobil', 'sewa mobil', 'rent car', 'rental', 'car rental'],
        'sport' => ['gym', 'fitness', 'futsal', 'badminton', 'bulu tangkis', 'lapangan', 'olahraga', 'sport', 'padel', 'yoga', 'pilates', 'renang', 'mini soccer'],
        'travel' => ['travel', 'tour', 'umroh', 'umrah', 'haji', 'wisata', 'shuttle', 'agen perjalanan'],
        'wedding' => ['wedding', 'pernikahan', 'wedding organizer', 'dekorasi', 'rias pengantin', 'mua', 'make up artist', 'gedung pernikahan'],
        'skripsi-ecommerce' => ['toko online', 'online shop', 'olshop', 'e-commerce', 'ecommerce'],
    ];

    /** Slug template untuk jenis usaha; null = tidak ada template khusus. */
    public static function match(?string $businessType, ?string $businessName = null): ?string
    {
        $hay = ' '.Str::lower(trim(($businessType ?? '').' '.($businessName ?? ''))).' ';
        foreach (static::KEYWORDS as $slug => $words) {
            foreach ($words as $w) {
                if (str_contains($hay, Str::lower($w)) && view()->exists("client-proposals.{$slug}.landing")) {
                    return $slug;
                }
            }
        }

        return null;
    }

    /**
     * Buat (atau pakai ulang) demo untuk prospek. Satu demo per nomor WA + nama usaha.
     *
     * @param  array{business_name:string, phone:string, business_type?:string|null, city?:string|null, rating?:float|null, reviews?:int|null, address?:string|null, maps_url?:string|null}  $d
     * @return array{proposal: ClientProposal, matched: bool, category: string}
     */
    public static function createFor(array $d): array
    {
        $slug = static::match($d['business_type'] ?? null, $d['business_name']);
        $category = $slug ?? static::GENERIC;
        $cat = BusinessCategory::firstOrCreate(['slug' => $category], ['name' => $category === static::GENERIC ? 'Umum' : Str::headline($category)]);

        $existing = ClientProposal::where('wa_number', $d['phone'])->where('brand_name', $d['business_name'])->first();
        $attrs = [
            'business_category_id' => $cat->id,
            'business_type' => $d['business_type'] ?? null,
            'city' => $d['city'] ?? null,
            'meta' => array_filter([
                'rating' => $d['rating'] ?? null,
                'reviews' => $d['reviews'] ?? null,
                'address' => $d['address'] ?? null,
                'maps_url' => $d['maps_url'] ?? null,
                'source' => 'scalify_office',
            ], fn ($v) => $v !== null && $v !== ''),
        ];
        if ($existing) {
            $existing->update($attrs);

            return ['proposal' => $existing->fresh('category'), 'matched' => $slug !== null, 'category' => $category];
        }

        $base = Str::slug($d['business_name']) ?: 'usaha';
        $s = $base;
        for ($i = 2; ClientProposal::where('slug', $s)->exists(); $i++) {
            $s = $base.'-'.$i;
        }

        $proposal = ClientProposal::create($attrs + [
            'brand_name' => $d['business_name'],
            'slug' => $s,
            'wa_number' => $d['phone'],
            'status' => 'contacted',
        ]);

        return ['proposal' => $proposal->fresh('category'), 'matched' => $slug !== null, 'category' => $category];
    }
}
