@php
    $url = (blank($section?->button_url) || $section->button_url === '#') ? route('projects.index') : $section->button_url;
@endphp
@if ($featured->isNotEmpty())
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
        <x-section-heading :title="__($section?->heading ?: 'Featured Projects')" :subtitle="__($section ? $section->subheading : 'Explore some of our popular projects and services')">
            <x-slot:action>
                <x-button :href="$url" variant="secondary" size="sm">{{ __($section?->button_text ?: 'View All Projects') }} <x-ui-icon name="arrow-right" class="size-4" /></x-button>
            </x-slot:action>
        </x-section-heading>

        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($featured as $i => $item)
                <x-showcase-card :item="$item" :delay="$i * 80" />
            @endforeach

            <a href="{{ route('projects.index') }}" data-reveal style="--d: {{ $featured->count() * 80 }}ms"
               class="group flex flex-col justify-center rounded-card border border-dashed border-brand/50 bg-brand/5 p-6 transition hover:-translate-y-1 motion-reduce:transition-none">
                <span class="flex items-end justify-between">
                    <span class="grid size-12 place-items-center rounded-2xl bg-brand text-2xl font-bold text-white" aria-hidden="true">+</span>
                    <img src="{{ url('/assets/img/store-gift-box.png') }}" alt="" loading="lazy" class="img-fade -mb-2 -mr-2 h-24 w-auto">
                </span>
                <h3 class="mt-4 text-lg font-extrabold">{{ __('More Projects') }}</h3>
                <p class="mt-1 text-sm text-muted">{{ __('And many more exciting projects...') }}</p>
                <span class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-primary">{{ __('Explore') }} <x-ui-icon name="arrow-right" class="size-4 transition group-hover:translate-x-1" /></span>
            </a>
        </div>
    </section>
@endif
