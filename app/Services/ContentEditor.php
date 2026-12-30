<?php

namespace App\Services;

use App\Enums\ContentKind;
use App\Models\ContentItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

final class ContentEditor
{
    public function __construct(private readonly ContentMedia $media) {}

    public function save(Request $request, ContentKind $kind, ?ContentItem $existing = null): ContentItem
    {
        $data = $request->validate($this->rules($kind, $existing !== null));
        $now = now();
        $publishes = match ($data['visibility']) {
            'draft' => null,
            'scheduled' => $this->utc($data['publish_time']),
            default => ($existing?->published_at?->lte($now) === true ? $existing->published_at : $now),
        };
        $expires = $this->utc($data['expiry_time'] ?? null);
        if ($data['visibility'] === 'scheduled' && $publishes->lte($now)) {
            throw ValidationException::withMessages(['publish_time' => 'Choose a future publication time.']);
        }
        if ($expires && $expires->lte($publishes ?? $now)) {
            throw ValidationException::withMessages(['expiry_time' => 'The end of visibility must follow the publication time.']);
        }
        if (($data['button_label'] ?? null) && ! ($data['button_url'] ?? null)
            || ($data['button_url'] ?? null) && ! ($data['button_label'] ?? null)) {
            throw ValidationException::withMessages(['button_url' => 'Enter both the button label and its destination.']);
        }

        $written = [];
        $detached = [];
        $record = $existing;
        try {
            $saved = DB::transaction(function () use ($request, $kind, $existing, $data, $publishes, $expires, &$written, &$detached, &$record): ContentItem {
                $record = $existing ? ContentItem::query()->lockForUpdate()->findOrFail($existing->id) : new ContentItem;
                if ($existing && $record->version !== (int) $data['version']) {
                    throw ValidationException::withMessages(['version' => 'Someone saved a newer version. Reopen the item before making changes.']);
                }

                $previous = $record->mediaTokens();
                $record->fill([
                    'kind' => $kind,
                    'title' => $data['title'],
                    'summary' => $data['summary'] ?? null,
                    'category' => $data['category'] ?? null,
                    'date' => $data['date'] ?? null,
                    'year' => $data['year'] ?? null,
                    'position' => $data['position'] ?? 0,
                    'featured' => $request->boolean('featured'),
                    'published_at' => $publishes,
                    'expires_at' => $expires,
                    'version' => $existing ? $record->version + 1 : 1,
                ]);
                if (! $existing) {
                    $record->slug = $this->newSlug($kind, $data['title']);
                    $record->details = [];
                    $record->save();
                }

                $record->details = $this->details($request, $record, $data, $written);
                $record->save();
                $detached = array_diff($previous, $record->mediaTokens());

                return $record;
            });
        } catch (Throwable $exception) {
            if ($record?->id) {
                $this->media->remove($record, $written);
            }
            throw $exception;
        }

        $this->media->remove($saved, $detached);

        return $saved;
    }

    public static function localTime($instant): ?string
    {
        return $instant?->setTimezone('Asia/Kolkata')->format('Y-m-d\TH:i');
    }

    private function utc(?string $value): ?Carbon
    {
        return $value ? Carbon::createFromFormat('!Y-m-d\TH:i', $value, 'Asia/Kolkata')->utc() : null;
    }

    private function newSlug(ContentKind $kind, string $title): string
    {
        $base = substr(Str::slug($title), 0, 140) ?: $kind->singular();
        $slug = $base;
        while (ContentItem::withTrashed()->where('kind', $kind->value)->where('slug', $slug)->exists()) {
            $slug = $base.'-'.Str::lower(Str::random(6));
        }

        return $slug;
    }

