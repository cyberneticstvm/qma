@props([
    'title',
    'description',
    'image' => null,
    'imageUrl' => null,
    'alt' => '',
    'height' => 449,
    'parent' => null,
])

<section class="page-hero" aria-labelledby="page-title">
    <div class="shell page-hero-grid @if ($image || $imageUrl) page-hero-with-photo @endif">
        <div>
            <nav aria-label="Breadcrumb" class="page-breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">/</span>
                @if ($parent)
                    <a href="{{ $parent['url'] }}">{{ $parent['label'] }}</a>
                    <span aria-hidden="true">/</span>
                @endif
                <span aria-current="page">{{ $title }}</span>
            </nav>
            <h1 id="page-title">{{ $title }}</h1>
            <p>{{ $description }}</p>
        </div>
        @if ($image || $imageUrl)
            <figure>
                <x-photo :file="$image" :url="$imageUrl" :alt="$alt" :height="$height" sizes="(min-width: 1024px) 540px, 100vw" priority />
            </figure>
        @endif
    </div>
</section>
