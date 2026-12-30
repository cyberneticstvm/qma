<?php

namespace App\Services;

final class LegacyMedia
{
    public static function path(?string $source): ?string
    {
        if (! $source || ! preg_match('~\A\d{4}/\d{2}/[a-zA-Z0-9_.() -]+\.(?:jpe?g|png|webp|pdf)\z~i', $source)) {
            return null;
        }

        $path = public_path('wp-content/uploads/'.$source);

        return is_file($path) ? $path : null;
    }

    public static function url(?string $source): ?string
    {
        return self::path($source) ? asset('wp-content/uploads/'.$source) : null;
    }

    public static function thumbnail(?string $source): ?string
    {
        if (! $source) {
            return null;
        }

        $path = 'legacy/'.hash('sha256', $source).'.webp';

        return is_file(public_path('media/'.$path)) ? $path : null;
    }
}
