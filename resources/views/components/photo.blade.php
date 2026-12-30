@props(['file' => null, 'url' => null, 'mobile' => null, 'alt', 'height' => 449, 'sizes' => '(min-width: 1024px) 50vw, 100vw', 'priority' => false, 'deferred' => false])

@php
    $stem = $file ? pathinfo($file, PATHINFO_FILENAME) : null;
    $srcset = $stem ? asset("media/{$stem}-480.webp").' 480w, '
        .asset("media/{$stem}-800.webp").' 800w, '
        .asset("media/{$stem}-1000.webp").' 1000w' : null;
    $src = $url ?? asset('media/'.$file);
@endphp

@if ($mobile)
<picture>
    <source media="(max-width: 639px)" @if ($deferred) data-srcset="{{ $mobile }}" @else srcset="{{ $mobile }}" @endif>
@endif
<img
    @if ($deferred)
        data-src="{{ $src }}" @if ($srcset) data-srcset="{{ $srcset }}" @endif
    @else
        src="{{ $src }}" @if ($srcset) srcset="{{ $srcset }}" @endif
    @endif
    sizes="{{ $sizes }}"
    alt="{{ $alt }}"
    width="1000"
    height="{{ $height }}"
    @if ($priority) fetchpriority="high" @else loading="lazy" decoding="async" @endif
    {{ $attributes }}
>
@if ($mobile)
</picture>
@endif