    private function rules(ContentKind $kind, bool $existing): array
    {
        $image = ['nullable', 'image', 'mimetypes:image/jpeg,image/png,image/webp', 'max:6144', 'dimensions:max_width=5000,max_height=5000'];
        $category = ['required', 'string', 'max:80'];
        $date = ['nullable', 'date_format:Y-m-d'];
        $year = ['nullable', 'integer', 'between:1900,2200'];
        $linked = fn (ContentKind $target) => ['nullable', Rule::exists('content_items', 'slug')->where('kind', $target->value)->whereNull('deleted_at')];

        return [
            'title' => ['required', 'string', 'max:180'],
            'summary' => ['nullable', 'string', 'max:500'],
            'position' => ['required', 'integer', 'between:0,999999'],
            'featured' => ['nullable', 'boolean'],
            'visibility' => ['required', Rule::in(['draft', 'published', 'scheduled'])],
            'publish_time' => ['nullable', 'required_if:visibility,scheduled', 'date_format:Y-m-d\TH:i'],
            'version' => [$existing ? 'required' : 'nullable', 'integer', 'min:1'],
        ] + match ($kind) {
            ContentKind::Banner => [
                'heading' => ['nullable', 'string', 'max:100'],
                'alt' => ['required', 'string', 'max:180'],
                'image_upload' => $image,
                'mobile_upload' => $image,
                'remove_mobile' => ['nullable', 'boolean'],
                'button_label' => ['nullable', 'string', 'max:42'],
                'button_url' => ['nullable', 'string', 'max:500', function ($attribute, $value, $fail): void {
                    if (! preg_match('~\A/(?!/)[^\\\\\x00-\x20]*\z~', $value)
                        && (! filter_var($value, FILTER_VALIDATE_URL) || parse_url($value, PHP_URL_SCHEME) !== 'https')) {
                        $fail('Use an HTTPS URL or a relative address such as /membership-service.');
                    }
                }],
                'expiry_time' => ['nullable', 'date_format:Y-m-d\TH:i'],
            ],
            ContentKind::News => [
                'category' => $category,
                'date' => ['required', 'date_format:Y-m-d'],
                'post_type' => ['required', Rule::in(['event', 'news'])],
                'body' => ['nullable', 'string', 'max:25000'],
                'seo_title' => ['nullable', 'string', 'max:100'],
                'seo_description' => ['nullable', 'string', 'max:300'],
                'venue' => ['nullable', 'string', 'max:180'],
                'time' => ['nullable', 'date_format:H:i'],
                'speaker' => ['nullable', 'string', 'max:180'],
                'image_alt' => ['nullable', 'string', 'max:180'],
                'image_upload' => $image,
                'material_upload' => $image,
                'extra_material_upload' => $image,
                'remove_image' => ['nullable', 'boolean'],
                'remove_material' => ['nullable', 'boolean'],
                'remove_extra_material' => ['nullable', 'boolean'],
                'album' => $linked(ContentKind::Album),
                'document' => $linked(ContentKind::Download),
            ],
            ContentKind::Album => [
                'category' => $category,
                'year' => $year,
                'article' => $linked(ContentKind::News),
                'cover_upload' => $image,
                'remove_cover' => ['nullable', 'boolean'],
                'photo_uploads' => ['nullable', 'array', 'max:12'],
                'photo_uploads.*' => $image,
                'photo_alt' => ['nullable', 'array'],
                'photo_alt.*' => ['nullable', 'string', 'max:180'],
                'photo_caption' => ['nullable', 'array'],
                'photo_caption.*' => ['nullable', 'string', 'max:240'],
                'photo_positions' => ['nullable', 'array'],
                'photo_positions.*' => ['required', 'integer', 'between:0,999999'],
                'remove_photos' => ['nullable', 'array'],
                'remove_photos.*' => ['required', 'boolean'],
            ],
            ContentKind::Download => [
                'category' => $category,
                'date' => $date,
                'year' => $year,
                'source_url' => ['nullable', 'url:https', 'max:1000'],
                'pdf_upload' => ['nullable', 'file', 'mimetypes:application/pdf', 'max:20480'],
                'remove_pdf' => ['nullable', 'boolean'],
                'remove_source' => ['nullable', 'boolean'],
            ],
        };
    }

