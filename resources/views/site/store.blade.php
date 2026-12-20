<x-layouts.app :title="__('Store')" :description="__('The SC Tech digital store is coming soon.')">
    <x-page-header :title="__('Digital Store')" :crumbs="[__('Store') => null]" />
    <section class="mx-auto max-w-3xl px-4 pb-4 sm:px-6 lg:px-8">
        <div class="rounded-card border border-dashed border-line bg-surface p-10 text-center">
            <x-badge>{{ __('Coming soon') }}</x-badge>
            <p class="mt-4 text-lg text-muted">{{ __('Scripts, tools and digital products will be available here soon.') }}</p>
            <x-button :href="route('projects.index')" class="mt-6" variant="secondary">{{ __('Explore Our Projects') }}</x-button>
        </div>
    </section>
</x-layouts.app>
