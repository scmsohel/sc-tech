@php
    // Real numbers from the database. A number is hidden while it is zero.
    $labels = ['projects' => ['Project', 'Projects'], 'bots' => ['Bot', 'Bots'], 'services' => ['Service', 'Services'], 'articles' => ['Article', 'Articles']];
    $statStyle = [
        'projects' => ['folder', 'bg-violet-100 text-violet-600 dark:bg-violet-500/20 dark:text-violet-300'],
        'bots' => ['bot', 'bg-emerald-100 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-300'],
        'services' => ['cog', 'bg-sky-100 text-sky-600 dark:bg-sky-500/20 dark:text-sky-300'],
        'articles' => ['doc', 'bg-fuchsia-100 text-fuchsia-600 dark:bg-fuchsia-500/20 dark:text-fuchsia-300'],
    ];
    $shown = collect($stats ?? [])->filter(fn ($n) => $n > 0);
    $strip = [
        ['Projects', 'Our Works', 'projects.index', 'folder', 'bg-violet-100 text-violet-600 dark:bg-violet-500/20 dark:text-violet-300'],
        ['Bots & Automation', 'Telegram & AI Bots', 'bots.index', 'bot', 'bg-emerald-100 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-300'],
        ['Services', 'Digital Solutions', 'services.index', 'cog', 'bg-sky-100 text-sky-600 dark:bg-sky-500/20 dark:text-sky-300'],
        ['Digital Store', 'Products & Shop', 'store', 'cart', 'bg-fuchsia-100 text-fuchsia-600 dark:bg-fuchsia-500/20 dark:text-fuchsia-300'],
        ['Blog', 'Articles & Tips', 'blog.index', 'doc', 'bg-blue-100 text-blue-600 dark:bg-blue-500/20 dark:text-blue-300'],
    ];
@endphp
<section class="mx-auto max-w-7xl px-4 pb-4 sm:px-6 lg:px-8">
    @if ($shown->isNotEmpty())
        <dl class="mb-8 flex flex-wrap items-center gap-y-5" data-reveal>
            @foreach ($shown as $key => $count)
                <div class="flex items-center gap-3 pr-6 {{ $loop->last ? '' : 'sm:mr-6 sm:border-r sm:border-line' }}">
                    <span class="grid size-11 shrink-0 place-items-center rounded-2xl {{ $statStyle[$key][1] }}"><x-ui-icon :name="$statStyle[$key][0]" /></span>
                    <div class="flex flex-col-reverse">
                        <dt class="text-sm text-muted">{{ __($labels[$key][$count === 1 ? 0 : 1]) }}</dt>
                        <dd class="text-xl font-extrabold leading-none">{{ $count }}</dd>
                    </div>
                </div>
            @endforeach
        </dl>
    @endif

    <nav aria-label="{{ __('Sections') }}" class="grid grid-cols-2 gap-1 rounded-card border border-line bg-surface p-2 shadow-soft sm:grid-cols-3 lg:grid-cols-5" data-reveal>
        @foreach ($strip as [$name, $hint, $route, $icon, $tint])
            <div class="lg:border-r lg:border-line lg:last:border-0">
                <a href="{{ route($route) }}" class="flex items-center gap-3 rounded-2xl px-3 py-3 transition hover:bg-brand/10">
                    <span class="grid size-11 shrink-0 place-items-center rounded-2xl {{ $tint }}"><x-ui-icon :name="$icon" class="size-6" /></span>
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-bold">{{ __($name) }}</span>
                        <span class="block truncate text-xs text-muted">{{ __($hint) }}</span>
                    </span>
                </a>
            </div>
        @endforeach
    </nav>
</section>
