@props(['variant' => 'brand'])

@php
    $variants = [
        'brand' => 'bg-brand/10 text-primary',
        'success' => 'bg-success/15 text-success',
        'muted' => 'bg-ink/5 text-muted',
        'solid' => 'bg-brand text-white',
    ];
@endphp

<span {{ $attributes->class([
    'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold',
    $variants[$variant] ?? $variants['brand'],
]) }}>{{ $slot }}</span>
