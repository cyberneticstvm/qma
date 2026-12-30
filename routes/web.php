<?php

use App\Enums\ContentKind;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContentMediaController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\SeoController;
use App\Http\Middleware\PreventCmsPageCaching;
use App\Services\ContentCatalogue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', fn (ContentCatalogue $content) => view('home', [
    'banners' => $content->all(ContentKind::Banner)->values(),
    'news' => $content->featured(ContentKind::News, 3),
    'albums' => $content->featured(ContentKind::Album, 3),
    'documents' => $content->featured(ContentKind::Download, 2),
]))->middleware(PreventCmsPageCaching::class)->name('home');
Route::view('/about-us', 'pages.about')->name('about');
Route::view('/membership-service', 'pages.membership')->name('membership');

Route::get('/qma-team', function (Request $request) {
    $terms = config('qma_committee');
    $term = $request->query('term');
    $term = is_string($term) && isset($terms[$term]) ? $term : array_key_first($terms);

    return view('pages.leadership', compact('term', 'terms'));
})->name('leadership');

Route::get('/contact-us', [ContactController::class, 'show'])->name('contact');
Route::post('/contact-us', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.submit');

Route::get('/category/news-events/page/{page}', fn (int $page) => redirect()->route('news', ['page' => $page], 301))
    ->whereNumber('page');

Route::middleware(PreventCmsPageCaching::class)->group(function (): void {
    Route::get('/category/news-events', [ResourceController::class, 'news'])->name('news');
    Route::get('/news/{article}', [ResourceController::class, 'article'])->name('news.article');
    Route::get('/photo-gallery', [ResourceController::class, 'gallery'])->name('gallery');
    Route::get('/photo-gallery/{album}', [ResourceController::class, 'album'])->name('gallery.album');
    Route::get('/downloads', [ResourceController::class, 'downloads'])->name('downloads');
    Route::get('/downloads/{document}/preview', [ResourceController::class, 'preview'])->name('downloads.preview');
    Route::get('/downloads/{document}/file', [ResourceController::class, 'download'])->name('downloads.file');
    Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->withoutMiddleware('web')->name('sitemap');
    Route::get('/content-media/{item}/{name}', ContentMediaController::class)
        ->whereNumber('item')->where('name', '[a-f0-9-]{36}\.(webp|pdf)')
        ->name('content.media');
});

Route::get('/robots.txt', [SeoController::class, 'robots'])->withoutMiddleware('web')->name('robots');

Route::prefix('admin')->name('admin.')->middleware('cache.headers:no_store;private')->group(function (): void {
    Route::middleware('guest:admin')->group(function (): void {
        Route::get('/login', [SessionController::class, 'create'])->name('login');
        Route::post('/login', [SessionController::class, 'store'])
            ->middleware('throttle:20,1,qma-admin-login')
            ->name('authenticate');
    });

    Route::middleware('auth:admin')->group(function (): void {
        Route::get('/', DashboardController::class)->middleware('can:access-admin')->name('dashboard');
        Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
        Route::prefix('content/{module}')->name('cms.')->middleware('can:access-admin')
            ->where(['module' => 'banners|news|albums|downloads', 'item' => '[0-9]+'])
            ->controller(ContentController::class)
            ->group(function (): void {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::post('/reorder', 'reorder')->name('reorder');
                Route::get('/{item}/edit', 'edit')->name('edit');
                Route::get('/{item}/preview', 'preview')->name('preview');
                Route::put('/{item}', 'update')->name('update');
                Route::delete('/{item}', 'trash')->name('trash');
                Route::post('/{item}/restore', 'restore')->name('restore');
            });
    });
});

Route::get('/{legacy}', [ResourceController::class, 'legacyArticle'])
    ->whereIn('legacy', array_column(config('qma_news'), 'legacy'));
