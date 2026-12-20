@php
    $ld = ['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => config('app.name'), 'url' => url('/')];
@endphp
<x-layouts.app :title="__('Home')" :json-ld="$ld">
    {{-- Blocks come from Admin > Homepage: their order and on/off switch are respected. --}}
    @foreach ($blocks as $key => $section)
        @includeIf('home.'.$key, ['section' => $section])
        @if ($key === 'hero')
            @include('home.stats')
        @endif
    @endforeach
</x-layouts.app>
