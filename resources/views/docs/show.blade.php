<x-layouts.app :title="$page->seo_title ?: $page->title" :description="$page->seo_description ?: ($page->summary ?: \App\Modules\Content\Support\RichText::plain($page->body))">
    <x-page-header :title="$page->title" :subtitle="$page->summary" :crumbs="array_filter([
        __('Docs') => route('docs.index'),
        $page->parent?->title => $page->parent ? route('docs.show', $page->parent->slug) : null,
        $page->title => null,
    ], fn ($v, $k) => filled($k), ARRAY_FILTER_USE_BOTH)" />

    <div class="mx-auto grid max-w-7xl gap-8 px-4 pb-4 sm:px-6 lg:grid-cols-4 lg:px-8">
        <aside class="lg:col-span-1">
            {{-- Phones: the menu is folded away; desktop: always visible. --}}
            <details class="rounded-card border border-line bg-surface p-4 lg:hidden">
                <summary class="cursor-pointer text-sm font-bold">{{ __('Documentation menu') }}</summary>
                <div class="mt-3">@include('docs._menu', ['tree' => $tree, 'current' => $page])</div>
            </details>
            <div class="hidden lg:sticky lg:top-24 lg:block">@include('docs._menu', ['tree' => $tree, 'current' => $page])</div>
        </aside>

        <article class="min-w-0 lg:col-span-3">
            <div class="prose-sc">{{ \App\Modules\Content\Support\RichText::html($page->body) }}</div>

            @if ($children->isNotEmpty())
                <h2 class="mt-12 text-xl font-extrabold">{{ __('In this section') }}</h2>
                <ul class="mt-4 grid gap-3 sm:grid-cols-2">
                    @foreach ($children as $child)
                        <li><a href="{{ route('docs.show', $child->slug) }}" class="block rounded-2xl border border-line bg-surface p-4 font-semibold transition hover:border-brand">{{ $child->title }}</a></li>
                    @endforeach
                </ul>
            @endif
        </article>
    </div>
</x-layouts.app>
