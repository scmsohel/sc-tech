<x-layouts.app :title="__('Checkout').' - '.$product->title" :noindex="true">
    <x-page-header :title="__('Checkout')" :crumbs="[__('Store') => route('store'), $product->title => route('store.show', $product->slug), __('Checkout') => null]" />

    <section class="mx-auto max-w-3xl px-4 pb-4 sm:px-6 lg:px-8">
        <x-card :hover="false" class="mb-6 flex items-center justify-between gap-4">
            <span class="font-bold">{{ $product->title }}</span>
            <span class="text-xl font-extrabold">{{ $product->price_label }}</span>
        </x-card>

        @if ($product->price > 0 && empty($methods))
            <div class="rounded-card border border-dashed border-line bg-surface p-8 text-center text-muted">
                {{ __('Payment methods are not set up yet. Please contact us to buy this product.') }}
                <div class="mt-4"><x-button :href="route('contact')" variant="secondary">{{ __('Contact') }}</x-button></div>
            </div>
        @else
            <form method="POST" action="{{ route('store.order', $product->slug) }}" class="space-y-5">
                @csrf
                <x-input name="name" :label="__('Your name')" required autocomplete="name" />
                <x-input name="email" type="email" :label="__('Email')" required autocomplete="email" :hint="__('We use it to find your order if you lose the link.')" />
                <x-input name="phone" type="tel" :label="__('Phone (optional)')" autocomplete="tel" />

                @if ($product->price > 0)
                    <fieldset>
                        <legend class="text-sm font-semibold">{{ __('Pay with') }} <span class="text-primary" aria-hidden="true">*</span></legend>
                        <div class="mt-2 flex flex-wrap gap-3">
                            @foreach ($methods as $key => $label)
                                <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-line bg-surface px-4 py-3 font-semibold has-checked:border-brand has-checked:bg-brand/10">
                                    <input type="radio" name="payment_method" value="{{ $key }}" required @checked(old('payment_method', array_key_first($methods)) === $key) class="accent-[var(--sc-brand)]">
                                    {{ $label }}
                                </label>
                            @endforeach
                        </div>
                        @error('payment_method')<p class="mt-1 text-sm font-semibold text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                        <p class="mt-2 text-xs text-muted">{{ __('You will send the money yourself on the next page, then enter the Transaction ID.') }}</p>
                    </fieldset>
                @endif

                <x-button type="submit" size="lg" class="w-full sm:w-auto">{{ $product->price > 0 ? __('Place order') : __('Get it free') }} <x-ui-icon name="arrow-right" class="size-4" /></x-button>
            </form>
        @endif
    </section>
</x-layouts.app>
