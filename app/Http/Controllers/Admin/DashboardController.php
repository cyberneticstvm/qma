<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentKind;
use App\Services\ContentCatalogue;
use Illuminate\Support\Collection;
use Illuminate\View\View;

final class DashboardController
{
    public function __invoke(ContentCatalogue $content): View
    {
        $news = $content->all(ContentKind::News);
        $albums = $content->all(ContentKind::Album);
        $documents = $content->all(ContentKind::Download);
        $banners = $content->all(ContentKind::Banner);
        $photos = $albums->sum(fn (array $album): int => count($album['photos']));
        $localDocuments = $documents->whereNotNull('file_url')->count();
        $upcoming = $news->where('post_type', 'event')->where('date', '>=', now('Asia/Kolkata')->toDateString())->count();

        $metrics = [
            ['label' => 'Homepage banners', 'value' => $banners->count(), 'detail' => 'Homepage slides', 'module' => 'banners'],
            ['label' => 'News & events', 'value' => $news->count(), 'detail' => $upcoming.' upcoming', 'module' => 'news'],
            ['label' => 'Photo albums', 'value' => $albums->count(), 'detail' => $photos.' gallery photos', 'module' => 'albums'],
            ['label' => 'Documents', 'value' => $documents->count(), 'detail' => $localDocuments.' hosted locally', 'module' => 'downloads'],
        ];

        $years = $this->eventsByYear($news);

        return view('admin.dashboard', [
            'metrics' => $metrics,
            'latest' => $news->take(5),
            'years' => $years,
            'largestYear' => max(1, $years->max() ?? 0),
        ]);
    }

    private function eventsByYear(Collection $news): Collection
    {
        return $news->countBy(fn (array $item): string => substr($item['date'], 0, 4))->sortKeys();
    }
}
