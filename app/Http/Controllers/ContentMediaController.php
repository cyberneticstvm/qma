<?php

namespace App\Http\Controllers;

use App\Models\ContentItem;
use App\Services\ContentMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class ContentMediaController
{
    public function __invoke(Request $request, int $item, string $name, ContentMedia $media): StreamedResponse
    {
        $query = ContentItem::query();
        if (! Auth::guard('admin')->user()?->is_admin) {
            $query->published();
        }

        return $media->serve($query->findOrFail($item), 'cms:'.$name, $request->query('variant') === 'preview');
    }
}
