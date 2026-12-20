<x-layouts.app :title="__('Find your order')" :noindex="true">
    <x-page-header :title="__('Find your order')" :subtitle="__('Enter the order number and the email you used.')" :crumbs="[__('Store') => route('store'), __('Find your order') => null]" />
    <section class="mx-auto max-w-xl px-4 pb-4 sm:px-6">
        <form method="POST" action="{{ url('/orders/track') }}" class="space-y-5">
            @csrf
            <x-input name="number" :label="__('Order number')" required placeholder="SC-XXXXXXXX" />
            <x-input name="email" type="email" :label="__('Email')" required />
            <x-button type="submit">{{ __('Find order') }}</x-button>
        </form>
    </section>
</x-layouts.app>
