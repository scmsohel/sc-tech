@php
    [$prefix, $plural, $singular] = $meta;
    $stateLabel = \App\Modules\Content\Models\ShowcaseItem::STATES[$item->state] ?? $item->state;
    $stateVariant = ['active' => 'success', 'beta' => 'brand'][$item->state] ?? 'muted';
    $seoImage = \App\Modules\Content\Support\MediaUrl::for($item->og_image) ?: $item->cover_url;
@endphp
<x-layouts.app
    :title="$item->seo_title ?: $item->title"
    :description="$item->seo_description ?: ($item->tagline ?: \App\Modules\Content\Support\RichText::plain($item->description))"
    :image="$seoImage">
    <x-page-header :title="$item->title" :subtitle="$item->tagline" :crumbs="[__($plural) => route($prefix.'.index'), $item->title => null]" />

    <article class="mx-auto max-w-7xl px-4 pb-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center gap-2">
            <x-badge>{{ __($singular) }}</x-badge>
            <x-badge :variant="$stateVariant">{{ __($stateLabel) }}</x-badge>
            @if ($item->category)<x-badge variant="muted">{{ $item->category->name }}</x-badge>@endif
        </div>

        <div class="mt-6 grid gap-10 lg:grid-cols-3">
            <div class="lg:col-span-2">
                @if ($item->cover_url)
                    <img src="{{ $item->cover_url }}" alt="{{ $item->title }}" class="w-full rounded-card border border-line object-cover shadow-soft" fetchpriority="high">
                @endif

                <div class="prose-sc mt-8">{{ \App\Modules\Content\Support\RichText::html($item->description) }}</div>

                @if (count($item->gallery_urls))
                    <h2 class="mt-12 text-2xl font-extrabold">{{ __('Gallery') }}</h2>
                    <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
                        @foreach ($item->gallery_urls as $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-2xl border border-line">
                                <img src="{{ $url }}" alt="" loading="lazy" class="aspect-[4/3] size-full object-cover transition hover:scale-105 motion-reduce:transition-none">
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <aside class="space-y-5 lg:sticky lg:top-24 lg:self-start">
                @if ($item->external_url && $item->state !== 'archived')
                    <x-button :href="$item->external_url" size="lg" class="w-full" target="_blank" rel="noopener">
                        {{ $item->external_label ?: __('Visit') }} <x-ui-icon name="external" class="size-4" />
                    </x-button>
                @endif

                @if (! empty($item->features))
                    <x-card :hover="false">
                        <h2 class="text-lg font-extrabold">{{ __('Features') }}</h2>
                        <ul class="mt-4 space-y-3">
                            @foreach ($item->features as $feature)
                                <li class="flex items-start gap-3"><x-ui-icon name="check" class="mt-0.5 size-5 shrink-0 text-success" /> <span>{{ $feature }}</span></li>
                            @endforeach
                        </ul>
                    </x-card>
                @endif

                @if ($item->tags->isNotEmpty())
                    <div class="flex flex-wrap gap-2">
                        @foreach ($item->tags as $tag)<x-badge variant="muted">#{{ $tag->name }}</x-badge>@endforeach
                    </div>
                @endif
            </aside>
        </div>

        @if ($articles->isNotEmpty())
            <section class="mt-16">
                <x-section-heading :title="__('Related articles')" />
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($articles as $i => $article)<x-article-card :article="$article" :delay="$i * 80" />@endforeach
                </div>
            </section>
        @endif

        @if ($related->isNotEmpty())
            <section class="mt-16">
                <x-section-heading :title="__('More').' '.__($plural)" />
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $i => $other)<x-showcase-card :item="$other" :delay="$i * 80" />@endforeach
                </div>
            </section>
        @endif
    </article>
</x-layouts.app>
