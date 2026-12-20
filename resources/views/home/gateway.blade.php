@php
    $points = collect(preg_split('/\R/', (string) $section?->body))->map(fn ($l) => trim($l))->filter()->values();
    if ($points->isEmpty()) {
        $points = collect(['Secure & Reliable', 'Multiple Payment Methods', 'Developer Friendly API', 'Real-time Verification', 'Detailed Reports']);
    }
    $url = (blank($section?->button_url) || $section->button_url === '#') ? route('contact') : $section->button_url;
@endphp
@if ($section)
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
        <div class="grid items-center gap-8 overflow-hidden rounded-card border border-line bg-linear-to-br from-brand/15 via-surface to-accent/10 p-6 shadow-soft sm:p-10 lg:grid-cols-[1fr_1.1fr_0.8fr]" data-reveal>
            <div>
                @if ($section->eyebrow)
                    <x-badge class="bg-brand text-white"><span aria-hidden="true">👑</span> {{ __($section->eyebrow) }}</x-badge>
                @endif
                <h2 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $section->heading }}</h2>
                @if ($section->subheading)<p class="mt-3 text-muted">{{ $section->subheading }}</p>@endif
                @if ($section->button_text)
                    <x-button :href="$url" class="mt-6">{{ $section->button_text }} <x-ui-icon name="arrow-right" class="size-4" /></x-button>
                @endif
            </div>

            <div class="flex justify-center">
                @if ($section->image_url)<img src="{{ $section->image_url }}" alt="" loading="lazy" class="img-fade max-h-72 w-auto">@endif
            </div>

            <ul class="space-y-3">
                @foreach ($points as $point)
                    <li class="flex items-center gap-3 font-semibold"><x-ui-icon name="check" class="size-5 shrink-0 text-success" /> {{ $point }}</li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
