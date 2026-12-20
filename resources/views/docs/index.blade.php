<x-layouts.app :title="__('Documentation')" :description="__('Guides and documentation for SC Tech projects, bots and services.')">
    <x-page-header :title="__('Documentation')" :subtitle="__('Guides and documentation for SC Tech projects, bots and services.')" :crumbs="[__('Docs') => null]" />

    <section class="mx-auto max-w-7xl px-4 pb-4 sm:px-6 lg:px-8">
        @if ($tree->isEmpty())
            <div class="rounded-card border border-dashed border-line bg-surface p-10 text-center text-muted">{{ __('Documentation is coming soon.') }}</div>
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($tree as $i => $root)
                    <a href="{{ route('docs.show', $root->slug) }}" data-reveal style="--d: {{ ($i % 3) * 80 }}ms"
                       class="group rounded-card border border-line bg-surface p-6 shadow-soft transition hover:-translate-y-1 motion-reduce:transition-none">
                        <span class="grid size-10 place-items-center rounded-xl bg-brand/10 text-primary"><x-ui-icon name="doc" /></span>
                        <h2 class="mt-4 text-lg font-extrabold">{{ $root->title }}</h2>
                        @if ($root->summary)<p class="mt-1 text-sm text-muted">{{ \Illuminate\Support\Str::limit($root->summary, 120) }}</p>@endif
                        @if ($root->children->isNotEmpty())<p class="mt-3 text-xs font-semibold text-primary">{{ $root->children->count() }} {{ __('pages inside') }}</p>@endif
                    </a>
                @endforeach
            </div>
        @endif
    </section>
</x-layouts.app>
