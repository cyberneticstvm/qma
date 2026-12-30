@php
    $categories = $news->pluck('category')->unique();
    $first = $banners->first() ?? [];
    $defaultDescription = 'A professional community for leaders, managers and organisations across Kollam, Alappuzha and Pathanamthitta.';
    $gallery = $albums->map(fn ($album) => $album['photos'][0] ?? null)->filter();
@endphp

<x-layout>
    <x-site-header />

    <main id="main">
        <section class="hero" aria-labelledby="hero-title">
            <div class="hero-stage" data-carousel>
                <div class="hero-frame" aria-label="QMA programme photographs">
                    @foreach ($banners as $banner)
                        <figure data-slide data-caption="{{ $banner['caption'] }}" data-heading="{{ $banner['heading'] ?? '' }}"
                            data-description="{{ $banner['summary'] ?? '' }}" data-button-label="{{ $banner['button_label'] ?? '' }}"
                            data-button-url="{{ $banner['button_url'] ?? '' }}" @unless ($loop->first) hidden @endunless>
                            <x-photo :file="str_starts_with($banner['image'], 'cms:') ? null : $banner['image']" :url="$banner['image_url']"
                                :mobile="$banner['mobile_preview']" :alt="$banner['alt']" :priority="$loop->first" :deferred="! $loop->first"
                                sizes="(min-width: 1024px) 75vw, 100vw" />
                        </figure>
                    @endforeach
                </div>
                <div class="shell hero-inner">
                    <div class="hero-copy">
                        <p class="eyebrow hero-affiliation">Affiliated to All India Management Association</p>
                        <h1 id="hero-title">
                            <span data-hero-heading-default @if (!empty($first['heading'])) hidden @endif>Inspiring<br> leadership.<br><em>Advancing<br> management.</em></span>
                            <span data-hero-heading @if (empty($first['heading'])) hidden @endif>{{ $first['heading'] ?? '' }}</span>
                        </h1>
                        <p class="hero-description" data-hero-description data-default="{{ $defaultDescription }}">{{ $first['summary'] ?? $defaultDescription }}</p>
                        <div class="hero-actions">
                            <a class="button button-gold" data-hero-button data-default="{{ route('membership') }}" href="{{ $first['button_url'] ?? route('membership') }}"><span data-hero-button-label>{{ $first['button_label'] ?? 'Explore membership' }}</span> <span aria-hidden="true">→</span></a>
                            <a class="button button-ghost" href="#news">News &amp; events <span aria-hidden="true">↓</span></a>
                        </div>
                    </div>
                    @if ($banners->isNotEmpty())
                    <div class="hero-caption">
                        <div data-slide-status aria-live="polite">
                            <span class="photo-type">From the QMA archive</span>
                            <span class="photo-title" data-photo-title>{{ $first['caption'] }}</span>
                        </div>
                        <div class="hero-controls" data-carousel-controls hidden>
                            <button class="arrow-button" type="button" data-prev aria-label="Previous photograph">←</button>
                            <button class="arrow-button" type="button" data-next aria-label="Next photograph">→</button>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </section>

        <aside class="facts shell" aria-label="QMA at a glance">
            <dl class="grid grid-cols-2 lg:grid-cols-4">
                <div><dt>Established</dt><dd>1986</dd></div>
                <div><dt>Based in</dt><dd>Kollam, Kerala</dd></div>
                <div><dt>Regional reach</dt><dd>3 districts</dd></div>
                <div><dt>Affiliation</dt><dd>AIMA</dd></div>
            </dl>
        </aside>

        <section class="section shell" id="news" aria-labelledby="news-title" data-reveal>
            <div class="section-heading">
                <div><p class="eyebrow">Programmes &amp; updates</p><h2 id="news-title">News &amp; events</h2></div>
                <a class="text-link" href="{{ route('news') }}">View the archive <span aria-hidden="true">→</span></a>
            </div>
            <div data-news>
                <div class="filters" role="group" aria-label="Filter news by category" data-news-filters hidden>
                    <button type="button" data-news-filter="" aria-pressed="true">All updates</button>
                    @foreach ($categories as $category)
                        <button type="button" data-news-filter="{{ $category }}" aria-pressed="false">{{ $category }}</button>
                    @endforeach
                </div>
                <p class="sr-only" data-news-status role="status"></p>
                <div class="news-grid">
                    @forelse ($news as $slug => $item)
                        <article class="news-card @if ($loop->first && $item['image_url']) news-card-featured @endif" data-news-card="{{ $item['category'] }}">
                            <a href="{{ route('news.article', ['article' => $slug]) }}">
                                @if ($item['image_url'])
                                    <div class="news-photo">
                                        <x-photo :url="$item['image_preview']" :alt="$item['image_alt'] ?? $item['title']" :height="492"
                                            sizes="(min-width: 1024px) 650px, (min-width: 640px) 55vw, 100vw" />
                                    </div>
                                @endif
                                <div class="news-copy">
                                    <div class="news-meta">
                                        <span>{{ $item['category'] }}</span>
                                        <time datetime="{{ $item['date'] }}">{{ \Illuminate\Support\Carbon::parse($item['date'])->format('j M Y') }}</time>
                                    </div>
                                    <h3>{{ $item['title'] }}</h3>
                                    <p>{{ $item['summary'] }}</p>
                                    <span class="card-arrow" aria-hidden="true">↗</span>
                                </div>
                            </a>
                        </article>
                    @empty
                        <p class="resource-empty">There are no published updates yet.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="section about" id="about" aria-labelledby="about-title">
            <div class="shell" data-reveal>
                <div class="intro grid items-center gap-10 lg:grid-cols-2 lg:gap-18">
                    <figure class="intro-image">
                        <x-photo file="lamp-lighting.jpg" alt="Guests at a QMA programme take part in a ceremonial lamp lighting" />
                        <figcaption>QMA programme opening ceremony</figcaption>
                    </figure>
                    <div>
                        <p class="eyebrow">About the association</p>
                        <h2 id="about-title">A forum for better management</h2>
                        <p>QMA brings together individual and corporate members to share experience and improve management practice. Through talks, workshops, conventions and industry visits, members examine the issues facing their organisations and learn from one another.</p>
                    <a class="text-link" href="{{ route('about') }}">Read about QMA <span aria-hidden="true">→</span></a>
                    </div>
                </div>
                <div class="activity-grid grid gap-4 md:grid-cols-3">
                    @foreach (config('qma.activities') as $activity)
                        <article>
                            <h3>{{ $activity['title'] }}</h3>
                            <p>{{ $activity['body'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="section shell leadership" id="leadership" aria-labelledby="leadership-title" data-reveal>
            <div class="leadership-card">
                <figure>
                    <x-photo file="committee.jpg" alt="The QMA group photographed at the 2026–27 installation programme" :height="492" />
                </figure>
                <div>
                    <p class="eyebrow">QMA leadership</p>
                    <h2 id="leadership-title">Office bearers &amp; executive committee</h2>
                    <p>Meet the team that leads the association and coordinates programmes for members.</p>
                    <a class="text-link" href="{{ route('leadership') }}">See the team directory <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </section>

        <section class="section membership" id="membership" aria-labelledby="membership-title">
            <div class="shell membership-grid" data-reveal>
                <div>
                    <p class="eyebrow">Membership</p>
                    <h2 id="membership-title">Join QMA</h2>
                    <p>Explore the membership categories for professionals and organisations, or contact the Secretary for help with eligibility.</p>
                    <div class="hero-actions mt-6">
                        <a class="button button-gold" href="{{ route('membership') }}">Membership options <span aria-hidden="true">→</span></a>
                        <a class="button button-ghost" href="{{ route('contact', ['topic' => 'membership']) }}#enquiry">Membership enquiry</a>
                    </div>
                </div>
                <div class="membership-options">
                    @foreach (config('qma.memberships') as $membership)
                        <details name="membership-options" @if ($loop->first) open @endif>
                            <summary>{{ $membership['title'] }} <span aria-hidden="true"></span></summary>
                            <p>{{ $membership['body'] }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="section shell" id="gallery" aria-labelledby="gallery-title" data-reveal>
            <div class="section-heading">
                <div><p class="eyebrow">QMA in photographs</p><h2 id="gallery-title">Photo gallery</h2></div>
                <a class="text-link" href="{{ route('gallery') }}">Browse all photos <span aria-hidden="true">→</span></a>
            </div>
            <div class="gallery-grid">
                @forelse ($gallery as $slug => $photo)
                    <a href="{{ $photo['original_url'] }}" data-gallery-item data-caption="{{ $albums[$slug]['title'] }}"
                        data-photo-alt="{{ $photo['alt'] }}" data-thumbnail="{{ $photo['thumbnail_url'] }}">
                        <x-photo :url="$albums[$slug]['cover_url'] ?? $photo['thumbnail_url']" alt="" :height="449"
                            sizes="(min-width: 1024px) 560px, (min-width: 640px) 48vw, 100vw" />
                        <span>{{ $albums[$slug]['title'] }} <span class="gallery-plus" aria-hidden="true">+</span></span>
                    </a>
                @empty
                    <p class="resource-empty">There are no published albums yet.</p>
                @endforelse
            </div>
            <x-gallery-lightbox />
        </section>

        <section class="section section-tint" id="downloads" aria-labelledby="downloads-title">
            <div class="shell" data-reveal>
                <div class="section-heading">
                    <div><p class="eyebrow">Reports &amp; resources</p><h2 id="downloads-title">Downloads</h2></div>
                    <a class="text-link" href="{{ route('downloads') }}">View all downloads <span aria-hidden="true">→</span></a>
                </div>
                <ul class="download-grid grid gap-4 lg:grid-cols-2">
                    @forelse ($documents as $slug => $download)
                        <li>
                            <a href="{{ route('downloads.preview', ['document' => $slug]) }}">
                                <span class="file-icon">PDF</span>
                                <span><strong>{{ $download['title'] }}</strong><x-resource-date :date="$download['date']" :year="$download['year'] ?? null" /></span>
                                <span class="download-arrow" aria-hidden="true">↓</span>
                            </a>
                        </li>
                    @empty
                        <li class="resource-empty">There are no published downloads yet.</li>
                    @endforelse
                </ul>
            </div>
        </section>
    </main>

    <x-site-footer />
</x-layout>
