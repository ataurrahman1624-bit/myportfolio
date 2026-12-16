<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Resolves stored asset/upload paths to public URLs.
 *
 * - Seeded assets live under public/image/... (e.g. "image/logo.png").
 * - Admin-uploaded files live on the "public" storage disk (e.g. "uploads/projects/app.png").
 */
class MediaUrl
{
    public static function resolve(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        $publicPath = Str::startsWith($path, 'image/')
            ? $path
            : 'storage/' . ltrim($path, '/');

        return str_replace(' ', '%20', asset($publicPath));
    }
}
