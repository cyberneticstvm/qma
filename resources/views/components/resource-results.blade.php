@props(['results', 'noun', 'empty'])

<div class="resource-results-heading" id="results">
    <p>{{ number_format($results->total()) }} {{ \Illuminate\Support\Str::plural($noun, $results->total()) }}</p>
</div>

@if ($results->isEmpty())
    <div class="resource-empty"><p>{{ $empty }}</p></div>
@else
    {{ $slot }}

    @if ($results->hasPages())
        <nav class="resource-pagination" aria-label="Results pagination">
            @if ($results->previousPageUrl())
                <a href="{{ $results->previousPageUrl() }}#results" rel="prev">← Previous</a>
            @endif
            @foreach ($results->getUrlRange(1, $results->lastPage()) as $number => $url)
                <a href="{{ $url }}#results" aria-label="Page {{ $number }}" @if ($number === $results->currentPage()) aria-current="page" @endif>{{ $number }}</a>
            @endforeach
            @if ($results->nextPageUrl())
                <a href="{{ $results->nextPageUrl() }}#results" rel="next">Next →</a>
            @endif
        </nav>
    @endif
@endif
