<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentKind;
use App\Models\ContentItem;
use App\Services\ContentCatalogue;
use App\Services\ContentEditor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

final class ContentController
{
    public function __construct(private readonly ContentEditor $editor, private readonly ContentCatalogue $catalogue) {}

    public function index(Request $request, ContentKind $module): View
    {
        $query = ContentItem::query()->where('kind', $module->value);
        $trashed = $request->query('view') === 'trash';
        if ($trashed) {
            $query->onlyTrashed();
        }
        $search = $request->query('q');
        $search = is_string($search) ? mb_substr(trim($search), 0, 100) : '';
        if ($search !== '') {
            $query->where('title', 'like', '%'.$search.'%');
        }
        $records = $query->orderBy('position')->orderByDesc('id')->paginate(15)->appends(array_filter([
            'q' => $search,
            'view' => $trashed ? 'trash' : null,
        ]));

        return view('admin.cms.index', compact('module', 'records', 'trashed', 'search'));
    }

    public function create(ContentKind $module): View
    {
        return $this->form($module, new ContentItem([
            'kind' => $module,
            'position' => $module === ContentKind::Banner ? 100 : 0,
            'details' => [],
        ]));
    }

    public function store(Request $request, ContentKind $module): RedirectResponse
    {
        try {
            $item = $this->editor->save($request, $module);
        } catch (ValidationException $exception) {
            throw $exception->redirectTo(route('admin.cms.create', $module->value));
        }

        return to_route('admin.cms.edit', [$module->value, $item->id])->with('status', 'Content saved.');
    }

    public function edit(ContentKind $module, int $item): View
    {
        return $this->form($module, $this->find($module, $item));
    }

    public function update(Request $request, ContentKind $module, int $item): RedirectResponse
    {
        try {
            $this->editor->save($request, $module, $this->find($module, $item));
        } catch (ValidationException $exception) {
            throw $exception->redirectTo(route('admin.cms.edit', [$module->value, $item]));
        }

        return to_route('admin.cms.edit', [$module->value, $item])->with('status', 'Changes saved.');
    }

    public function preview(ContentKind $module, int $item): View
    {
        $record = $this->find($module, $item);
        $data = $this->catalogue->present($record);

        return view('admin.cms.preview', compact('module', 'record', 'data'));
    }

    public function trash(ContentKind $module, int $item): RedirectResponse
    {
        $this->find($module, $item)->delete();

        return to_route('admin.cms.index', $module->value)->with('status', 'Content moved to trash and removed from the public site.');
    }

    public function restore(ContentKind $module, int $item): RedirectResponse
    {
        $record = ContentItem::onlyTrashed()->where('kind', $module->value)->findOrFail($item);
        $record->version++;
        $record->restore();

        return to_route('admin.cms.index', $module->value)->with('status', 'Content restored to its previous visibility.');
    }

    public function reorder(Request $request, ContentKind $module): RedirectResponse
    {
        abort_unless($module === ContentKind::Banner, 404);
        $validated = $request->validate([
            'banner_order' => ['required', 'array'],
            'banner_order.*' => ['required', 'integer', 'distinct'],
        ]);
        $ids = array_map('intval', $validated['banner_order']);

        DB::transaction(function () use ($ids): void {
            $banners = ContentItem::query()->where('kind', ContentKind::Banner->value)
                ->lockForUpdate()->get()->keyBy('id');
            if (collect($ids)->sort()->values()->all() !== $banners->keys()->sort()->values()->all()) {
                throw ValidationException::withMessages(['banner_order' => 'The banner list changed. Reload it before reordering.']);
            }
            foreach ($ids as $index => $id) {
                $item = $banners->get($id);
                $item->position = ($index + 1) * 10;
                $item->version++;
                $item->save();
            }
        });

        return to_route('admin.cms.index', $module->value)->with('status', 'Banner order saved.');
    }

    private function find(ContentKind $module, int $item): ContentItem
    {
        return ContentItem::query()->where('kind', $module->value)->findOrFail($item);
    }

    private function form(ContentKind $module, ContentItem $item): View
    {
        $details = $item->details ?? [];
        $presented = $this->catalogue->present($item);
        $links = in_array($module, [ContentKind::Album, ContentKind::News], true)
            ? ContentItem::query()
                ->whereIn('kind', [ContentKind::News->value, ContentKind::Album->value, ContentKind::Download->value])
                ->orderBy('title')->get(['kind', 'slug', 'title'])->groupBy(fn (ContentItem $item) => $item->kind->value)
            : collect();

        $publicUrl = $item->exists && $item->visibility() === 'Published' ? match ($module) {
            ContentKind::Banner => route('home'),
            ContentKind::News => route('news.article', ['article' => $item->slug]),
            ContentKind::Album => route('gallery.album', ['album' => $item->slug]),
            ContentKind::Download => route('downloads.preview', ['document' => $item->slug]),
        } : null;

        return view('admin.cms.edit', compact('module', 'item', 'details', 'presented', 'links', 'publicUrl'));
    }
}
