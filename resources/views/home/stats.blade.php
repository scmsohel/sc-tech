@php
    // Real numbers from the database. A number is hidden while it is zero.
    $labels = ['projects' => ['Project', 'Projects'], 'bots' => ['Bot', 'Bots'], 'services' => ['Service', 'Services'], 'articles' => ['Article', 'Articles']];
    $shown = collect($stats ?? [])->filter(fn ($n) => $n > 0);
    $strip = [
        ['Projects', 'Our Works', 'projects.index', 'folder'],
        ['Bots & Automation', 'Telegram & AI Bots', 'bots.index', 'bot'],
        ['Services', 'Digital Solutions', 'services.index', 'cog'],
        ['Digital Store', 'Products & Shop', 'store', 'cart'],
        ['Blog', 'Articles & Tips', 'blog.index', 'doc'],
    ];
@endphp
<section class="mx-auto max-w-7xl px-4 pb-4 sm:px-6 lg:px-8">
    @if ($shown->isNotEmpty())
        <dl class="mb-8 flex flex-wrap gap-x-10 gap-y-4" data-reveal>
            @foreach ($shown as $key => $count)
                <div>
                    <dt class="sr-only">{{ __($labels[$key][1]) }}</dt>
                    <dd class="text-2xl font-extrabold">{{ $count }} <span class="text-base font-semibold text-muted">{{ __($labels[$key][$count === 1 ? 0 : 1]) }}</span></dd>
                </div>
            @endforeach
        </dl>
    @endif

    <nav aria-label="{{ __('Sections') }}" class="grid grid-cols-2 gap-3 rounded-card border border-line bg-surface p-3 shadow-soft sm:grid-cols-3 lg:grid-cols-5" data-reveal>
        @foreach ($strip as [$name, $hint, $route, $icon])
            <a href="{{ route($route) }}" class="flex items-center gap-3 rounded-2xl px-3 py-3 transition hover:bg-brand/10">
                <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-brand/10 text-primary"><x-ui-icon :name="$icon" /></span>
                <span class="min-w-0">
                    <span class="block truncate text-sm font-bold">{{ __($name) }}</span>
                    <span class="block truncate text-xs text-muted">{{ __($hint) }}</span>
                </span>
            </a>
        @endforeach
    </nav>
</section>
