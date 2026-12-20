@props(['title', 'subtitle' => null, 'crumbs' => []])
<section class="relative overflow-hidden">
    <div class="pointer-events-none absolute -right-24 -top-24 size-80 rounded-full bg-brand/15 blur-3xl" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 pb-8 pt-10 sm:px-6 sm:pt-14 lg:px-8">
        @if (count($crumbs))
            <nav aria-label="{{ __('Breadcrumb') }}" class="mb-4 text-sm text-muted">
                <ol class="flex flex-wrap items-center gap-2">
                    <li><a href="{{ route('home') }}" class="hover:text-primary">{{ __('Home') }}</a></li>
                    @foreach ($crumbs as $label => $url)
                        <li aria-hidden="true">/</li>
                        <li>@if ($url)<a href="{{ $url }}" class="hover:text-primary">{{ $label }}</a>@else<span class="text-ink">{{ $label }}</span>@endif</li>
                    @endforeach
                </ol>
            </nav>
        @endif
        <h1 class="text-3xl font-extrabold tracking-tight sm:text-5xl">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-3 max-w-2xl text-lg text-muted">{{ $subtitle }}</p>
        @endif
    </div>
</section>
