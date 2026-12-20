@php
    $url = (blank($section?->button_url) || $section->button_url === '#') ? route('store') : $section->button_url;
@endphp
@if ($section)
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
        <div class="grid items-center gap-6 rounded-card border border-line bg-surface p-6 shadow-soft sm:grid-cols-2 sm:p-8" data-reveal>
            @if ($section->image_url)
                <img src="{{ $section->image_url }}" alt="" loading="lazy" class="mx-auto max-h-56 w-auto">
            @endif
            <div>
                @if ($section->eyebrow)<x-badge>{{ __($section->eyebrow) }}</x-badge>@endif
                <h2 class="mt-3 text-2xl font-extrabold">{{ $section->heading }}</h2>
                @if ($section->subheading)<p class="mt-2 text-muted">{{ $section->subheading }}</p>@endif
                @if ($section->button_text)
                    <x-button :href="$url" class="mt-5" size="sm">{{ $section->button_text }} <x-ui-icon name="arrow-right" class="size-4" /></x-button>
                @endif
            </div>
        </div>
    </section>
@endif
