<?php

namespace App\Support;

class Formatters
{
    public static function rupiah(mixed $price): string
    {
        if ($price === null || $price === '') {
            return 'Biaya belum diumumkan';
        }

        $numeric = (float) $price;

        if ($numeric === 0.0) {
            return 'Tanpa biaya';
        }

        return 'Rp '.number_format($numeric, 0, ',', '.');
    }

    public static function safeUrl(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        if (! preg_match('~^https?://~i', $url)) {
            return null;
        }

        return filter_var($url, FILTER_VALIDATE_URL) !== false ? $url : null;
    }

    public static function safeAssetOrUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (preg_match('~^https?://~i', $path)) {
            return self::safeUrl($path);
        }

        return asset(ltrim($path, '/'));
    }
}
