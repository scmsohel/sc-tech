@props(['product', 'delay' => 0])
<a href="{{ route('store.show', $product->slug) }}" data-reveal style="--d: {{ $delay }}ms"
   class="group flex h-full flex-col overflow-hidden rounded-card border border-line bg-surface shadow-soft transition duration-200 hover:-translate-y-1 motion-reduce:transition-none motion-reduce:hover:transform-none">
    <div class="aspect-[4/3] overflow-hidden bg-linear-to-br from-brand/15 to-accent/10">
        @if ($product->cover_url)
            <img src="{{ $product->cover_url }}" alt="" loading="lazy" class="size-full object-cover transition duration-300 group-hover:scale-105 motion-reduce:transition-none">
        @else
            <span class="grid size-full place-items-center text-5xl font-extrabold text-primary/40" aria-hidden="true">{{ mb_substr($product->title, 0, 1) }}</span>
        @endif
    </div>
    <div class="flex flex-1 flex-col p-5">
        <h3 class="text-lg font-extrabold">{{ $product->title }}</h3>
        @if ($product->tagline)<p class="mt-1 flex-1 text-sm text-muted">{{ $product->tagline }}</p>@else<span class="flex-1"></span>@endif
        <p class="mt-4 flex items-baseline gap-2">
            <span class="text-xl font-extrabold">{{ $product->price_label }}</span>
            @if ($product->compare_price_label)<span class="text-sm text-muted line-through">{{ $product->compare_price_label }}</span>@endif
        </p>
    </div>
</a>
