<?php

namespace App\Models;

use App\Enums\ContentKind;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

final class ContentItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'kind', 'title', 'slug', 'summary', 'category', 'date', 'year', 'position',
        'featured', 'published_at', 'expires_at', 'details', 'version',
    ];

    protected function casts(): array
    {
        return [
            'kind' => ContentKind::class,
            'featured' => 'boolean',
            'position' => 'integer',
            'version' => 'integer',
            'published_at' => 'immutable_datetime',
            'expires_at' => 'immutable_datetime',
            'details' => 'array',
        ];
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $instant = now();

        $query->where('published_at', '<=', $instant)
            ->where(fn (Builder $query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', $instant));
    }

    public function visibility(): string
    {
        return match (true) {
            $this->trashed() => 'Trashed',
            $this->published_at === null => 'Draft',
            $this->published_at->isFuture() => 'Scheduled',
            $this->expires_at?->isPast() === true => 'Expired',
            default => 'Published',
        };
    }

    public function ownsMedia(string $token): bool
    {
        return in_array($token, $this->mediaTokens(), true);
    }

    public function mediaTokens(): array
    {
        $details = $this->details ?? [];
        $tokens = array_intersect_key($details, array_flip(['image', 'mobile_image', 'material', 'extra_material', 'cover', 'file']));
        foreach ($details['photos'] ?? [] as $photo) {
            $tokens[] = $photo['file'];
        }

        return array_values(array_unique(array_filter($tokens, fn ($token) => is_string($token) && str_starts_with($token, 'cms:'))));
    }
}
