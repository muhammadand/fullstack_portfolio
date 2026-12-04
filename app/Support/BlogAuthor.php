<?php

namespace App\Support;

use App\Models\Blog;

/**
 * Siapa yang ditampilkan sebagai penulis artikel (tampilan + JSON-LD).
 * Akun bernama generik → profil penulis utama dari config/blog.php (lengkap dengan bio, foto, LinkedIn).
 */
class BlogAuthor
{
    /** @return array{name: string, job_title: ?string, bio: ?string, image: ?string, url: ?string, id: ?string, same_as: array, knows_about: array, is_default: bool} */
    public static function for(Blog $blog): array
    {
        $name = trim((string) ($blog->author->name ?? ''));

        if ($name !== '' && ! static::isGeneric($name)) {
            return ['name' => $name, 'job_title' => null, 'bio' => null, 'image' => null, 'url' => null, 'id' => null, 'same_as' => [], 'knows_about' => [], 'is_default' => false];
        }

        $p = config('blog.default_author');

        return [
            'name' => $p['name'],
            'job_title' => $p['job_title'] ?? null,
            'bio' => $p['bio'] ?? null,
            'image' => ! empty($p['image']) ? asset($p['image']) : null,
            'url' => ! empty($p['url']) ? url($p['url']) : null,
            'id' => ! empty($p['id']) ? url($p['id']) : null,
            'same_as' => $p['same_as'] ?? [],
            'knows_about' => $p['knows_about'] ?? [],
            'is_default' => true,
        ];
    }

    public static function isGeneric(string $name): bool
    {
        $words = preg_split('/[^a-z0-9]+/', strtolower($name), -1, PREG_SPLIT_NO_EMPTY);

        return $words === [] || array_diff($words, config('blog.generic_author_words', [])) === [];
    }

    /** schema.org Person untuk JSON-LD. */
    public static function jsonLd(Blog $blog): array
    {
        $a = static::for($blog);

        return array_filter([
            '@type' => 'Person',
            '@id' => $a['id'],
            'name' => $a['name'],
            'jobTitle' => $a['job_title'],
            'description' => $a['bio'],
            'image' => $a['image'],
            'url' => $a['url'],
            'sameAs' => $a['same_as'] ?: null,
            'knowsAbout' => $a['knows_about'] ?: null,
            'worksFor' => $a['is_default'] ? ['@type' => 'Organization', 'name' => 'Scalify Intelligence', 'url' => url('/')] : null,
        ], fn ($v) => $v !== null);
    }
}
