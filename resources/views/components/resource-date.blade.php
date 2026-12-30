@props(['date' => null, 'year' => null])

@if ($date)
    <time datetime="{{ $date }}">{{ \Illuminate\Support\Carbon::parse($date)->format('j M Y') }}</time>
@elseif ($year)
    <span>{{ $year }}</span>
@endif
