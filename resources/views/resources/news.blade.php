<x-layout :title="'News & Events | Quilon Management Association'.$pageTitleSuffix" description="Browse QMA programmes, announcements, conventions and member gatherings. Search by keyword, year or category."
    :canonical-query="$canonicalQuery" :noindex="$filtered">
    <x-site-header />

    <main id="main">
        <x-page-hero title="News & events" description="Find upcoming programmes and revisit QMA’s talks, conventions, industry visits and member gatherings." />

        <section class="section shell resource-section" aria-label="News and events archive">
            <x-resource-filters route-name="news" :filters="$filters" :options="$options" label="Search news and events" placeholder="e.g. leadership or solar" />
            <x-resource-results :results="$results" noun="event" :empty="($filters['status'] ?? null) === 'Upcoming' ? 'No upcoming events match these filters.' : 'No events match these filters.'">
                <div class="resource-card-grid">
                    @foreach ($results as $slug => $item)
                        <article class="resource-card">
                            <a href="{{ route('news.article', ['article' => $slug]) }}">
                                @if ($item['image_url'])
                                    <div class="resource-card-image">
                                        <x-photo :url="$item['image_preview']" :height="492" alt="" sizes="(min-width: 1024px) 400px, (min-width: 640px) 46vw, 100vw" />
                                    </div>
                                @elseif ($item['material_preview'])
                                    <div class="resource-card-poster">
                                        <img src="{{ $item['material_preview'] }}" alt="" width="400" height="240" loading="lazy" decoding="async">
                                    </div>
                                @endif
                                <div class="resource-card-copy">
                                    <div class="news-meta">
                                        <span>{{ $item['category'] }}</span>
                                        <x-resource-date :date="$item['date']" />
                                        @if (($item['post_type'] ?? 'event') === 'event' && $item['date'] >= $today)
                                            <span class="upcoming-badge">Upcoming</span>
                                        @endif
                                    </div>
                                    <h2>{{ $item['title'] }}</h2>
                                    <p>{{ $item['summary'] }}</p>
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
