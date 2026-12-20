@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false, 'hint' => null])
<div>
    <label for="{{ $name }}" class="block text-sm font-semibold">{{ $label }} @if ($required)<span class="text-primary" aria-hidden="true">*</span>@endif</label>
    <input
        id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" @required($required)
        {{ $attributes->class('mt-1.5 w-full rounded-xl border border-line bg-surface px-4 py-3 text-ink placeholder:text-muted/70 focus:border-brand focus:outline-2 focus:outline-brand') }}
    >
    @if ($hint)<p class="mt-1 text-xs text-muted">{{ $hint }}</p>@endif
    @error($name)<p class="mt-1 text-sm font-semibold text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
</div>
