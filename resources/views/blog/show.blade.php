@php
    $seoImage = \App\Modules\Content\Support\MediaUrl::for($article->og_image) ?: $article->cover_url;
    $ld = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $article->title,
        'datePublished' => $article->published_at?->toAtomString(),
        'dateModified' => $article->updated_at?->toAtomString(),
        'image' => $seoImage,
        'author' => $article->author ? ['@type' => 'Person', 'name' => $article->author->name] : null,
        'description' => $article->seo_description ?: $article->summary,
    ]);
@endphp
<x-layouts.app :title="$article->seo_title ?: $article->title" :description="$article->seo_description ?: $article->summary" :image="$seoImage" type="article" :json-ld="$ld">
    <article class="mx-auto max-w-3xl px-4 pb-4 pt-10 sm:px-6 sm:pt-14">
        <nav aria-label="{{ __('Breadcrumb') }}" class="mb-4 text-sm text-muted">
            <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-1 hover:text-primary"><x-ui-icon name="arrow-left" class="size-4" /> {{ __('Back to blog') }}</a>
        </nav>

        @if ($article->category)<x-badge>{{ $article->category->name }}</x-badge>@endif
        <h1 class="mt-3 text-3xl font-extrabold leading-tight tracking-tight sm:text-5xl">{{ $article->title }}</h1>
        <p class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-muted">
            <span class="inline-flex items-center gap-1.5"><x-ui-icon name="calendar" class="size-4" /> <time datetime="{{ $article->published_at?->toDateString() }}">{{ $article->published_at?->format('M j, Y') }}</time></span>
            <span>{{ $article->reading_minutes }} {{ __('min read') }}</span>
            @if ($article->author)<span>{{ __('By') }} {{ $article->author->name }}</span>@endif
        </p>

        @if ($article->cover_url)
            <img src="{{ $article->cover_url }}" alt="" class="mt-8 w-full rounded-card border border-line object-cover shadow-soft" fetchpriority="high">
        @endif

        <div class="prose-sc mt-8">{{ \App\Modules\Content\Support\RichText::html($article->body) }}</div>

        @if ($article->tags->isNotEmpty())
            <div class="mt-8 flex flex-wrap gap-2">
                @foreach ($article->tags as $tag)
                    <a href="{{ route('blog.index', ['tag' => $tag->slug]) }}"><x-badge variant="muted">#{{ $tag->name }}</x-badge></a>
                @endforeach
            </div>
        @endif
    </article>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if ($projects->isNotEmpty())
            <section class="mt-16">
                <x-section-heading :title="__('Related projects')" />
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($projects as $i => $p)<x-showcase-card :item="$p" :delay="$i * 80" />@endforeach
                </div>
            </section>
        @endif

        @if ($more->isNotEmpty())
            <section class="mt-16">
                <x-section-heading :title="__('More articles')" />
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($more as $i => $a)<x-article-card :article="$a" :delay="$i * 80" />@endforeach
                </div>
            </section>
        @endif
    </div>
</x-layouts.app>
