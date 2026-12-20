<?php

namespace App\Http\Controllers\Site;

use App\Modules\Content\Models\Article;
use App\Modules\Content\Models\DocPage;
use App\Modules\Content\Models\ShowcaseItem;
use App\Modules\Store\Models\Product;
use App\Modules\Store\Support\Store;
use Illuminate\Http\Response;

class SeoController
{
    public function sitemap(): Response
    {
        $urls = collect([
            [route('home'), null],
            [route('projects.index'), null],
            [route('bots.index'), null],
            [route('services.index'), null],
            [route('blog.index'), null],
            [route('docs.index'), null],
            [route('contact'), null],
        ]);

        foreach (ShowcaseItem::published()->get(['type', 'slug', 'updated_at']) as $item) {
            $prefix = ShowcaseController::TYPES[$item->type][0] ?? null;
            if ($prefix) {
                $urls->push([route($prefix.'.show', $item->slug), $item->updated_at]);
            }
        }
        if (Store::enabled()) {
            $urls->push([route('store'), null]);
            foreach (Product::published()->get(['slug', 'updated_at']) as $product) {
                $urls->push([route('store.show', $product->slug), $product->updated_at]);
            }
        }
        foreach (Article::published()->get(['slug', 'updated_at']) as $article) {
            $urls->push([route('blog.show', $article->slug), $article->updated_at]);
        }
        foreach (DocPage::published()->get(['slug', 'updated_at']) as $page) {
            $urls->push([route('docs.show', $page->slug), $page->updated_at]);
        }

        return response()
            ->view('site.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        $text = "User-agent: *\nDisallow: /admin\nSitemap: ".route('sitemap')."\n";

        return response($text, 200, ['Content-Type' => 'text/plain']);
    }
}
