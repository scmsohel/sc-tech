@props(['categories', 'active' => null, 'allUrl', 'param' => 'category'])
@if ($categories->isNotEmpty())
    <div class="flex flex-wrap gap-2" role="list">
        <a href="{{ $allUrl }}" @class(['rounded-full border px-4 py-1.5 text-sm font-semibold', 'border-brand bg-brand text-white' => ! $active, 'border-line bg-surface text-ink hover:border-brand' => $active])>{{ __('All') }}</a>
        @foreach ($categories as $cat)
            <a href="{{ $allUrl }}?{{ $param }}={{ $cat->slug }}" @class(['rounded-full border px-4 py-1.5 text-sm font-semibold', 'border-brand bg-brand text-white' => $active?->is($cat), 'border-line bg-surface text-ink hover:border-brand' => ! $active?->is($cat)])>{{ $cat->name }}</a>
        @endforeach
    </div>
@endif
