@props([
    'title' => 'Quilon Management Association | QMA Kollam',
    'description' => null,
    'noindex' => false,
    'canonicalQuery' => [],
    'socialImage' => null,
    'socialImageAlt' => null,
    'socialType' => 'website',
])

@php
    $description = \Illuminate\Support\Str::limit(\Illuminate\Support\Str::squish($description ?: config('qma.description')), 180, '');
    $indexable = \App\Services\SiteSeo::indexable();
    if (! $noindex) {
        $canonical = \App\Services\SiteSeo::canonical($canonicalQuery);
    }
@endphp

<!doctype html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $description }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon" sizes="16x16 32x32 48x48">
    @if (! $indexable || $noindex)
        <meta name="robots" content="{{ $indexable && ! request()->routeIs('admin.*') ? 'noindex, follow' : 'noindex, nofollow' }}">
    @endif
    @unless ($noindex)
        <link rel="canonical" href="{{ $canonical }}">
        <meta property="og:type" content="{{ $socialType }}">
        <meta property="og:locale" content="en_IN">
        <meta property="og:site_name" content="Quilon Management Association">
        <meta property="og:url" content="{{ $canonical }}">
        <meta property="og:title" content="{{ $title }}">
        <meta property="og:description" content="{{ $description }}">
        <meta property="og:image" content="{{ $socialImage ?? \App\Services\SiteSeo::absolute('/media/convention.jpg') }}">
        <meta property="og:image:alt" content="{{ $socialImageAlt ?? 'From the Quilon Management Association programme archive' }}">
        <meta name="twitter:card" content="summary_large_image">
    @endunless
    @if (request()->routeIs('home'))
        @php
            $organisation = [
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                '@id' => $canonical.'#organization',
                'name' => 'Quilon Management Association',
                'alternateName' => 'QMA Kollam',
                'url' => $canonical,
                'logo' => \App\Services\SiteSeo::absolute('/media/qma-logo.png'),
                'email' => config('qma.email'),
                'sameAs' => [config('qma.facebook')],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($organisation, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) !!}</script>
    @endif
    <meta name="theme-color" content="#101f30">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body id="top">
    <a class="skip-link" href="#main">Skip to content</a>
    {{ $slot }}
</body>
</html>
