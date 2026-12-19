@props(['title', 'subtitle' => null])

<div {{ $attributes->class('flex flex-wrap items-end justify-between gap-4') }}>
    <div>
        <h2 class="flex items-center gap-3 text-2xl font-extrabold tracking-tight sm:text-3xl">
            <span class="h-0.5 w-5 rounded bg-brand" aria-hidden="true"></span>
            {{ $title }}
        </h2>
        @if ($subtitle)
            <p class="mt-1 text-muted">{{ $subtitle }}</p>
        @endif
    </div>
    {{ $action ?? '' }}
</div>
