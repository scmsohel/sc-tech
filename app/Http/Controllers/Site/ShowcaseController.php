<?php

namespace App\Http\Controllers\Site;

use App\Modules\Content\Models\Category;
use App\Modules\Content\Models\ShowcaseItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/** Public lists and detail pages for projects, bots and services (one controller, three URL prefixes). */
class ShowcaseController
{
    /** type => [route prefix, plural title, singular, intro text] */
    public const TYPES = [
        'project' => ['projects', 'Projects', 'Project', 'Things we have built and run.'],
        'bot' => ['bots', 'Bots & Automation', 'Bot', 'Bots and automation that save time.'],
        'service' => ['services', 'Services', 'Service', 'Digital solutions we offer.'],
    ];

    public function index(Request $request, string $type): View
    {
        abort_unless(isset(self::TYPES[$type]), 404);

        $base = ShowcaseItem::query()->published()->ofType($type);

        $categories = Category::query()
            ->where('type', 'showcase')
            ->whereIn('id', (clone $base)->whereNotNull('category_id')->select('category_id'))
            ->orderBy('name')->get();

        $active = $categories->firstWhere('slug', $request->query('category'));

        $items = $base
            ->when($active, fn ($q) => $q->where('category_id', $active->id))
            ->orderByDesc('is_featured')->ordered()
            ->paginate(12)->withQueryString();

        return view('showcase.index', [
            'type' => $type,
            'meta' => self::TYPES[$type],
            'items' => $items,
            'categories' => $categories,
            'activeCategory' => $active,
        ]);
    }

    public function show(string $type, string $slug): View
    {
        abort_unless(isset(self::TYPES[$type]), 404);

        $item = ShowcaseItem::query()->published()->ofType($type)
            ->where('slug', $slug)->with(['category', 'tags'])->firstOrFail();

        $articles = $item->articles()->published()->latest('published_at')->limit(3)->get();

        $related = ShowcaseItem::query()->published()->ofType($type)
            ->whereKeyNot($item->getKey())->orderByDesc('is_featured')->ordered()->limit(3)->get();

        return view('showcase.show', [
            'type' => $type,
            'meta' => self::TYPES[$type],
            'item' => $item,
            'articles' => $articles,
            'related' => $related,
        ]);
    }
}
