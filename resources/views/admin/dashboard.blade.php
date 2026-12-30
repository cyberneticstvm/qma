<x-admin-layout title="Website overview">
    <header class="admin-page-heading">
        <div>
            <p class="eyebrow">Published content</p>
            <h1>Website overview</h1>
            <p>Review the material currently available on the QMA website.</p>
        </div>
        <a class="button button-gold" href="{{ route('home') }}">View website <span aria-hidden="true">↗</span></a>
    </header>

    <section aria-labelledby="admin-inventory-heading">
        <h2 id="admin-inventory-heading" class="sr-only">Content totals</h2>
        <div class="admin-metrics">
            @foreach ($metrics as $metric)
                <article class="admin-metric">
                    <h3>{{ $metric['label'] }}</h3>
                    <p class="admin-metric-number">{{ $metric['value'] }}</p>
                    <p>{{ $metric['detail'] }}</p>
                    <a href="{{ route('admin.cms.index', $metric['module']) }}" aria-label="View {{ strtolower($metric['label']) }}"><span aria-hidden="true">↗</span></a>
                </article>
            @endforeach
        </div>
    </section>

    <div class="admin-dashboard-grid">
        <section class="admin-panel" aria-labelledby="admin-event-heading">
            <div class="admin-panel-heading">
                <h2 id="admin-event-heading">Recent events</h2>
                <a href="{{ route('news') }}">View archive <span aria-hidden="true">↗</span></a>
            </div>
            <ul class="admin-events">
                @forelse ($latest as $slug => $item)
                    <li>
                        <div>
                            <a href="{{ route('news.article', ['article' => $slug]) }}">{{ $item['title'] }}</a>
                            <p>{{ $item['category'] }}</p>
                        </div>
                        <x-resource-date :date="$item['date']" />
                    </li>
                @empty
                    <li>No events are available.</li>
                @endforelse
            </ul>
        </section>

        <section class="admin-panel" aria-labelledby="admin-year-heading">
            <div class="admin-panel-heading">
                <h2 id="admin-year-heading">Events by year</h2>
            </div>
            <ul class="admin-chart">
                @forelse ($years as $year => $count)
                    <li>
                        <span>{{ $year }}</span>
                        <meter aria-hidden="true" min="0" max="{{ $largestYear }}" value="{{ $count }}"></meter>
                        <strong>{{ $count }} <span class="sr-only">{{ Str::plural('event', $count) }}</span></strong>
                    </li>
                @empty
                    <li>No events are available.</li>
                @endforelse
            </ul>
        </section>
    </div>
</x-admin-layout>
