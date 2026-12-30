@php($canReorder = !$trashed && $search === '' && !$records->hasPages() && $records->count() > 1 && $module === \App\Enums\ContentKind::Banner)

<x-admin-layout :title="$module->label()" :active="$module">
    <header class="admin-page-heading">
        <div><p class="eyebrow">Content management</p><h1>{{ $module->label() }}</h1></div>
        <a class="button button-gold" href="{{ route('admin.cms.create', $module->value) }}">Add {{ $module->singular() }} <span aria-hidden="true">+</span></a>
    </header>

    <div class="admin-panel cms-list">
        @error('banner_order') <p class="admin-notice admin-notice-error" role="alert">{{ $message }}</p> @enderror
        <div class="cms-list-toolbar">
            <form method="get" action="{{ route('admin.cms.index', $module->value) }}" class="cms-search">
                @if ($trashed) <input type="hidden" name="view" value="trash"> @endif
                <label for="cms-search" class="sr-only">Search by title</label>
                <input type="search" name="q" id="cms-search" placeholder="Enter part of a title" value="{{ $search }}" maxlength="100">
                <button class="text-link" type="submit">Search</button>
            </form>
            <a class="text-link" href="{{ route('admin.cms.index', $trashed ? [$module->value] : [$module->value, 'view' => 'trash']) }}">
                {{ $trashed ? 'Back to all content' : 'View trash' }}
            </a>
        </div>
        @if ($records->isEmpty())
            <p class="cms-empty">{{ $trashed ? 'The trash is empty.' : 'No items match this view.' }}</p>
        @else
            @if ($canReorder)
                <form id="banner-order" class="cms-order-actions" method="post" action="{{ route('admin.cms.reorder', $module->value) }}" hidden>
                    @csrf
                    <p>Drag the handles or use the arrow buttons to arrange slides.</p>
                    <button class="text-link" type="submit">Save banner order</button>
                </form>
            @endif
            <ul class="cms-list-items" @if ($canReorder) data-banner-order @endif>
                @foreach ($records as $item)
                    <li @if ($canReorder) data-banner-row @endif>
                        @if ($canReorder)
                            <input form="banner-order" type="hidden" name="banner_order[]" value="{{ $item->id }}">
                        @endif
                        <div class="cms-list-name">
                            @if ($trashed)
                                <strong>{{ $item->title }}</strong>
                            @else
                                <a href="{{ route('admin.cms.edit', [$module->value, $item->id]) }}">{{ $item->title }}</a>
                            @endif
                            <p>
                                @if ($item->category) {{ $item->category }} · @endif
                                @if ($module === \App\Enums\ContentKind::Banner) Order {{ $item->position }} @else <x-resource-date :date="$item->date" :year="$item->year" /> @endif
                                @if ($item->featured && $module !== \App\Enums\ContentKind::Banner) · Featured @endif
                            </p>
                        </div>
                        <span class="cms-status cms-status-{{ strtolower($item->visibility()) }}">{{ $item->visibility() }}</span>
                        <div class="cms-list-actions">
                            @if ($trashed)
                                <form method="post" action="{{ route('admin.cms.restore', [$module->value, $item->id]) }}">
                                    @csrf
                                    <button class="text-link" type="submit">Restore</button>
                                </form>
                            @else
                                <a class="text-link" href="{{ route('admin.cms.edit', [$module->value, $item->id]) }}">Edit</a>
                                @if ($canReorder)
                                    <span class="cms-order-controls" hidden>
                                        <button type="button" data-banner-drag draggable="true" aria-label="Drag {{ $item->title }}">⋮⋮</button>
                                        <button type="button" data-banner-move="up" aria-label="Move {{ $item->title }} up">↑</button>
                                        <button type="button" data-banner-move="down" aria-label="Move {{ $item->title }} down">↓</button>
                                    </span>
                                @endif
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
        @if ($records->hasPages())
            <nav class="resource-pagination" aria-label="Content pagination">
                @if ($records->previousPageUrl()) <a href="{{ $records->previousPageUrl() }}">← Previous</a> @endif
                <span>Page {{ $records->currentPage() }} of {{ $records->lastPage() }}</span>
                @if ($records->nextPageUrl()) <a href="{{ $records->nextPageUrl() }}">Next →</a> @endif
            </nav>
        @endif
    </div>
</x-admin-layout>
