@props(['routeName', 'filters', 'options', 'label' => 'Search', 'placeholder' => 'Enter a keyword'])

<form class="resource-filters" method="get" action="{{ route($routeName) }}#results" aria-label="{{ $label }} and filters">
    <div class="resource-search">
        <label for="resource-query">{{ $label }}</label>
        <input type="search" id="resource-query" name="q" value="{{ $filters['q'] }}" maxlength="100" placeholder="{{ $placeholder }}">
    </div>
    @foreach ($options as $field => $choices)
        <div>
            <label for="resource-{{ $field }}">{{ ucfirst($field) }}</label>
            <select id="resource-{{ $field }}" name="{{ $field }}">
                <option value="">All {{ $field === 'status' ? 'events' : ($field === 'category' ? 'categories' : 'years') }}</option>
                @foreach ($choices as $choice)
                    <option value="{{ $choice }}" @selected(($filters[$field] ?? '') === $choice)>{{ $choice }}</option>
                @endforeach
            </select>
        </div>
    @endforeach
    <div class="resource-filter-actions">
        <button class="button button-dark" type="submit">Apply filters</button>
        @if ($filters['q'] !== '' || count($filters) > 1)
            <a class="resource-clear" href="{{ route($routeName) }}#results">Clear</a>
        @endif
    </div>
</form>
