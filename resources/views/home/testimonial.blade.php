@if ($section && filled($section->body))
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
        <figure class="rounded-card border border-line bg-surface p-6 shadow-soft sm:p-8" data-reveal>
            <p class="text-sm font-bold text-primary">{{ $section->heading }}</p>
            <blockquote class="mt-3 text-lg">&ldquo;{{ $section->body }}&rdquo;</blockquote>
            @if ($section->subheading)<figcaption class="mt-4 font-semibold">{{ $section->subheading }}</figcaption>@endif
        </figure>
    </section>
@endif
