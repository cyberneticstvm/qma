<?php

namespace App\Enums;

enum ContentKind: string
{
    case Banner = 'banners';
    case News = 'news';
    case Album = 'albums';
    case Download = 'downloads';

    public function label(): string
    {
        return match ($this) {
            self::Banner => 'Homepage banners',
            self::News => 'News & events',
            self::Album => 'Photo albums',
            self::Download => 'Downloads',
        };
    }

    public function singular(): string
    {
        return match ($this) {
            self::Banner => 'banner',
            self::News => 'post',
            self::Album => 'album',
            self::Download => 'document',
        };
    }
}
