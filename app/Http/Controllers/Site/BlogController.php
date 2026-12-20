<?php

namespace App\Http\Controllers\Site;

use App\Modules\Content\Models\Article;
use App\Modules\Content\Models\Category;
use App\Modules\Content\Models\Tag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class BlogController
{
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->where('type', 'article')
            ->whereIn('id', Article::published()->whereNotNull('category_id')->select('category_id'))
            ->orderBy('name')->get();

        $category = $categories->firstWhere('slug', $request->query('category'));
        $tag = $request->filled('tag') ? Tag::where('slug', $request->query('tag'))->first() : null;

        $articles = Article::query()->published()->with('category')
            ->when($category, fn ($q) => $q->where('category_id', $category->id))
            ->when($tag, fn ($q) => $q->whereHas('tags', fn ($t) => $t->whereKey($tag->getKey())))
            ->latest('published_at')
            ->paginate(9)->withQueryString();

        return view('blog.index', [
            'articles' => $articles,
            'categories' => $categories,
            'activeCategory' => $category,
            'activeTag' => $tag,
        ]);
    }

    public function show(string $slug): View
    {
        $article = Article::query()->published()
            ->where('slug', $slug)->with(['category', 'tags', 'author'])->firstOrFail();

        $projects = $article->showcaseItems()->published()->ordered()->limit(3)->get();

        $more = Article::query()->published()->whereKeyNot($article->getKey())
            ->with('category')->latest('published_at')->limit(3)->get();

        return view('blog.show', compact('article', 'projects', 'more'));
    }
}
