@php
    $url = (blank($section?->button_url) || $section->button_url === '#') ? route('blog.index') : $section->button_url;
@endphp
@if ($articles->isNotEmpty())
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
        <x-section-heading :title="__($section?->heading ?: 'Latest Blog & Updates')">
            <x-slot:action>
                <x-button :href="$url" variant="secondary" size="sm">{{ __($section?->button_text ?: 'View All Articles') }} <x-ui-icon name="arrow-right" class="size-4" /></x-button>
            </x-slot:action>
        </x-section-heading>

        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($articles as $i => $article)
                <x-article-card :article="$article" :delay="$i * 80" />
            @endforeach
        </div>
    </section>
@endif
