<x-layouts.app :title="__('Blog')" :description="__('Articles, tutorials and updates from SC Tech.')">
    <x-page-header :title="__('Blog & Updates')" :subtitle="__('Articles, tutorials and updates from SC Tech.')" :crumbs="[__('Blog') => null]" />

    <section class="mx-auto max-w-7xl px-4 pb-4 sm:px-6 lg:px-8">
        <x-filter-chips :categories="$categories" :active="$activeCategory" :all-url="route('blog.index')" />

        @if ($activeTag)
            <p class="mt-4 text-sm text-muted">{{ __('Tag') }}: <strong class="text-ink">#{{ $activeTag->name }}</strong> · <a class="text-primary underline" href="{{ route('blog.index') }}">{{ __('Clear') }}</a></p>
        @endif

        @if ($articles->isEmpty())
            <div class="mt-10 rounded-card border border-dashed border-line bg-surface p-10 text-center text-muted">{{ __('No articles yet. Please check back soon.') }}</div>
        @else
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($articles as $i => $article)<x-article-card :article="$article" :delay="($i % 3) * 80" />@endforeach
            </div>
            <div class="mt-10">{{ $articles->links() }}</div>
        @endif
    </section>
</x-layouts.app>
