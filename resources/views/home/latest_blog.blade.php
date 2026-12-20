@php
    $url = (blank($section?->button_url) || $section->button_url === '#') ? route('blog.index') : $section->button_url;
    $storeSection = $blocks->get('store');
    $withStore = $blocks->has('store') && $storeSection !== null;
    $storeUrl = (blank($storeSection?->button_url) || $storeSection?->button_url === '#') ? route('store') : $storeSection?->button_url;
@endphp
@if ($articles->isNotEmpty())
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-3">
            <div @class(['lg:col-span-2' => $withStore, 'lg:col-span-3' => ! $withStore])>
                <x-section-heading :title="__($section?->heading ?: 'Latest Blog & Updates')">
                    <x-slot:action>
                        <a href="{{ $url }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary">{{ __($section?->button_text ?: 'View All Articles') }} <x-ui-icon name="arrow-right" class="size-4" /></a>
                    </x-slot:action>
                </x-section-heading>

                <div class="mt-6 grid gap-5 sm:grid-cols-2 md:grid-cols-3">
                    @foreach ($articles as $i => $article)
                        <x-article-card :article="$article" :delay="$i * 80" />
                    @endforeach
                </div>
            </div>

            @if ($withStore)
                <div>
                    <x-section-heading :title="__($storeSection->heading ?: 'Digital Store')">
                        <x-slot:action>
                            <a href="{{ $storeUrl }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary">{{ __($storeSection->button_text ?: 'View Store') }} <x-ui-icon name="arrow-right" class="size-4" /></a>
                        </x-slot:action>
                    </x-section-heading>
                    <div class="mt-6 h-[calc(100%-4rem)]">
                        <x-store-feature :section="$storeSection" :product="$storeProduct ?? null" />
                    </div>
                </div>
            @endif
        </div>
    </section>
@endif
