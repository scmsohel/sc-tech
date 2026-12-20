@props(['item', 'delay' => 0])
@php
    $prefix = \App\Http\Controllers\Site\ShowcaseController::TYPES[$item->type][0];
    $stateVariant = ['active' => 'success', 'beta' => 'brand'][$item->state] ?? 'muted';
    // Soft pastel tint per card, like the design.
    $tints = [
        'from-pink-100/80 via-surface to-surface dark:from-pink-500/15',
        'from-emerald-100/80 via-surface to-surface dark:from-emerald-500/15',
        'from-sky-100/80 via-surface to-surface dark:from-sky-500/15',
        'from-violet-100/80 via-surface to-surface dark:from-violet-500/15',
    ];
    $tint = $tints[$item->id % count($tints)];
@endphp
<a href="{{ route($prefix.'.show', $item->slug) }}" data-reveal style="--d: {{ $delay }}ms"
   class="group flex h-full flex-col overflow-hidden rounded-card border border-line bg-linear-to-br {{ $tint }} shadow-soft transition duration-200 hover:-translate-y-1 motion-reduce:transition-none motion-reduce:hover:transform-none">
    <div class="relative m-3 aspect-[16/10] overflow-hidden rounded-2xl bg-surface/60">
        @if ($item->cover_url)
            <img src="{{ $item->cover_url }}" alt="" loading="lazy" class="size-full object-cover transition duration-300 group-hover:scale-105 motion-reduce:transition-none">
        @else
            <span class="grid size-full place-items-center text-5xl font-extrabold text-primary/40" aria-hidden="true">{{ mb_substr($item->title, 0, 1) }}</span>
        @endif
        <x-badge :variant="$stateVariant" class="absolute right-2 top-2 bg-surface/90">
            <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>{{ __(\App\Modules\Content\Models\ShowcaseItem::STATES[$item->state] ?? $item->state) }}
        </x-badge>
    </div>
    <div class="flex flex-1 flex-col px-5 pb-5 pt-2">
        <h3 class="text-lg font-extrabold">{{ $item->title }}</h3>
        @if ($item->tagline)
            <p class="mt-1 flex-1 text-sm text-muted">{{ $item->tagline }}</p>
        @else
            <span class="flex-1"></span>
        @endif
        <span class="mt-4 flex items-center justify-between text-sm font-semibold text-primary">
            <span class="inline-flex items-center gap-1.5">{{ __('View Details') }} <x-ui-icon name="arrow-right" class="size-4" /></span>
            <span class="grid size-7 place-items-center rounded-full bg-brand/10 transition group-hover:bg-brand group-hover:text-white motion-reduce:transition-none"><x-ui-icon name="arrow-right" class="size-3.5" /></span>
        </span>
    </div>
</a>
