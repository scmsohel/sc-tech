@php
    $items = collect(config('sctech.nav'))->map(fn ($item) => [
        'label' => $item['label'],
        'href' => isset($item['route']) ? route($item['route']) : ($item['href'] ?? '#'),
        'active' => isset($item['route']) && request()->routeIs(\Illuminate\Support\Str::before($item['route'], '.'), \Illuminate\Support\Str::before($item['route'], '.').'.*'),
    ]);
@endphp

<header x-data="{ open: false, scrolled: false }" @keydown.escape.window="open = false" @scroll.window.passive="scrolled = window.scrollY > 8" :class="scrolled && 'header-scrolled'" class="sticky top-0 z-40 border-b border-line/60 bg-page/85 backdrop-blur-md transition-shadow duration-300">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" aria-label="SC Tech">
            <x-logo />
        </a>

        {{-- Desktop menu --}}
        <nav class="hidden items-center gap-1 lg:flex" aria-label="{{ __('Main menu') }}">
            @foreach ($items as $item)
                <a
                    href="{{ $item['href'] }}"
                    @if ($item['active']) aria-current="page" @endif
                    @class([
                        'rounded-full px-4 py-2 text-sm font-semibold transition',
                        'bg-brand text-white' => $item['active'],
                        'text-ink hover:bg-brand/10 hover:text-primary' => ! $item['active'],
                    ])
                >{{ __($item['label']) }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            <x-theme-toggle />
            <x-button :href="route('contact')" size="sm" class="hidden sm:inline-flex">{{ __('Get Started') }}</x-button>

            {{-- Mobile menu button --}}
            <button
                type="button"
                @click="open = ! open"
                :aria-expanded="open"
                aria-controls="mobile-menu"
                aria-label="{{ __('Open menu') }}"
                class="grid size-10 place-items-center rounded-full border border-line bg-surface text-ink lg:hidden"
            >
                <svg x-show="! open" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="size-5" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="open" x-cloak xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="size-5" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div id="mobile-menu" x-show="open" x-cloak x-transition.opacity class="border-t border-line bg-page lg:hidden">
        <nav class="mx-auto flex max-w-7xl flex-col gap-1 px-4 py-4 sm:px-6" aria-label="{{ __('Mobile menu') }}">
            @foreach ($items as $item)
                <a
                    href="{{ $item['href'] }}"
                    @click="open = false"
                    @if ($item['active']) aria-current="page" @endif
                    @class([
                        'rounded-xl px-4 py-3 text-base font-semibold',
                        'bg-brand text-white' => $item['active'],
                        'text-ink hover:bg-brand/10' => ! $item['active'],
                    ])
                >{{ __($item['label']) }}</a>
            @endforeach
            <x-button :href="route('contact')" class="mt-2 sm:hidden">{{ __('Get Started') }}</x-button>
        </nav>
    </div>
</header>
