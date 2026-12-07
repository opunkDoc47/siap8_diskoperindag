<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;

class FotoHelper
{
    /**
     * Resolve a foto path to a valid URL.
     * Returns the storage URL if the file exists, otherwise falls back to placeholder.
     */
    public static function url(?string $path, string $type = 'umkm'): string
    {
        if ($path && Storage::disk('public')->exists($path)) {
            // asset() mengikuti host request, tidak bergantung APP_URL
            return asset('storage/' . ltrim($path, '/'));
        }

        // Fallback to placeholder
        return asset('storage/' . $type . '/placeholder.svg');
    }

    /**
     * For UMKM photos
     */
    public static function umkm(?string $path): string
    {
        return self::url($path, 'umkm');
    }

    /**
     * For Produk photos
     */
    public static function produk(?string $path): string
    {
        return self::url($path, 'produk');
    }
}
