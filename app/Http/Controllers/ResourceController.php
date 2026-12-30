<?php

namespace App\Http\Controllers;

use App\Enums\ContentKind;
use App\Services\ContentCatalogue;
use App\Services\ContentMedia;
use App\Services\LegacyMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class ResourceController
{
    public function __construct(private readonly ContentCatalogue $content, private readonly ContentMedia $media) {}

    public function news(Request $request): View
    {
        return view('resources.news', $this->catalogue($request, $this->content->all(ContentKind::News)->all(), 6, events: true));
    }

    public function article(string $article): View
    {
        $item = $this->content->present($this->content->find(ContentKind::News, $article));
        $related = $this->content->records(ContentKind::News)->where('slug', '!=', $article)
            ->where('category', $item['category'])->orderByDesc('date')->orderBy('position')->orderBy('id')
            ->limit(3)->get(['slug', 'title', 'date'])->keyBy('slug');

        return view('resources.article', [
            'item' => $item,
            'related' => $related,
            'document' => isset($item['document']) && $this->content->records(ContentKind::Download)->where('slug', $item['document'])->exists(),
            'album' => isset($item['album']) && $this->content->records(ContentKind::Album)->where('slug', $item['album'])->exists(),
            'upcoming' => ($item['post_type'] ?? 'event') === 'event' && $item['date'] >= $this->today(),
        ]);
    }

    public function legacyArticle(string $legacy): RedirectResponse
    {
        $slug = $this->content->records(ContentKind::News)->where('details->legacy', $legacy)->value('slug');
        abort_if($slug === null, 404);

        return redirect()->route('news.article', ['article' => $slug], 301);
    }

    public function gallery(Request $request): View
    {
        return view('resources.gallery', $this->catalogue($request, $this->content->all(ContentKind::Album, albumPreview: true)->all(), 9));
    }

    public function album(string $album): View
    {
        $item = $this->content->present($this->content->find(ContentKind::Album, $album));
        $article = isset($item['article']) && $this->content->records(ContentKind::News)->where('slug', $item['article'])->exists();

        return view('resources.album', ['album' => $item, 'article' => $article]);
    }

    public function downloads(Request $request): View
    {
        return view('resources.downloads', $this->catalogue($request, $this->content->all(ContentKind::Download)->all(), 8));
    }

    public function preview(string $document): RedirectResponse
    {
        $item = $this->content->present($this->content->find(ContentKind::Download, $document));

        return $item['file_url']
            ? redirect()->to($item['file_url'])
            : redirect()->away($this->documentSource($item));
    }

    public function download(Request $request, string $document): StreamedResponse|RedirectResponse
    {
        $record = $this->content->find(ContentKind::Download, $document);
        $item = $this->content->present($record);
        if (isset($item['file']) && str_starts_with($item['file'], 'cms:')) {
            $response = $this->media->serve($record, $item['file'], attachment: true);
            if ($request->isMethod('GET')) {
                $record->increment('download_count');
            }

            return $response;
        }
        $file = $this->localDocument($item);

        if (! $file || ! ($stream = @fopen($file, 'rb'))) {
            return redirect()->away($this->documentSource($item));
        }

        if ($request->isMethod('GET')) {
            $record->increment('download_count');
        }

        return response()->streamDownload(function () use ($stream): void {
            try {
                fpassthru($stream);
            } finally {
                fclose($stream);
            }
        }, basename($file), ['Content-Type' => 'application/pdf', 'Cache-Control' => 'private, no-store']);
    }

    private function localDocument(array $item): ?string
    {
        $file = isset($item['file']) ? public_path('reports/'.$item['file']) : null;

        if ($file && is_file($file)) {
            return $file;
        }

        return empty($item['source_url_override']) ? LegacyMedia::path($item['source'] ?? null) : null;
    }

    private function documentSource(array $item): string
    {
        abort_unless($item['source_url'], 404);

        return $item['source_url'];
    }

    private function catalogue(Request $request, array $records, int $perPage, bool $events = false): array
    {
        $items = collect($records)->map(function (array $item) {
            $item['year'] = ! empty($item['date']) ? substr($item['date'], 0, 4) : (string) ($item['year'] ?? '');

            return $item;
        });
        $options = [
            'category' => $items->pluck('category')->unique()->sort()->values()->all(),
            'year' => $items->pluck('year')->filter()->unique()->sortDesc()->values()->all(),
        ];
        if ($events) {
            $options['status'] = ['Upcoming', 'Past'];
            $items = $items->sortByDesc('date');
        }
        $query = $request->query('q');
        $filters = ['q' => is_string($query) ? Str::limit(trim($query), 100, '') : ''];
        foreach ($options as $field => $choices) {
            $value = $request->query($field);
            if (in_array($value, $choices, true)) {
                $filters[$field] = $value;
            }
        }
        $today = $this->today();
        $matching = $items->filter(function (array $item) use ($filters, $today): bool {
            if (isset($filters['category']) && $item['category'] !== $filters['category']) {
                return false;
            }
            if (isset($filters['year']) && $item['year'] !== $filters['year']) {
                return false;
            }
            if (isset($filters['status'])) {
                $status = isset($item['date']) && $item['date'] >= $today ? 'Upcoming' : 'Past';
                if (($item['post_type'] ?? 'event') !== 'event' || $status !== $filters['status']) {
                    return false;
                }
            }

            return $filters['q'] === '' || Str::contains(
                implode(' ', [$item['title'], $item['category'], $item['summary'] ?? '', $item['venue'] ?? '', $item['body'] ?? '']),
                $filters['q'],
                ignoreCase: true,
            );
        });
        if (($filters['status'] ?? null) === 'Upcoming') {
            $matching = $matching->sortBy('date');
        }

        $lastPage = max(1, (int) ceil($matching->count() / $perPage));
        $page = min(LengthAwarePaginator::resolveCurrentPage(), $lastPage);
        $activeFilters = array_filter($filters, fn (string $value) => $value !== '');
        $results = new LengthAwarePaginator($matching->forPage($page, $perPage), $matching->count(), $perPage, $page, [
            'path' => $request->url(),
            'query' => $activeFilters,
        ]);

        $filtered = $activeFilters !== [];
        $canonicalQuery = $page > 1 ? ['page' => $page] : [];
        $pageTitleSuffix = $page > 1 ? ' – Page '.$page : '';

        return compact('results', 'options', 'filters', 'today', 'filtered', 'canonicalQuery', 'pageTitleSuffix');
    }

    private function today(): string
    {
        return now('Asia/Kolkata')->toDateString();
    }
}
