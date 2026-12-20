<?php

namespace App\Http\Controllers\Site;

use App\Modules\Content\Models\Article;
use App\Modules\Content\Models\HomepageSection;
use App\Modules\Content\Models\ShowcaseItem;
use App\Modules\Store\Models\Product;
use App\Modules\Store\Support\Store;
use Illuminate\Contracts\View\View;
use Throwable;

class HomeController
{
    /** Blocks shown when the admin has not created any homepage blocks yet. */
    private const FALLBACK_BLOCKS = ['hero', 'featured_projects', 'latest_blog', 'cta'];

    public function __invoke(): View
    {
        $sections = HomepageSection::visible()->keyBy('key');

        // Order and visibility come from Admin > Homepage. With no blocks at all, use the built-in layout.
        $blocks = $sections->isEmpty()
            ? collect(self::FALLBACK_BLOCKS)->mapWithKeys(fn ($key) => [$key => null])
            : $sections;

        $data = ['blocks' => $blocks, 'stats' => [], 'featured' => collect(), 'articles' => collect(), 'storeProduct' => null];

        try {
            $data['featured'] = ShowcaseItem::query()->published()
                ->orderByDesc('is_featured')->ordered()->limit(3)->get();

            $data['articles'] = Article::query()->published()
                ->with('category')->latest('published_at')->limit(3)->get();

            if (Store::enabled()) {
                $data['storeProduct'] = Product::query()->published()->orderByDesc('is_featured')->ordered()->first();
            }

            $data['stats'] = [
                'projects' => ShowcaseItem::published()->ofType('project')->count(),
                'bots' => ShowcaseItem::published()->ofType('bot')->count(),
                'services' => ShowcaseItem::published()->ofType('service')->count(),
                'articles' => Article::published()->count(),
            ];
        } catch (Throwable) {
            // Tables missing (before the first migrate): show the page without content.
        }

        return view('home', $data);
    }
}
