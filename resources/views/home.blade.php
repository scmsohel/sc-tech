@php
    // Hero texts come from Admin > Homepage. If the block does not exist yet, the built-in text is used.
    $hero = \App\Modules\Content\Models\HomepageSection::lookup('hero');
    $showHero = $hero === null || $hero->is_enabled;

    $headingLines = preg_split('/\R/', trim($hero?->heading ?: "Build Smarter.\nGrow Bigger."), 2);
    $eyebrow = $hero?->eyebrow ?? 'Welcome to SC Tech';
    $subheading = $hero?->subheading ?? 'Your all-in-one digital platform for Projects, Bots, Services, Digital Products and more. Explore our ecosystem and turn ideas into reality.';
    $primaryText = $hero ? $hero->button_text : 'Explore Our Projects';
    $secondaryText = $hero ? $hero->secondary_button_text : 'Watch Intro';
@endphp

<x-layouts.app :title="__('Home')">
    {{-- Temporary hero. The full homepage (projects, gateway banner, blog, store...) is built in Phase 3. --}}
    @if ($showHero)
        <section class="relative overflow-hidden">
            <div class="pointer-events-none absolute -right-24 -top-24 size-96 rounded-full bg-brand/20 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -left-24 top-40 size-80 rounded-full bg-accent/15 blur-3xl" aria-hidden="true"></div>

            <div class="relative mx-auto max-w-7xl px-4 pb-16 pt-14 sm:px-6 sm:pt-20 lg:px-8 lg:pb-24 lg:pt-28">
                @if ($eyebrow)
                    <x-badge>{{ __($eyebrow) }}</x-badge>
                @endif

                <h1 class="mt-6 text-4xl font-extrabold leading-[1.05] tracking-tight sm:text-6xl lg:text-7xl">
                    {{ $headingLines[0] }}
                    @if (! empty($headingLines[1]))
                        <br>
                        <span class="bg-linear-to-r from-brand to-accent bg-clip-text text-transparent">{{ $headingLines[1] }}</span>
                    @endif
                </h1>

                @if ($subheading)
                    <p class="mt-6 max-w-xl text-lg text-muted">{{ $subheading }}</p>
                @endif

                <div class="mt-8 flex flex-wrap gap-3">
                    @if ($primaryText)
                        <x-button :href="$hero?->button_url ?: '#'" size="lg">{{ $primaryText }}</x-button>
                    @endif
                    @if ($secondaryText)
                        <x-button :href="$hero?->secondary_button_url ?: '#'" size="lg" variant="secondary">{{ $secondaryText }}</x-button>
                    @endif
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
