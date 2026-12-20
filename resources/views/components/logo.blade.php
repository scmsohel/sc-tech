{{-- Placeholder logo. Replace the "S" square with the real logo file when the owner supplies it. --}}
<span {{ $attributes->class('flex items-center gap-2.5') }}>
    <span class="grid size-9 place-items-center rounded-xl bg-linear-to-br from-brand to-accent text-lg font-extrabold text-white" aria-hidden="true">S</span>
    <span class="leading-tight">
        <span class="block text-lg font-extrabold tracking-tight">SC Tech</span>
        <span class="block text-[10px] font-medium text-muted">{{ \App\Modules\Settings\Models\Setting::value('site_tagline', config('sctech.tagline')) }}</span>
    </span>
</span>
