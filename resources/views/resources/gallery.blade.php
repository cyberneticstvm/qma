<x-layout :title="'Photo Gallery | Quilon Management Association'.$pageTitleSuffix" description="Browse selected photographs from QMA programmes, committee installations and other events in Kollam."
    :canonical-query="$canonicalQuery" :noindex="$filtered">
    <x-site-header />

    <main id="main">
        <x-page-hero title="Photo gallery" description="Browse photographs from QMA programmes, conventions and committee installations." />

        <section class="section shell resource-section" aria-label="Photo albums">
            <x-resource-filters route-name="gallery" :filters="$filters" :options="$options" label="Search albums" placeholder="e.g. installation" />
            <x-resource-results :results="$results" noun="album" empty="No albums match these filters.">
                <div class="resource-card-grid">
                    @foreach ($results as $slug => $album)
                        <article class="resource-card">
                            <a href="{{ route('gallery.album', ['album' => $slug]) }}">
                                @if ($album['cover_url'])
                                    <div class="resource-card-image">
                                        <img src="{{ $album['cover_url'] }}" alt="" width="400" height="240" loading="lazy" decoding="async">
                                    </div>
                                @endif
                                <div class="resource-card-copy">
                                    <div class="news-meta">
                                        <span>{{ $album['category'] }}</span>
                                        <x-resource-date :year="$album['year']" />
                                        <small>{{ $album['photo_count'] }} photos</small>
                                    </div>
                                    <h2>{{ $album['title'] }}</h2>
                                    <p>{{ $album['summary'] }}</p>
                                    <span class="card-arrow" aria-hidden="true">↗</span>
                                </div>
                            </a>
                        </article>
                    @endforeach
                </div>
            </x-resource-results>
        </section>
    </main>

    <x-site-footer />
</x-layout>
