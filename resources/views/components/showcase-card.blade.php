@props(['item', 'delay' => 0])
@php
    $prefix = \App\Http\Controllers\Site\ShowcaseController::TYPES[$item->type][0];
    $stateVariant = ['active' => 'success', 'beta' => 'brand'][$item->state] ?? 'muted';
@endphp
<a href="{{ route($prefix.'.show', $item->slug) }}" data-reveal style="--d: {{ $delay }}ms"
   class="group flex h-full flex-col overflow-hidden rounded-card border border-line bg-surface shadow-soft transition duration-200 hover:-translate-y-1 motion-reduce:transition-none motion-reduce:hover:transform-none">
    <div class="relative aspect-[16/10] overflow-hidden bg-linear-to-br from-brand/15 to-accent/10">
        @if ($item->cover_url)
            <img src="{{ $item->cover_url }}" alt="" loading="lazy" class="size-full object-cover transition duration-300 group-hover:scale-105 motion-reduce:transition-none">
        @else
            <span class="grid size-full place-items-center text-5xl font-extrabold text-primary/40" aria-hidden="true">{{ mb_substr($item->title, 0, 1) }}</span>
        @endif
        <x-badge :variant="$stateVariant" class="absolute right-3 top-3 bg-surface/90">{{ __(\App\Modules\Content\Models\ShowcaseItem::STATES[$item->state] ?? $item->state) }}</x-badge>
    </div>
    <div class="flex flex-1 flex-col p-5">
        <h3 class="text-lg font-extrabold">{{ $item->title }}</h3>
        @if ($item->tagline)
            <p class="mt-1 flex-1 text-sm text-muted">{{ $item->tagline }}</p>
        @endif
        <span class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-primary">
            {{ __('View Details') }} <x-ui-icon name="arrow-right" class="size-4 transition group-hover:translate-x-1 motion-reduce:transition-none" />
        </span>
    </div>
</a>
