<?php

use App\Services\LegacyMedia;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        $file = file_get_contents(database_path('data/qma-gallery-originals.json'));
        $albums = json_decode($file, true, flags: JSON_THROW_ON_ERROR);
        $initialAlbums = config('qma_albums');

        DB::transaction(function () use ($albums, $initialAlbums): void {
            foreach ($albums as $slug => $sources) {
                $query = DB::table('content_items')->where('kind', 'albums')->where('slug', $slug)->whereNull('deleted_at');
                $album = (clone $query)->lockForUpdate()->first();
                if (! $album) {
                    continue;
                }

                $details = json_decode($album->details, true, flags: JSON_THROW_ON_ERROR);
                $photos = collect($details['photos'] ?? []);
                // Count initial sources as known to preserve photos an editor has removed.
                $known = $photos->pluck('source')->merge(collect($initialAlbums[$slug]['photos'])->pluck('source'));
                $position = $photos->max('position') ?? 0;
                foreach ($sources as $index => $source) {
                    if ($known->containsStrict($source)) {
                        continue;
                    }
                    $thumbnail = LegacyMedia::thumbnail($source);
                    if (! $thumbnail || ! LegacyMedia::path($source)) {
                        throw new RuntimeException('The imported photo or thumbnail is missing for '.$source);
                    }

                    $position += 10;
                    $photos->push([
                        'id' => (string) Str::uuid(),
                        'file' => $thumbnail,
                        'source' => $source,
                        'alt' => 'Photograph '.($index + 1).' from '.$initialAlbums[$slug]['title'],
                        'position' => $position,
                    ]);
                }
                if ($photos->count() === count($details['photos'] ?? [])) {
                    continue;
                }

                $details['photos'] = $photos->values()->all();
                $query->update([
                    'details' => json_encode($details, JSON_THROW_ON_ERROR),
                    'updated_at' => now(),
                    'version' => $album->version + 1,
                ]);
            }
        });
    }

    public function down(): void
    {
        // Keep imported photos and subsequent editorial changes in the CMS.
    }
};
