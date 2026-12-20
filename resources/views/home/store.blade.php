@php
    $url = (blank($section?->button_url) || $section->button_url === '#') ? route('store') : $section->button_url;
    $p = $storeProduct ?? null;
    $image = $p?->cover_url ?: $section?->image_url;
@endphp
@if ($section)
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
        <div class="grid items-center gap-6 rounded-card border border-line bg-surface p-6 shadow-soft sm:grid-cols-2 sm:p-8" data-reveal>
            @if ($image)
                <img src="{{ $image }}" alt="" loading="lazy" class="mx-auto max-h-56 w-auto rounded-2xl">
            @endif
            <div>
                @if ($section->eyebrow)<x-badge>{{ __($section->eyebrow) }}</x-badge>@endif
                <h2 class="mt-3 text-2xl font-extrabold">{{ $p?->title ?: $section->heading }}</h2>
                @if ($p)
                    <p class="mt-2 text-muted">{{ $p->tagline }}</p>
                    <p class="mt-3 flex items-baseline gap-2"><span class="text-2xl font-extrabold">{{ $p->price_label }}</span>@if ($p->compare_price_label)<span class="text-muted line-through">{{ $p->compare_price_label }}</span>@endif</p>
                    <x-button :href="route('store.show', $p->slug)" class="mt-5" size="sm">{{ __('Buy Now') }} <x-ui-icon name="arrow-right" class="size-4" /></x-button>
                @else
                    @if ($section->subheading)<p class="mt-2 text-muted">{{ $section->subheading }}</p>@endif
                    @if ($section->button_text)
                        <x-button :href="$url" class="mt-5" size="sm">{{ $section->button_text }} <x-ui-icon name="arrow-right" class="size-4" /></x-button>
                    @endif
                @endif
            </div>
        </div>
    </section>
@endif
