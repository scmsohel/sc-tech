@php
    $url = (blank($section?->button_url) || $section->button_url === '#') ? route('contact') : $section->button_url;
@endphp
<section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
    <div class="flex flex-col items-start justify-between gap-6 rounded-card bg-linear-to-r from-brand to-accent p-8 text-white shadow-soft sm:flex-row sm:items-center sm:p-10" data-reveal>
        <div>
            <h2 class="text-2xl font-extrabold sm:text-3xl">{{ $section?->heading ?: __('Ready to Start Your Next Project?') }}</h2>
            <p class="mt-2 text-white/85">{{ $section ? $section->subheading : __("Let's build something amazing together with SC Tech.") }}</p>
        </div>
        <a href="{{ $url }}" class="inline-flex shrink-0 items-center gap-2 rounded-full bg-white px-7 py-3 text-sm font-bold text-[#161433] transition hover:-translate-y-0.5 motion-reduce:transition-none">{{ $section?->button_text ?: __('Get Started') }} <x-ui-icon name="arrow-right" class="size-4" /></a>
    </div>
</section>