    private function details(Request $request, ContentItem $item, array $data, array &$written): array
    {
        $details = $item->details ?? [];
        $textFields = match ($item->kind) {
            ContentKind::Banner => ['heading', 'alt', 'button_label', 'button_url'],
            ContentKind::News => ['post_type', 'body', 'seo_title', 'seo_description', 'venue', 'time', 'speaker', 'image_alt', 'album', 'document'],
            ContentKind::Album => ['article'],
            ContentKind::Download => [],
        };

        foreach ($textFields as $field) {
            $details[$field] = $data[$field] ?? null;
        }
        $uploads = match ($item->kind) {
            ContentKind::Banner => ['image' => ['image_upload', null], 'mobile_image' => ['mobile_upload', 'remove_mobile']],
            ContentKind::News => [
                'image' => ['image_upload', 'remove_image'],
                'material' => ['material_upload', 'remove_material'],
                'extra_material' => ['extra_material_upload', 'remove_extra_material'],
            ],
            ContentKind::Album => ['cover' => ['cover_upload', 'remove_cover']],
            ContentKind::Download => [],
        };
        foreach ($uploads as $field => [$upload, $remove]) {
            if ($request->hasFile($upload)) {
                $details[$field] = $written[] = $this->media->storeImage($item, $request->file($upload), $upload);
            } elseif ($remove && $request->boolean($remove)) {
                unset($details[$field]);
            }
        }

        if ($item->kind === ContentKind::Banner && $item->published_at && empty($details['image'])) {
            throw ValidationException::withMessages(['image_upload' => 'Add a desktop image before publishing the banner.']);
        }
        if ($item->kind === ContentKind::Album) {
            $details['photos'] = $this->photos($request, $item, $details['photos'] ?? [], $data, $written);
            if ($item->published_at && ! $details['photos']) {
                throw ValidationException::withMessages(['photo_uploads' => 'Add at least one photo before publishing the album.']);
            }
        }
        if ($item->kind === ContentKind::Download) {
            if ($request->hasFile('pdf_upload')) {
                $details['file'] = $written[] = $this->media->storePdf($item, $request->file('pdf_upload'));
                $details['file_bytes'] = $request->file('pdf_upload')->getSize();
            } elseif ($request->boolean('remove_pdf')) {
                unset($details['file'], $details['file_bytes']);
            }
            if ($request->boolean('remove_source')) {
                unset($details['source'], $details['source_url']);
            }
            if (! $request->boolean('remove_source') && ($data['source_url'] ?? null)) {
                $details['source_url'] = $data['source_url'];
            }
            if ($item->published_at && empty($details['file']) && empty($details['source']) && empty($details['source_url'])) {
                throw ValidationException::withMessages(['pdf_upload' => 'Add a PDF or an HTTPS source link before publishing.']);
            }
        }

        return $details;
    }

    private function photos(Request $request, ContentItem $item, array $photos, array $data, array &$written): array
    {
        $remaining = [];
        foreach ($photos as $photo) {
            $id = $photo['id'];
            if (! empty($data['remove_photos'][$id])) {
                continue;
            }
            $photo['alt'] = $data['photo_alt'][$id] ?? $photo['alt'];
            if (array_key_exists($id, $data['photo_caption'] ?? [])) {
                $photo['caption'] = $data['photo_caption'][$id];
            }
            $photo['position'] = (int) ($data['photo_positions'][$id] ?? $photo['position']);
            $remaining[] = $photo;
        }
        $position = max([0, ...array_column($remaining, 'position')]);
        foreach ($request->file('photo_uploads', []) as $index => $photo) {
            $position += 10;
            $remaining[] = [
                'id' => (string) Str::uuid(),
                'file' => $written[] = $this->media->storeImage($item, $photo, 'photo_uploads.'.$index),
                'alt' => $item->title.' — photograph '.(count($remaining) + 1),
                'position' => $position,
            ];
        }

        return $remaining;
    }
}
