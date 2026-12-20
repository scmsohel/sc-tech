@props(['article', 'delay' => 0])
<a href="{{ route('blog.show', $article->slug) }}" data-reveal style="--d: {{ $delay }}ms"
   class="group flex h-full flex-col overflow-hidden rounded-card border border-line bg-surface shadow-soft transition duration-200 hover:-translate-y-1 motion-reduce:transition-none motion-reduce:hover:transform-none">
    <div class="aspect-[16/9] overflow-hidden bg-linear-to-br from-brand/15 to-accent/10">
        @if ($article->cover_url)
            <img src="{{ $article->cover_url }}" alt="" loading="lazy" class="size-full object-cover transition duration-300 group-hover:scale-105 motion-reduce:transition-none">
        @endif
    </div>
    <div class="flex flex-1 flex-col p-5">
        <p class="flex items-center gap-1.5 text-xs text-muted">
            <x-ui-icon name="calendar" class="size-3.5" />
            <time datetime="{{ $article->published_at?->toDateString() }}">{{ $article->published_at?->format('M j, Y') }}</time>
        </p>
        <h3 class="mt-2 text-lg font-extrabold leading-snug">{{ $article->title }}</h3>
        <p class="mt-2 flex-1 text-sm text-muted">{{ \Illuminate\Support\Str::limit($article->summary, 110) }}</p>
        @if ($article->category)
            <x-badge class="mt-4 self-start">{{ $article->category->name }}</x-badge>
        @endif
    </div>
</a>
