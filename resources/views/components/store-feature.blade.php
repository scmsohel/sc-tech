@props(['section', 'product' => null])
@php
    $url = (blank($section?->button_url) || $section->button_url === '#') ? route('store') : $section->button_url;
    $image = $product?->cover_url ?: $section?->image_url;
@endphp
<div data-store-feature class="grid h-full items-center gap-4 rounded-card border border-line bg-linear-to-br from-violet-100/70 via-surface to-surface p-5 shadow-soft dark:from-violet-500/15 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2" data-reveal>
    @if ($image)
        <img src="{{ $image }}" alt="" loading="lazy" class="img-fade mx-auto max-h-48 w-auto">
    @endif
    <div>
        @if ($section?->eyebrow)<x-badge class="bg-brand text-white"><span aria-hidden="true">💎</span> {{ __($section->eyebrow) }}</x-badge>@endif
        <h3 class="mt-3 text-xl font-extrabold leading-snug">{{ $product?->title ?: $section?->heading }}</h3>
        @if ($product)
            @if ($product->tagline)<p class="mt-1 text-sm text-muted">{{ $product->tagline }}</p>@endif
            <p class="mt-3 flex items-baseline gap-2"><span class="text-2xl font-extrabold">{{ $product->price_label }}</span>@if ($product->compare_price_label)<span class="text-sm text-muted line-through">{{ $product->compare_price_label }}</span>@endif</p>
            <x-button :href="route('store.show', $product->slug)" class="mt-4" size="sm">{{ __('Buy Now') }} <x-ui-icon name="arrow-right" class="size-4" /></x-button>
        @else
            @if ($section?->subheading)<p class="mt-1 text-sm text-muted">{{ $section->subheading }}</p>@endif
            @if ($section?->button_text)
                <x-button :href="$url" class="mt-4" size="sm">{{ $section->button_text }} <x-ui-icon name="arrow-right" class="size-4" /></x-button>
            @endif
        @endif
    </div>
</div>
