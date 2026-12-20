@php $currentId = $current?->id; @endphp
<nav aria-label="{{ __('Documentation menu') }}">
    <ul class="space-y-1 text-sm">
        @foreach ($tree as $root)
            <li>
                <a href="{{ route('docs.show', $root->slug) }}" @class(['block rounded-xl px-3 py-2 font-semibold', 'bg-brand text-white' => $currentId === $root->id, 'hover:bg-brand/10' => $currentId !== $root->id])>{{ $root->title }}</a>
                @if ($root->children->isNotEmpty())
                    <ul class="ml-3 mt-1 space-y-1 border-l border-line pl-3">
                        @foreach ($root->children as $child)
                            <li><a href="{{ route('docs.show', $child->slug) }}" @class(['block rounded-xl px-3 py-1.5', 'bg-brand text-white' => $currentId === $child->id, 'text-muted hover:bg-brand/10' => $currentId !== $child->id])>{{ $child->title }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </li>
        @endforeach
    </ul>
</nav>
