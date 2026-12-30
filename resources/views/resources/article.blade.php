<x-layout :title="$item['seo_title'] ?? $item['title'].' | Quilon Management Association'" :description="$item['seo_description'] ?? $item['summary']"
    :social-image="$item['image_url'] ?? $item['material_url']"
    :social-image-alt="$item['image_url'] ? ($item['image_alt'] ?? $item['title']) : ($item['material_url'] ? $item['title'].' programme material' : null)"
    social-type="article">
    <x-site-header />

    <main id="main">
        <x-page-hero :title="$item['title']" :description="$item['summary']"
            :image-url="$item['image_url']" :alt="$item['image_alt'] ?? $item['title']" :height="492"
            :parent="['label' => 'News & Events', 'url' => route('news')]" />

        <section class="section shell resource-section article-grid @unless ($item['material_url'] || $item['extra_material_url']) article-grid-text @endunless" aria-label="Programme information">
            @if ($item['material_url'] || $item['extra_material_url'])
            <div class="article-material">
                <h2>Programme material</h2>
                @if ($item['material_url'])
                    <a class="article-poster" href="{{ $item['material_url'] }}" aria-label="Open original programme image">
                        <picture>
                            @if ($item['material_preview'])
                                <source media="(max-width: 639px)" srcset="{{ $item['material_preview'] }}">
                            @endif
                            <img src="{{ $item['material_url'] }}" alt="{{ $item['title'] }} programme material" loading="lazy" decoding="async">
                        </picture>
                    </a>
                @endif
                @if ($item['extra_material_url'])
                    <a class="text-link mt-4" href="{{ $item['extra_material_url'] }}">Open the programme schedule <span aria-hidden="true">↗</span></a>
                @endif
            </div>
            @endif
            <div>
                <div class="editorial-card article-info">
                    <h2>{{ ($item['post_type'] ?? 'event') === 'event' ? 'Event details' : 'News details' }}</h2>
                    <dl>
                        <div><dt>Date</dt><dd><x-resource-date :date="$item['date']" /></dd></div>
                        <div><dt>Category</dt><dd>{{ $item['category'] }}</dd></div>
                        @if (isset($item['venue']))
                            <div><dt>Venue</dt><dd>{{ $item['venue'] }}</dd></div>
                        @endif
                        @if (isset($item['time']))
                            <div><dt>Time</dt><dd>{{ \Illuminate\Support\Carbon::createFromFormat('H:i', $item['time'])->format('g:i a') }} IST</dd></div>
                        @endif
                        @if (isset($item['speaker']))
                            <div><dt>Speaker or guests</dt><dd>{{ $item['speaker'] }}</dd></div>
                        @endif
                        @if ($upcoming)
                            <div><dt>Status</dt><dd>Upcoming</dd></div>
                        @endif
                    </dl>
                    @if (!empty($item['body']))
                        <div class="cms-prose">{!! \Illuminate\Support\Str::markdown($item['body'], ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
                    @endif
                    <div class="article-actions">
                        @if ($document)
                            <a class="button button-dark" href="{{ route('downloads.preview', ['document' => $item['document']]) }}">Open report PDF <span aria-hidden="true">↗</span></a>
                        @endif
                        @if ($album)
                            <a class="text-link" href="{{ route('gallery.album', ['album' => $item['album']]) }}">View event photos <span aria-hidden="true">→</span></a>
                        @endif
                        <button type="button" class="text-link" data-copy-link hidden>Copy event link</button>
                        <p class="copy-feedback" data-copy-feedback role="status"></p>
                    </div>
                </div>
            </div>
        </section>

        @if ($related->isNotEmpty())
            <section class="section section-tint related-section" aria-labelledby="related-heading">
                <div class="shell">
                    <div class="section-heading"><h2 id="related-heading">Related events</h2><a class="text-link" href="{{ route('news') }}">All news &amp; events <span aria-hidden="true">→</span></a></div>
                    <div class="resource-card-grid">
                        @foreach ($related as $slug => $event)
                            <article class="resource-card">
                                <a class="resource-related-link" href="{{ route('news.article', ['article' => $slug]) }}">
                                    <div class="resource-card-copy">
                                        <div class="news-meta"><x-resource-date :date="$event['date']" /></div>
                                        <h3>{{ $event['title'] }}</h3>
                                        <span class="card-arrow" aria-hidden="true">↗</span>
                                    </div>
                                </a>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </main>

    <x-site-footer />
</x-layout>
