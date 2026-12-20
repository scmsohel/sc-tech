@php
    use App\Modules\Settings\Models\Setting;
    $email = Setting::value('contact_email');
    $phone = Setting::value('contact_phone');
    $links = collect(['GitHub' => 'social_github', 'Telegram' => 'social_telegram', 'Facebook' => 'social_facebook', 'YouTube' => 'social_youtube'])
        ->map(fn ($key) => Setting::value($key))->filter();
@endphp
<x-layouts.app :title="__('Contact')" :description="__('Get in touch with SC Tech.')">
    <x-page-header :title="__('Contact')" :subtitle="__('Have a project in mind? Get in touch.')" :crumbs="[__('Contact') => null]" />

    <section class="mx-auto max-w-3xl px-4 pb-4 sm:px-6 lg:px-8">
        @if (! $email && ! $phone && $links->isEmpty())
            <div class="rounded-card border border-dashed border-line bg-surface p-10 text-center text-muted">{{ __('Contact details are coming soon.') }}</div>
        @else
            <x-card :hover="false" class="space-y-5">
                @if ($email)
                    <a href="mailto:{{ $email }}" class="flex items-center gap-3 font-semibold hover:text-primary"><span class="grid size-10 place-items-center rounded-xl bg-brand/10 text-primary"><x-ui-icon name="mail" /></span> {{ $email }}</a>
                @endif
                @if ($phone)
                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}" class="flex items-center gap-3 font-semibold hover:text-primary"><span class="grid size-10 place-items-center rounded-xl bg-brand/10 text-primary"><x-ui-icon name="phone" /></span> {{ $phone }}</a>
                @endif
                @if ($links->isNotEmpty())
                    <div class="flex flex-wrap gap-2 border-t border-line pt-5">
                        @foreach ($links as $label => $href)
                            <x-button :href="$href" variant="secondary" size="sm" target="_blank" rel="noopener">{{ $label }}</x-button>
                        @endforeach
                    </div>
                @endif
            </x-card>
        @endif
    </section>
</x-layouts.app>
