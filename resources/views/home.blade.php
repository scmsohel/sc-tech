@php
    $ld = ['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => config('app.name'), 'url' => url('/')];
    // Blocks that are drawn inside another block (side by side, like the design).
    $storeBesideBlog = $blocks->has('latest_blog') && $articles->isNotEmpty() && $blocks->get('store') !== null;
    $ctaBesideQuote = $blocks->has('testimonial') && filled($blocks->get('testimonial')?->body);
@endphp
<x-layouts.app :title="__('Home')" :json-ld="$ld">
    {{-- Blocks come from Admin > Homepage: their order and on/off switch are respected. --}}
    @foreach ($blocks as $key => $section)
        @continue(($key === 'store' && $storeBesideBlog) || ($key === 'cta' && $ctaBesideQuote))
        @includeIf('home.'.$key, ['section' => $section])
        @if ($key === 'hero')
            @include('home.stats')
        @endif
    @endforeach
</x-layouts.app>
