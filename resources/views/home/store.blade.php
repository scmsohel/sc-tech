{{-- Shown on its own only when there is no blog block to sit beside (see latest_blog). --}}
@if ($section)
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
        <x-store-feature :section="$section" :product="$storeProduct ?? null" />
    </section>
@endif
