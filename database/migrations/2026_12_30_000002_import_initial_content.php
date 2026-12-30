<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        $timestamp = now();
        $sets = [
            'banners' => collect(config('qma.banners'))->keyBy(fn (array $banner) => Str::slug($banner['caption']))->all(),
            'news' => config('qma_news'),
            'albums' => config('qma_albums'),
            'downloads' => config('qma_documents'),
        ];
        $pinned = [
            'news' => config('qma.featured_news'),
            'albums' => ['installation-2026', 'qma-programmes-2026', 'installation-2025'],
            'downloads' => config('qma.featured_downloads'),
        ];

        DB::transaction(function () use ($sets, $pinned, $timestamp): void {
            foreach ($sets as $kind => $items) {
                foreach ($items as $slug => $item) {
                    if (DB::table('content_items')->where('kind', $kind)->where('slug', $slug)->exists()) {
                        continue;
                    }
                    $details = Arr::except($item, ['title', 'caption', 'summary', 'category', 'date', 'year']);
                    if ($kind === 'news') {
                        $details['post_type'] = 'event';
                    }
                    if ($kind === 'albums') {
                        foreach ($details['photos'] as $index => &$photo) {
                            $photo['id'] = (string) Str::uuid();
                            $photo['position'] = ($index + 1) * 10;
                        }
                        unset($photo);
                    }
                    $pinIndex = array_search($slug, $pinned[$kind] ?? [], true);

                    DB::table('content_items')->insert([
                        'kind' => $kind,
                        'slug' => $slug,
                        'title' => $item['title'] ?? $item['caption'],
                        'summary' => $item['summary'] ?? null,
                        'category' => $item['category'] ?? null,
                        'date' => $item['date'] ?? null,
                        'year' => $item['year'] ?? null,
                        'position' => $pinIndex !== false ? ($pinIndex + 1) * 10 : 100 + array_search($slug, array_keys($items), true) * 10,
                        'featured' => $pinIndex !== false,
                        'published_at' => $timestamp,
                        'details' => json_encode($details, JSON_THROW_ON_ERROR),
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                    ]);
                }
            }
        });
    }

    public function down(): void
    {
        // Keep imported and edited records until the CMS table itself is rolled back.
    }
};
