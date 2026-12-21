@php
    $headingLines = preg_split('/\R/', trim($section?->heading ?: "Build Smarter.\nGrow Bigger."), 2);
    $eyebrow = $section ? $section->eyebrow : 'Welcome to SC Tech';
    $subheading = $section ? $section->subheading : 'Your all-in-one digital platform for Projects, Bots, Services, Digital Products and more. Explore our ecosystem and turn ideas into reality.';
    $primaryText = $section ? $section->button_text : 'Explore Our Projects';
    $primaryUrl = (blank($section?->button_url) || $section->button_url === '#') ? route('projects.index') : $section->button_url;
    $secondaryText = $section?->secondary_button_text;
    $secondaryUrl = $section?->secondary_button_url;
    $showSecondary = filled($secondaryText) && filled($secondaryUrl) && $secondaryUrl !== '#';
    $image = $section?->image_url ?? url('/assets/img/sc-tech-hero-laptop.png');
@endphp
<section class="relative overflow-x-clip">
    <div class="pointer-events-none absolute -right-24 -top-24 size-96 rounded-full bg-brand/20 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -left-24 top-40 size-80 rounded-full bg-accent/15 blur-3xl" aria-hidden="true"></div>

    <div class="relative mx-auto grid max-w-7xl items-center gap-8 px-4 pb-8 pt-10 sm:px-6 sm:pt-10 lg:grid-cols-2 lg:px-8 lg:pb-10 lg:pt-16">
        <div>
            @if ($eyebrow)
                <span class="inline-flex items-center gap-2 rounded-full border border-line bg-surface px-4 py-2 text-sm font-bold shadow-soft">
                    <span aria-hidden="true">🚀</span> {{ __($eyebrow) }} <span aria-hidden="true">🚀</span>
                </span>
            @endif

            <h1 class="mt-6 text-5xl font-extrabold leading-[1.02] tracking-tight sm:text-6xl lg:text-6xl">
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
                    <x-button :href="$primaryUrl" size="lg">{{ $primaryText }} <x-ui-icon name="arrow-right" class="size-4" /></x-button>
                @endif
                @if ($showSecondary)
                    <x-button :href="$secondaryUrl" size="lg" variant="secondary"><x-ui-icon name="play" class="size-4" /> {{ $secondaryText }}</x-button>
                @endif
            </div>
        </div>

        @if ($image)
            <div class="mx-auto w-full max-w-xl lg:max-w-none">
                <img src="{{ $image }}" alt="" class="float-slow img-fade h-auto w-full" fetchpriority="high">
            </div>
        @endif
    </div>
</section>
