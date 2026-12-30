<x-admin-layout title="Content preview" :active="$module">
    <header class="admin-page-heading">
        <div><p class="eyebrow">Preview · {{ $record->visibility() }}</p><h1>{{ $record->title }}</h1></div>
        <a class="button button-gold" href="{{ route('admin.cms.edit', [$module->value, $record->id]) }}">Back to editing</a>
    </header>
    <section class="admin-panel cms-preview">
        @if ($data['summary']) <p>{{ $data['summary'] }}</p> @endif
        @if (isset($data['heading'])) <h2>{{ $data['heading'] }}</h2> @endif
        @foreach (array_filter([$data['image_url'] ?? null, $data['material_url'] ?? null, $data['cover_url'] ?? null]) as $url)
            <img src="{{ $url }}" alt="{{ $data['alt'] ?? $data['title'] }}">
        @endforeach
        @if (!empty($data['body']))
            <div class="cms-prose">{!! \Illuminate\Support\Str::markdown($data['body'], ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
        @endif
        @if (!empty($data['photos']))
            <div class="album-photo-grid">
                @foreach ($data['photos'] as $photo)
                    <img src="{{ $photo['thumbnail_url'] }}" alt="{{ $photo['alt'] }}" loading="lazy">
                @endforeach
            </div>
        @endif
        @if (!empty($data['file_url']) || !empty($data['source_url']))
            <a class="text-link" href="{{ $data['file_url'] ?? $data['source_url'] }}">Open PDF <span aria-hidden="true">↗</span></a>
        @endif
        @if (empty($data['summary']) && empty($data['image_url']) && empty($data['material_url']) && empty($data['photos']) && empty($data['file_url']) && empty($data['source_url']) && empty($data['body']))
            <p>This item has no preview content yet.</p>
        @endif
    </section>
</x-admin-layout>
