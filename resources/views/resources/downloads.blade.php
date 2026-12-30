<x-layout :title="'Downloads | Quilon Management Association'.$pageTitleSuffix" description="Search QMA programme reports, committee documents, and records of industry visits and tours."
    :canonical-query="$canonicalQuery" :noindex="$filtered">
    <x-site-header />

    <main id="main">
        <x-page-hero title="Downloads" description="Find programme reports, committee documents and records of QMA tours and industry visits." />

        <section class="section shell resource-section" aria-label="Document library">
            <x-resource-filters route-name="downloads" :filters="$filters" :options="$options" label="Search reports" placeholder="e.g. convention or HR" />
            <x-resource-results :results="$results" noun="document" empty="No documents match these filters.">
                <ul class="document-list">
                    @foreach ($results as $slug => $document)
                        <li class="document-card">
                            <span class="file-icon">PDF</span>
                            <div>
                                <h2>{{ $document['title'] }}</h2>
                                <div class="news-meta">
                                    <span>{{ $document['category'] }}</span>
                                    <x-resource-date :date="$document['date'] ?? null" :year="$document['year']" />
                                    @if ($document['file_bytes']) <small>{{ \Illuminate\Support\Number::fileSize($document['file_bytes']) }}</small> @endif
                                </div>
                                @if ($document['summary'])
                                    <p class="text-sm text-muted">{{ $document['summary'] }}</p>
                                @endif
                            </div>
                            <div class="document-actions">
                                <a class="text-link" href="{{ route('downloads.preview', ['document' => $slug]) }}">Open PDF <span aria-hidden="true">↗</span><span class="sr-only"> for {{ $document['title'] }}</span></a>
                                @if ($document['file_url'])
                                    <a class="button button-dark" href="{{ route('downloads.file', ['document' => $slug]) }}">Download <span aria-hidden="true">↓</span><span class="sr-only"> {{ $document['title'] }}</span></a>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </x-resource-results>
        </section>
    </main>

    <x-site-footer />
</x-layout>
