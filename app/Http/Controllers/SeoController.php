<?php

namespace App\Http\Controllers;

use App\Enums\ContentKind;
use App\Services\ContentCatalogue;
use App\Services\SiteSeo;
use Illuminate\Http\Response;

final class SeoController
{
    public function robots(): Response
    {
        $policy = SiteSeo::indexable()
            ? "User-agent: *\nDisallow:\nSitemap: ".SiteSeo::url('sitemap')."\n"
            : "User-agent: *\nDisallow: /\n";

        return response($policy, headers: ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap(ContentCatalogue $content): Response
    {
        abort_unless(SiteSeo::indexable(), 404);

        $urls = collect(config('qma.navigation'))->map(fn (array $page) => [
            'location' => SiteSeo::url($page['route']),
        ]);
        foreach (array_slice(array_keys(config('qma_committee')), 1) as $term) {
            $urls->push(['location' => SiteSeo::url('leadership', ['term' => $term])]);
        }
        foreach ([['news.article', 'article', ContentKind::News], ['gallery.album', 'album', ContentKind::Album]] as [$route, $parameter, $kind]) {
            foreach ($content->records($kind)->orderBy('slug')->cursor() as $item) {
                $urls->push([
                    'location' => SiteSeo::url($route, [$parameter => $item->slug]),
                    'lastmod' => $item->updated_at?->toAtomString(),
                ]);
            }
        }

        return response()->view('seo.sitemap', compact('urls'), headers: ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
