@php
    $seoImage = \App\Modules\Content\Support\MediaUrl::for($product->og_image) ?: $product->cover_url;
    $kindNote = match ($product->kind) {
        'license' => __('You get a licence key after payment.'),
        'subscription' => __('You get a licence key valid for :days days.', ['days' => $product->billing_days]),
        default => __('You get the download links after payment.'),
    };
@endphp
<x-layouts.app :title="$product->seo_title ?: $product->title" :description="$product->seo_description ?: ($product->tagline ?: \App\Modules\Content\Support\RichText::plain($product->description))" :image="$seoImage">
    <x-page-header :title="$product->title" :subtitle="$product->tagline" :crumbs="[__('Store') => route('store'), $product->title => null]" />

    <article class="mx-auto max-w-7xl px-4 pb-4 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-3">
            <div class="lg:col-span-2">
                @if ($product->cover_url)
                    <img src="{{ $product->cover_url }}" alt="{{ $product->title }}" class="w-full rounded-card border border-line object-cover shadow-soft" fetchpriority="high">
                @endif
                <div class="prose-sc mt-8">{{ \App\Modules\Content\Support\RichText::html($product->description) }}</div>
            </div>

            <aside class="lg:sticky lg:top-24 lg:self-start">
                <x-card :hover="false">
                    <p class="flex items-baseline gap-3">
                        <span class="text-3xl font-extrabold">{{ $product->price_label }}</span>
                        @if ($product->compare_price_label)<span class="text-muted line-through">{{ $product->compare_price_label }}</span>@endif
                    </p>
                    <p class="mt-3 text-sm text-muted">{{ $kindNote }}</p>
                    <x-button :href="route('store.checkout', $product->slug)" size="lg" class="mt-5 w-full">{{ $product->price > 0 ? __('Buy Now') : __('Get it free') }} <x-ui-icon name="arrow-right" class="size-4" /></x-button>
                    <p class="mt-4 text-xs text-muted">{{ __('No account needed. You get a private link to your order.') }}</p>
                </x-card>
            </aside>
        </div>

        @if ($related->isNotEmpty())
            <section class="mt-16">
                <x-section-heading :title="__('More products')" />
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $i => $other)<x-product-card :product="$other" :delay="$i * 80" />@endforeach
                </div>
            </section>
        @endif
    </article>
</x-layouts.app>
