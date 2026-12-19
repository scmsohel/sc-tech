<x-layouts.app :title="__('Home')">
    {{-- Temporary hero. The full homepage (projects, gateway banner, blog, store...) is built in Phase 3. --}}
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute -right-24 -top-24 size-96 rounded-full bg-brand/20 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -left-24 top-40 size-80 rounded-full bg-accent/15 blur-3xl" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-7xl px-4 pb-16 pt-14 sm:px-6 sm:pt-20 lg:px-8 lg:pb-24 lg:pt-28">
            <x-badge>{{ __('Welcome to SC Tech') }}</x-badge>

            <h1 class="mt-6 text-4xl font-extrabold leading-[1.05] tracking-tight sm:text-6xl lg:text-7xl">
                {{ __('Build Smarter.') }}<br>
                <span class="bg-linear-to-r from-brand to-accent bg-clip-text text-transparent">{{ __('Grow Bigger.') }}</span>
            </h1>

            <p class="mt-6 max-w-xl text-lg text-muted">
                {{ __('Your all-in-one digital platform for Projects, Bots, Services, Digital Products and more. Explore our ecosystem and turn ideas into reality.') }}
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                <x-button href="#" size="lg">{{ __('Explore Our Projects') }}</x-button>
                <x-button href="#" size="lg" variant="secondary">{{ __('Watch Intro') }}</x-button>
            </div>
        </div>
    </section>
</x-layouts.app>
