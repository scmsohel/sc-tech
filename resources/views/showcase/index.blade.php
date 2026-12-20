@php
    [$prefix, $plural, $singular, $intro] = $meta;
    $indexUrl = route($prefix.'.index');
@endphp
<x-layouts.app :title="__($plural)" :description="__($intro)">
    <x-page-header :title="__($plural)" :subtitle="__($intro)" :crumbs="[__($plural) => null]" />

    <section class="mx-auto max-w-7xl px-4 pb-4 sm:px-6 lg:px-8">
        <x-filter-chips :categories="$categories" :active="$activeCategory" :all-url="$indexUrl" />

        @if ($items->isEmpty())
            <div class="mt-10 rounded-card border border-dashed border-line bg-surface p-10 text-center text-muted">
                {{ __('Nothing here yet. Please check back soon.') }}
            </div>
        @else
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($items as $i => $item)
                    <x-showcase-card :item="$item" :delay="($i % 3) * 80" />
                @endforeach
            </div>
            <div class="mt-10">{{ $items->links() }}</div>
        @endif
    </section>
</x-layouts.app>
