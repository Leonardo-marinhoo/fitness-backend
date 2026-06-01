<?php

namespace App\Support\Storage;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PublicStoragePath
{
    /**
     * Normaliza qualquer valor legado (URL absoluta ou path) para o path relativo do disco public.
     */
    public static function normalizeForDatabase(?string $value): ?string
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        $value = trim($value);

        if (self::isExternalUrl($value)) {
            if (str_contains($value, '/storage/')) {
                $path = parse_url($value, PHP_URL_PATH);
                $value = is_string($path) ? $path : $value;
            } else {
                return $value;
            }
        }

        $value = ltrim($value, '/');

        if (Str::startsWith($value, 'storage/')) {
            return substr($value, strlen('storage/'));
        }

        return $value;
    }

    /**
     * URL para o cliente: paths do disco public como /storage/...; URLs externas intactas.
     */
    public static function urlForApi(?string $storedPath): ?string
    {
        if ($storedPath === null || trim($storedPath) === '') {
            return null;
        }

        $storedPath = trim($storedPath);

        if (self::isExternalUrl($storedPath) && ! str_contains($storedPath, '/storage/')) {
            return $storedPath;
        }

        $normalized = self::normalizeForDatabase($storedPath);

        if ($normalized === null) {
            return null;
        }

        if (self::isExternalUrl($normalized)) {
            return $normalized;
        }

        return '/storage/'.ltrim($normalized, '/');
    }

    public static function isExternalUrl(string $value): bool
    {
        return Str::startsWith($value, ['http://', 'https://']);
    }

    public static function deleteIfStored(?string $storedPath): void
    {
        $normalized = self::normalizeForDatabase($storedPath);

        if ($normalized === null) {
            return;
        }

        Storage::disk('public')->delete($normalized);
    }
}
