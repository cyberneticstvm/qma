<x-layout :title="$album['title'].' | QMA Photo Gallery'" :description="$album['summary']"
    :social-image="$album['photos'][0]['original_url'] ?? null" :social-image-alt="$album['photos'][0]['alt'] ?? null">
    <x-site-header />

    <main id="main">
        <x-page-hero :title="$album['title']" :description="$album['summary']"
            :parent="['label' => 'Photo Gallery', 'url' => route('gallery')]" />

        <section class="section shell resource-section" aria-labelledby="album-photos">
            <div class="section-heading">
                <h2 id="album-photos">{{ count($album['photos']) }} photographs</h2>
                @if ($article)
                    <a class="text-link" href="{{ route('news.article', ['article' => $album['article']]) }}">See event details <span aria-hidden="true">→</span></a>
                @else
                    <a class="text-link" href="{{ route('gallery') }}">View all albums <span aria-hidden="true">→</span></a>
                @endif
            </div>

            <div class="album-photo-grid">
                @foreach ($album['photos'] as $photo)
                    <a class="album-photo" href="{{ $photo['original_url'] }}"
                       data-gallery-item data-caption="{{ $photo['caption'] ?? $photo['alt'] }}">
                        <img src="{{ $photo['thumbnail_url'] }}" alt="{{ $photo['alt'] }}" width="400" height="270" loading="lazy" decoding="async">
                        <span class="gallery-plus" aria-hidden="true">+</span>
                    </a>
                @endforeach
            </div>
            <x-gallery-lightbox />
        </section>
    </main>

    <x-site-footer />
</x-layout>
