@php
    $url = (blank($section?->button_url) || $section->button_url === '#') ? route('contact') : $section->button_url;
@endphp
<div class="flex h-full flex-col items-start justify-between gap-6 rounded-card bg-linear-to-r from-brand to-accent p-8 text-white shadow-soft sm:flex-row sm:items-center" data-reveal>
    <div class="flex items-center gap-5">
        <span class="hidden size-16 shrink-0 place-items-center rounded-2xl bg-white/15 sm:grid" aria-hidden="true"><x-ui-icon name="rocket" class="size-9" /></span>
        <div>
            <h2 class="text-2xl font-extrabold">{{ $section?->heading ?: __('Ready to Start Your Next Project?') }}</h2>
            <p class="mt-1 text-white/85">{{ $section ? $section->subheading : __("Let's build something amazing together with SC Tech.") }}</p>
        </div>
    </div>
    <a href="{{ $url }}" class="inline-flex shrink-0 items-center gap-2 rounded-full bg-white px-7 py-3 text-sm font-bold text-[#161433] transition hover:-translate-y-0.5 motion-reduce:transition-none">{{ $section?->button_text ?: __('Get Started') }} <x-ui-icon name="arrow-right" class="size-4" /></a>
</div>
