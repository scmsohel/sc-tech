<?php

namespace App\Http\Controllers\Site;

use App\Modules\Content\Models\DocPage;
use Illuminate\Contracts\View\View;

class DocsController
{
    /** Published top-level pages with their published sub-pages (two levels in the menu). */
    private function tree()
    {
        return DocPage::query()->published()->whereNull('parent_id')
            ->with(['children' => fn ($q) => $q->published()])
            ->orderBy('sort_order')->orderBy('title')->get();
    }

    public function index(): View
    {
        return view('docs.index', ['tree' => $this->tree()]);
    }

    public function show(string $slug): View
    {
        $page = DocPage::query()->published()->where('slug', $slug)->with('parent')->firstOrFail();

        $children = $page->children()->published()->get();

        return view('docs.show', ['page' => $page, 'children' => $children, 'tree' => $this->tree()]);
    }
}
