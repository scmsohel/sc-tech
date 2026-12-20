<x-layouts.app :title="__('Digital Store')" :description="__('Scripts, tools and digital products from SC Tech.')">
    <x-page-header :title="__('Digital Store')" :subtitle="__('Scripts, tools and digital products from SC Tech.')" :crumbs="[__('Store') => null]">
    </x-page-header>

    <section class="mx-auto max-w-7xl px-4 pb-4 sm:px-6 lg:px-8">
        <p class="mb-6 text-sm text-muted">{{ __('Already bought something?') }} <a href="{{ route('orders.track') }}" class="font-semibold text-primary underline">{{ __('Find your order') }}</a></p>

        @if ($products->isEmpty())
            <div class="rounded-card border border-dashed border-line bg-surface p-10 text-center text-muted">{{ __('No products yet. Please check back soon.') }}</div>
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($products as $i => $product)<x-product-card :product="$product" :delay="($i % 3) * 80" />@endforeach
            </div>
            <div class="mt-10">{{ $products->links() }}</div>
        @endif
    </section>
</x-layouts.app>
