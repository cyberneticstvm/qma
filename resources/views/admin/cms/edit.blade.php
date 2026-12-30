@php
    use App\Enums\ContentKind;
    use App\Services\ContentEditor;

    $editing = $item->exists;
    $images = 'image/jpeg,image/png,image/webp';
    $visibility = $item->published_at ? ($item->published_at->isFuture() ? 'scheduled' : 'published') : 'draft';
    $relatedOptions = fn (ContentKind $kind) => ($links[$kind->value] ?? collect())->pluck('title', 'slug')->all();
    [$titlePlaceholder, $categoryPlaceholder, $summaryPlaceholder] = match ($module) {
        ContentKind::Banner => ['e.g. Guests at the annual convention', null, 'Introduce this slide in a short sentence'],
        ContentKind::News => ['e.g. Monthly management programme', 'e.g. Management programme', 'Summarise the announcement or event'],
        ContentKind::Album => ['e.g. Annual convention photo album', 'e.g. Programmes', 'Describe when and where the photos were taken'],
        ContentKind::Download => ['e.g. Annual general meeting report', 'e.g. Programme reports', 'Describe what readers will find in the PDF'],
    };
@endphp

<x-admin-layout :title="($editing ? 'Edit ' : 'Add ').$module->singular()" :active="$module">
    <header class="admin-page-heading">
        <div>
            <p class="eyebrow">{{ $module->label() }}</p>
            <h1>{{ $editing ? 'Edit' : 'Add' }} {{ $module->singular() }}</h1>
            @if ($editing) <p>{{ $item->title }} · {{ $item->visibility() }}</p> @endif
        </div>
        <div class="cms-heading-actions">
            @if ($editing) <a class="button button-gold" href="{{ route('admin.cms.preview', [$module->value, $item->id]) }}">Preview saved version</a> @endif
            @if ($publicUrl)
                <a class="button button-ghost" href="{{ $publicUrl }}">{{ $module === ContentKind::Download ? 'Open public PDF' : 'View on website' }}</a>
            @endif
            <a class="button button-ghost" href="{{ route('admin.cms.index', $module->value) }}">All {{ $module->label() }}</a>
        </div>
    </header>

    @if ($errors->any())
        <div class="admin-notice admin-notice-error cms-notice" role="alert">
            <strong>Check the details below.</strong>
            <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <form class="cms-editor" method="post" enctype="multipart/form-data"
        action="{{ $editing ? route('admin.cms.update', [$module->value, $item->id]) : route('admin.cms.store', $module->value) }}">
        @csrf
        @if ($editing) @method('PUT') <input type="hidden" name="version" value="{{ is_scalar(old('version')) ? old('version') : $item->version }}"> @endif
        <div class="admin-panel cms-editor-fields">
            <h2>{{ $module === ContentKind::Banner ? 'Banner content' : 'Content details' }}</h2>
            <x-cms-field name="title" :label="$module === ContentKind::Banner ? 'Photo caption' : 'Title'" :value="$item->title"
                :placeholder="$titlePlaceholder" required maxlength="180" />
            @if ($module !== ContentKind::Banner)
                <x-cms-field name="category" label="Category" :value="$item->category" :placeholder="$categoryPlaceholder" required maxlength="80" />
            @endif
            <x-cms-field name="summary" :label="$module === ContentKind::Banner ? 'Banner description' : 'Short summary'" type="textarea" :value="$item->summary"
                :placeholder="$summaryPlaceholder" maxlength="500" rows="3" />
            @if ($module === ContentKind::Banner)
                <x-cms-field name="heading" label="Hero heading" :value="$details['heading'] ?? null" maxlength="100"
                    placeholder="e.g. Connect with QMA Kollam" help="Leave empty to use the default homepage heading." />
                <x-cms-field name="alt" label="Image alternative text" :value="$details['alt'] ?? null" placeholder="e.g. Speakers seated on the convention stage" required maxlength="180" />
                <div class="cms-field-pair">
                    <x-cms-field name="button_label" label="Button label" :value="$details['button_label'] ?? null" placeholder="e.g. Explore membership" maxlength="42" />
                    <x-cms-field name="button_url" label="Button destination" :value="$details['button_url'] ?? null" maxlength="500" placeholder="e.g. /membership-service" />
                </div>
                <x-cms-field name="image_upload" label="Desktop image" type="file" :accept="$images" help="JPG, PNG or WebP, up to 6 MB." />
                @if ($presented['image_preview']) <img class="cms-thumb" src="{{ $presented['image_preview'] }}" alt="Current desktop banner"> @endif
                <x-cms-field name="mobile_upload" label="Mobile image" type="file" :accept="$images" help="Choose a JPG, PNG or WebP up to 6 MB for small screens." />
                @if ($presented['mobile_url'])
                    <img class="cms-thumb" src="{{ $presented['mobile_url'] }}" alt="Current mobile banner">
                    <label class="cms-check"><input type="checkbox" name="remove_mobile" value="1" @checked(old('remove_mobile'))> Remove current mobile image</label>
                @endif
            @elseif ($module === ContentKind::News)
                <div class="cms-field-pair">
                    <x-cms-field name="post_type" label="Post type" type="select" :options="['event' => 'Event', 'news' => 'News']"
                        :value="$details['post_type'] ?? 'event'" placeholder="Select a post type" required />
                    <x-cms-field name="date" label="Display date" type="date" :value="$item->date" help="Choose the date visitors should see on the post." required />
                </div>
                <div class="cms-field-pair">
                    <x-cms-field name="time" label="Event time (IST)" type="time" :value="$details['time'] ?? null" help="Enter the local start time in India." />
                    <x-cms-field name="venue" label="Venue" :value="$details['venue'] ?? null" placeholder="e.g. Quilon Beach Hotel, Kollam" maxlength="180" />
                </div>
                <x-cms-field name="speaker" label="Speaker or guests" :value="$details['speaker'] ?? null" placeholder="Enter names and roles" maxlength="180" />
                <div class="cms-markdown" data-markdown>
                    <div class="cms-formatting" aria-label="Text formatting" hidden>
                        <button type="button" data-format="bold"><strong>Bold</strong></button>
                        <button type="button" data-format="italic"><em>Italic</em></button>
                        <button type="button" data-format="heading">Heading</button>
                        <button type="button" data-format="list">List</button>
                        <button type="button" data-format="link">Link</button>
                    </div>
                    <x-cms-field name="body" label="Article body" type="textarea" :value="$details['body'] ?? null" rows="10" maxlength="25000"
                        placeholder="Write the full announcement or event details" help="Markdown is supported. Save as a draft to preview the formatted article." />
                </div>
                <x-cms-field name="image_alt" label="Cover image alternative text" :value="$details['image_alt'] ?? null"
                    placeholder="e.g. QMA members taking part in a workshop" maxlength="180" />
                @foreach (['image' => ['image_upload', 'Cover image', 'remove_image'], 'material' => ['material_upload', 'Programme poster', 'remove_material'], 'extra_material' => ['extra_material_upload', 'Additional schedule image', 'remove_extra_material']] as $field => [$upload, $label, $remove])
                    <x-cms-field :name="$upload" :label="$label" type="file" :accept="$images" help="Choose a JPG, PNG or WebP up to 6 MB." />
                    @php($url = $presented[$field.'_url'] ?? null)
                    @if ($url)
                        <img class="cms-thumb" src="{{ $url }}" alt="Current {{ strtolower($label) }}">
                        <label class="cms-check"><input type="checkbox" name="{{ $remove }}" value="1" @checked(old($remove))> Remove current {{ strtolower($label) }}</label>
                    @endif
                @endforeach
                <div class="cms-field-pair">
                    <x-cms-field name="album" label="Related album" type="select" :options="$relatedOptions(ContentKind::Album)" :value="$details['album'] ?? null" placeholder="No related album" />
                    <x-cms-field name="document" label="Related report" type="select" :options="$relatedOptions(ContentKind::Download)" :value="$details['document'] ?? null" placeholder="No related report" />
                </div>
                <details class="cms-seo">
                    <summary>Search engine metadata</summary>
                    <x-cms-field name="seo_title" label="Search title" :value="$details['seo_title'] ?? null" placeholder="e.g. QMA Annual Convention in Kollam" maxlength="100" />
                    <x-cms-field name="seo_description" label="Search description" type="textarea" :value="$details['seo_description'] ?? null"
                        placeholder="Write a short description for search results" maxlength="300" rows="3" />
                </details>
            @elseif ($module === ContentKind::Album)
                <div class="cms-field-pair">
                    <x-cms-field name="year" label="Year" type="number" :value="$item->year" placeholder="e.g. 2026" min="1900" max="2200" />
                    <x-cms-field name="article" label="Related news or event" type="select" :options="$relatedOptions(ContentKind::News)" :value="$details['article'] ?? null" placeholder="No related post" />
                </div>
                <x-cms-field name="cover_upload" label="Cover image" type="file" :accept="$images" help="Choose an image up to 6 MB, or leave blank to use the first album photo." />
                @if (isset($details['cover']))
                    <img class="cms-thumb" src="{{ $presented['cover_url'] }}" alt="Current album cover">
                    <label class="cms-check"><input type="checkbox" name="remove_cover" value="1" @checked(old('remove_cover'))> Remove current cover</label>
                @endif
                <x-cms-field name="photo_uploads[]" label="Add photographs" type="file" :accept="$images" multiple help="Select up to 12 images per save. Each image can be up to 6 MB." />
                @if ($presented['photos'])
                    <fieldset class="cms-photo-fieldset">
                        <legend>Album photos</legend>
                        <p>Drag photos to rearrange them, or enter order numbers. Changes apply when you save.</p>
                        <ul class="cms-photo-editor" data-photo-order>
                            @foreach ($presented['photos'] as $photo)
                                <li data-photo-row>
                                    <img src="{{ $photo['thumbnail_url'] }}" alt="{{ $photo['alt'] }}" loading="lazy">
                                    <div class="cms-photo-fields">
                                        <x-cms-field :name="'photo_alt['.$photo['id'].']'" label="Alternative text" :value="$photo['alt']" placeholder="Describe what is visible" maxlength="180" />
                                        <x-cms-field :name="'photo_caption['.$photo['id'].']'" label="Caption" :value="$photo['caption'] ?? null" placeholder="Add context for this photo" maxlength="240" />
                                        <x-cms-field :name="'photo_positions['.$photo['id'].']'" label="Order" type="number" :value="$photo['position']" placeholder="e.g. 10" min="0" max="999999" data-photo-position required />
                                        <label class="cms-check"><input type="checkbox" name="remove_photos[{{ $photo['id'] }}]" value="1" @checked(old('remove_photos.'.$photo['id']))> Remove</label>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </fieldset>
                @endif
            @else
                <div class="cms-field-pair">
                    <x-cms-field name="date" label="Report date" type="date" :value="$item->date" help="Choose the date shown on the report." />
                    <x-cms-field name="year" label="Year if date is unknown" type="number" :value="$item->year" placeholder="e.g. 2026" min="1900" max="2200" />
                </div>
                <x-cms-field name="pdf_upload" label="PDF file" type="file" accept="application/pdf" help="Up to 20 MB. Upload a new PDF to replace the current one." />
                @if (!empty($presented['file_url']))
                    <a class="text-link" href="{{ $presented['file_url'] }}">Preview current PDF <span aria-hidden="true">↗</span></a>
                    @if ($presented['file_bytes'])
                        <p class="cms-field-help">{{ \Illuminate\Support\Number::fileSize($presented['file_bytes']) }} · {{ $item->download_count }} download requests</p>
                    @endif
                    <label class="cms-check"><input type="checkbox" name="remove_pdf" value="1" @checked(old('remove_pdf'))> Remove current PDF file</label>
                @endif
                <x-cms-field name="source_url" label="External PDF URL" type="url" :value="$details['source_url'] ?? null" maxlength="1000" placeholder="https://example.org/report.pdf" />
                @if (!empty($presented['source_url']))
                    <a class="text-link" href="{{ $presented['source_url'] }}">Open current external source <span aria-hidden="true">↗</span></a>
                    <label class="cms-check"><input type="checkbox" name="remove_source" value="1" @checked(old('remove_source'))> Remove existing external source</label>
                @endif
            @endif
        </div>

        <aside class="admin-panel cms-editor-publish">
            <h2>Publication</h2>
            <x-cms-field name="visibility" label="Visibility" type="select" :options="['draft' => 'Draft', 'published' => 'Published', 'scheduled' => 'Scheduled']"
                :value="$visibility" placeholder="Select a publication status" required />
            <x-cms-field name="publish_time" label="Publish time (IST)" type="datetime-local" :value="ContentEditor::localTime($item->published_at)" help="Required when visibility is Scheduled." />
            @if ($module === ContentKind::Banner)
                <x-cms-field name="expiry_time" label="Hide after (IST)" type="datetime-local" :value="ContentEditor::localTime($item->expires_at)" help="Set an end time if this banner should come down automatically." />
            @endif
            <x-cms-field name="position" label="Display order" type="number" :value="$item->position" placeholder="e.g. 10" min="0" max="999999"
                help="Lower numbers appear first for banners and featured items." required />
            @if ($module !== ContentKind::Banner)
                <label class="cms-check"><input type="checkbox" name="featured" value="1" @checked(old('featured', $errors->any() ? false : $item->featured))> Feature on the homepage</label>
                <p class="cms-field-help">The homepage shows up to {{ $module === ContentKind::Download ? 'two' : 'three' }} featured items in display order.</p>
            @endif
            <button class="button button-dark" type="submit">Save {{ $module->singular() }}</button>
        </aside>
    </form>

    @if ($editing)
        <form method="post" action="{{ route('admin.cms.trash', [$module->value, $item->id]) }}" class="cms-trash-form" data-cms-confirm>
            @csrf
            @method('DELETE')
            <button type="submit" class="text-link">Move to trash</button>
        </form>
    @endif
</x-admin-layout>
