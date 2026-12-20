@php
    $link = fn ($item) => isset($item['route']) ? route($item['route']) : ($item['href'] ?? '#');
    // Social links come from Admin > Settings (empty ones are skipped), plus anything listed in config/sctech.php.
    $fromSettings = collect([
        'GitHub' => 'social_github',
        'Telegram' => 'social_telegram',
        'Facebook' => 'social_facebook',
        'YouTube' => 'social_youtube',
    ])->map(fn ($key, $label) => ['label' => $label, 'href' => \App\Modules\Settings\Models\Setting::value($key)])
        ->filter(fn ($item) => filled($item['href']))
        ->values()
        ->all();
    $social = array_merge(config('sctech.social'), $fromSettings);
    $footerText = \App\Modules\Settings\Models\Setting::value('footer_text', __('Building a smarter digital future with innovative solutions.'));
@endphp

<footer class="mt-24 border-t border-line bg-surface/60">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <x-logo />
                <p class="mt-4 max-w-xs text-sm text-muted">{{ $footerText }}</p>
            </div>

            <div>
                <h3 class="text-sm font-extrabold">{{ __('Quick Links') }}</h3>
                <ul class="mt-4 space-y-2 text-sm text-muted">
                    @foreach (config('sctech.footer.quick') as $item)
                        <li><a href="{{ $link($item) }}" class="hover:text-primary">{{ __($item['label']) }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-extrabold">{{ __('Resources') }}</h3>
                <ul class="mt-4 space-y-2 text-sm text-muted">
                    @foreach (config('sctech.footer.resources') as $item)
                        <li><a href="{{ $link($item) }}" class="hover:text-primary">{{ __($item['label']) }}</a></li>
                    @endforeach
                </ul>
            </div>

            @if (count($social))
                <div>
                    <h3 class="text-sm font-extrabold">{{ __('Connect With Us') }}</h3>
                    <ul class="mt-4 flex flex-wrap gap-2 text-sm">
                        @foreach ($social as $item)
                            <li><a href="{{ $item['href'] }}" target="_blank" rel="noopener" class="inline-block rounded-full border border-line bg-surface px-4 py-1.5 font-semibold transition hover:border-brand hover:text-primary">{{ $item['label'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <div class="mt-10 flex flex-col gap-3 border-t border-line pt-6 text-sm text-muted sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ now()->year }} SC Tech. {{ __('All rights reserved.') }}</p>
            <ul class="flex gap-4">
                <li><a href="{{ route('sitemap') }}" class="hover:text-primary">{{ __('Sitemap') }}</a></li>
                @foreach (config('sctech.footer.legal') as $item)
                    <li><a href="{{ $link($item) }}" class="hover:text-primary">{{ __($item['label']) }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>
</footer>
