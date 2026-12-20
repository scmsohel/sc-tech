<x-layouts.app :title="__('Page not found')" :noindex="true">
    <section class="mx-auto max-w-3xl px-4 py-24 text-center sm:px-6">
        <p class="text-6xl font-extrabold text-primary">404</p>
        <h1 class="mt-4 text-3xl font-extrabold">{{ __('Page not found') }}</h1>
        <p class="mt-2 text-muted">{{ __('The page you are looking for does not exist or has moved.') }}</p>
        <x-button :href="route('home')" class="mt-8">{{ __('Back to home') }}</x-button>
    </section>
</x-layouts.app>
