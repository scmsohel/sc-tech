{{-- Needs a quote in "Extra text". Sits beside the call-to-action block when that one is shown too. --}}
@if ($section && filled($section->body))
    @php $cta = $blocks->has('cta'); @endphp
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
        <div @class(['grid gap-6', 'lg:grid-cols-2' => $cta])>
            <figure class="flex h-full flex-col justify-center rounded-card border border-line bg-surface p-6 shadow-soft sm:p-8" data-reveal>
                <p class="flex items-center gap-2 font-bold"><span class="grid size-8 place-items-center rounded-full bg-brand text-white"><x-ui-icon name="quote" class="size-4" /></span> {{ $section->heading }}</p>
                <blockquote class="mt-4 text-lg">&ldquo;{{ $section->body }}&rdquo;</blockquote>
                @if ($section->subheading)
                    <figcaption class="mt-5 flex items-center gap-3">
                        <span class="grid size-11 place-items-center rounded-full bg-brand/15 font-extrabold text-primary" aria-hidden="true">{{ mb_strtoupper(mb_substr($section->subheading, 0, 1)) }}</span>
                        <span class="font-semibold">{{ $section->subheading }}</span>
                    </figcaption>
                @endif
            </figure>

            @if ($cta)
                @include('home._cta-card', ['section' => $blocks->get('cta')])
            @endif
        </div>
    </section>
@endif
