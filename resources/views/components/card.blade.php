@props(['hover' => true])

<div {{ $attributes->class([
    'rounded-card border border-line bg-surface p-6 shadow-soft transition duration-200 motion-reduce:transition-none',
    'hover:-translate-y-1 motion-reduce:hover:transform-none' => $hover,
]) }}>
    {{ $slot }}
</div>
