<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaClick extends Model
{
    public const UPDATED_AT = null;

    protected $guarded = ['id'];

    protected $casts = ['created_at' => 'datetime'];

    /** Jenis halaman dari path, untuk ringkasan laporan. */
    public static function pageType(string $path): string
    {
        $path = '/'.ltrim($path, '/');

        return match (true) {
            $path === '/' => 'beranda',
            str_starts_with($path, '/s/blog') => 'blog',
            str_starts_with($path, '/jasa-pembuatan-website') => 'jasa',
            str_starts_with($path, '/service') => 'layanan',
            str_starts_with($path, '/s/portfolio') => 'portofolio',
            str_starts_with($path, '/google-review-card') => 'review-card',
            default => 'lainnya',
        };
    }
}
