<?php

namespace App\Services;

use App\Enums\ContentKind;
use App\Models\ContentItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

final class ContentCatalogue
{
    public function __construct(private readonly ContentMedia $media) {}

    public function records(ContentKind $kind): Builder
    {
        return ContentItem::query()->published()->where('kind', $kind->value);
    }

    public function all(ContentKind $kind, bool $albumPreview = false): Collection
    {
        return $this->ordered($kind)->get()
            ->mapWithKeys(fn (ContentItem $item) => [$item->slug => $this->present($item, $albumPreview)]);
    }

    private function ordered(ContentKind $kind): Builder
    {
        $query = $this->records($kind);

        if ($kind === ContentKind::Banner) {
            return $query->orderBy('position')->orderBy('id');
        }

        return $query->orderByDesc('date')->orderBy('position')->orderBy('id');
    }

    public function featured(ContentKind $kind, int $limit): Collection
    {
        $selected = $this->records($kind)->where('featured', true)
            ->orderBy('position')->orderByDesc('date')->orderBy('id')->limit($limit)->get();
        $items = $selected->isNotEmpty() ? $selected : $this->ordered($kind)->limit($limit)->get();

        return $items->mapWithKeys(fn (ContentItem $item) => [$item->slug => $this->present($item, albumPreview: true)]);
    }

    public function find(ContentKind $kind, string $slug): ContentItem
    {
        return $this->records($kind)->where('slug', $slug)->firstOrFail();
    }

    public function present(ContentItem $item, bool $albumPreview = false): array
    {
        $data = ($item->details ?? []) + $item->only(['id', 'slug', 'title', 'summary', 'category', 'date', 'year', 'position', 'featured']);
        $details = $item->details ?? [];

        if ($item->kind === ContentKind::Banner || $item->kind === ContentKind::News) {
            $data['image_url'] = $this->media->url($item, $details['image'] ?? null);
            $data['image_preview'] = $this->media->url($item, $details['image'] ?? null, true);
        }
        if ($item->kind === ContentKind::Banner) {
            $data['caption'] = $item->title;
            $data['mobile_url'] = $this->media->url($item, $details['mobile_image'] ?? null);
            $data['mobile_preview'] = $this->media->url($item, $details['mobile_image'] ?? null, true)
                ?? (str_starts_with($details['image'] ?? '', 'cms:') ? $data['image_preview'] : null);
        }
        if ($item->kind === ContentKind::News) {
            foreach (['material', 'extra_material'] as $field) {
                $value = $details[$field] ?? null;
                $data[$field.'_url'] = $this->programmeUrl($item, $value);
            }
            $data['material_preview'] = $this->programmeUrl($item, $details['material'] ?? null, true);
        }
        if ($item->kind === ContentKind::Album) {
            $photos = collect($details['photos'] ?? [])->sortBy('position');
            $data['photo_count'] = $photos->count();
            if ($albumPreview) {
                $photos = $photos->take(1);
            }
            $photos = $photos->values()->map(function (array $photo) use ($item): array {
                $thumbnail = str_starts_with($photo['file'], 'cms:')
                    ? $photo['file']
                    : (LegacyMedia::thumbnail($photo['source'] ?? null) ?? $photo['file']);
                $photo['thumbnail_url'] = $this->media->url($item, $thumbnail, true);
                $photo['original_url'] = isset($photo['source'])
                    ? (LegacyMedia::url($photo['source']) ?? config('qma.site').'/wp-content/uploads/'.$photo['source'])
                    : $this->media->url($item, $photo['file']);

                return $photo;
            });
            $data['photos'] = $photos->all();
            $data['cover_url'] = $this->media->url($item, $details['cover'] ?? null, true)
                ?? ($photos->first()['thumbnail_url'] ?? null);
        }
        if ($item->kind === ContentKind::Download) {
            $data['source_url_override'] = ! empty($details['source_url']);
            $localSource = $data['source_url_override'] ? null : ($details['source'] ?? null);
            $file = $details['file'] ?? null;
            $data['file_url'] = null;
            $data['file_bytes'] = $details['file_bytes'] ?? null;
            if ($file && str_starts_with($file, 'cms:')) {
                $data['file_url'] = $this->media->url($item, $file);
            } elseif ($file && is_file($localFile = public_path('reports/'.$file))) {
                $data['file_url'] = asset('reports/'.$file);
                $data['file_bytes'] = filesize($localFile);
            } elseif ($localFile = LegacyMedia::path($localSource)) {
                $data['file_url'] = asset('wp-content/uploads/'.$localSource);
                $data['file_bytes'] = filesize($localFile);
            }
            $data['source_url'] = $details['source_url'] ?? (isset($details['source'])
                ? config('qma.site').'/wp-content/uploads/'.$details['source'] : null);
        }

        return $data;
    }

    private function programmeUrl(ContentItem $item, ?string $name, bool $preview = false): ?string
    {
        if (! $name || str_starts_with($name, 'cms:')) {
            return $this->media->url($item, $name, $preview);
        }

        return asset('media/programmes/'.$name.($preview ? '-preview.webp' : '.jpg'));
    }
}
