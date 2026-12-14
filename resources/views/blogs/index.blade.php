@extends('layouts.app')

@section('title', ($activeTag ? '#' . $activeTag . ' Articles - ' : '') . 'Blog & Editorial Stories | Wisherpro')
@section('meta_description', 'Read in-depth articles, inspiring life guides, mindfulness essays, and stories on the Wisherpro Blog.')
@section('meta_keywords', 'blog, life advice, mindfulness articles, inspiration blog, stories, wisherpro blog')
@section('canonical_url', $activeTag ? route('blog.index', ['tag' => $activeTag]) : route('blog.index'))
@if($activeTag)
@section('meta_robots', 'noindex, follow')
@endif

@section('schema_json')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "CollectionPage",
    "name": "Wisherpro Blog",
    "description": "In-depth articles, life guides, and inspiring stories on Wisherpro.",
    "url": "{{ route('blog.index') }}",
    "mainEntity": {
        "@type": "ItemList",
        "itemListElement": [
            @foreach($blogs as $index => $item)
            {
                "@type": "ListItem",
                "position": {{ $index + 1 }},
                "url": "{{ route('blog.show', $item->slug) }}",
                "name": {{ json_encode($item->title) }}
            }@if(!$loop->last),@endif
            @endforeach
        ]
    }
}
</script>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "{{ url('/') }}"
        },
        {
            "@type": "ListItem",
            "position": 2,
            "name": "Blog",
            "item": "{{ route('blog.index') }}"
        }
    ]
}
</script>
@endsection

@section('content')
<div class="clearfix"></div>

<!-- BREADCRUMBS -->
<nav aria-label="breadcrumb" class="mb-3" style="padding-top: 10px;">
    <ol class="breadcrumb bg-transparent p-0 m-0" style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">
        <li class="breadcrumb-item"><a href="{{ url('/') }}" style="color: #64748b; text-decoration: none;">Home</a></li>
        <li class="breadcrumb-item {{ $activeTag ? '' : 'active' }}" style="color: {{ $activeTag ? '#64748b' : '#0f172a' }};">
            @if($activeTag)
                <a href="{{ route('blog.index') }}" style="color: #64748b; text-decoration: none;">Blog</a>
            @else
                Blog
            @endif
        </li>
        @if($activeTag)
            <li class="breadcrumb-item active" aria-current="page" style="color: #0f172a;">#{{ $activeTag }}</li>
        @endif
    </ol>
</nav>

<!-- PAGE TITLE -->
<div class="eskimo-page-title">
    <h1 class="no-border">
        @if($activeTag)
            Blog: #{{ $activeTag }}
        @else
            Wisherpro Blog
        @endif
    </h1>
    <p class="eskimo-page-subtitle" style="color: #64748b; font-size: 1rem; margin-top: 6px;">
        In-depth articles, practical reflections, and inspiring stories curated for your journey.
    </p>
</div>

<!-- TAG FILTER BAR -->
@if($blogTags->count() > 0)
<div class="blog-tag-filter mb-4">
    <a href="{{ route('blog.index') }}" class="blog-filter-chip {{ $activeTag === '' ? 'active' : '' }}">
        All Articles
    </a>
    @foreach($blogTags as $tag)
        <a href="{{ route('blog.index', ['tag' => $tag->slug]) }}"
           class="blog-filter-chip {{ ($activeTag === $tag->slug || $activeTag === $tag->name) ? 'active' : '' }}">
            #{{ $tag->name }} <span class="chip-count">{{ $tag->blogs_count }}</span>
        </a>
    @endforeach
</div>
@endif

<!-- BLOG MASONRY GRID -->
<div class="eskimo-masonry-grid">
    <div class="eskimo-two-columns" data-columns>
        @forelse($blogs as $blog)
        <div class="card-masonry">
            <article class="card blog-index-card">
                <a href="{{ route('blog.show', $blog->slug) }}" aria-label="{{ $blog->title }}">
                    <img class="card-vertical-img"
                         src="{{ $blog->image ? asset('storage/' . $blog->image) : asset('default.png') }}"
                         alt="{{ $blog->image_alt ?: $blog->title }}"
                         loading="lazy"
                         decoding="async" />
                </a>
                <div class="card-border">
                    <div class="card-body">
                        <div class="card-category d-flex justify-content-between align-items-center flex-wrap" style="gap: 8px;">
                            <span>
                                @if($blog->tags->first())
                                    <a href="{{ route('blog.index', ['tag' => $blog->tags->first()->slug]) }}">#{{ $blog->tags->first()->name }}</a>
                                @else
                                    <span>Article</span>
                                @endif
                            </span>
                            <span class="text-muted" style="font-size: 11px; font-weight: 600;">
                                <i class="fa fa-clock-o"></i> {{ $blog->reading_time }} min read
                            </span>
                        </div>
                        <h2 class="card-title" style="font-size: 1.35rem; line-height: 1.35; margin-top: 8px;">
                            <a href="{{ route('blog.show', $blog->slug) }}">{{ $blog->title }}</a>
                        </h2>
                        <p>
                            {{ $blog->excerpt ?: Str::limit(strip_tags($blog->content), 150) }}
                            <a href="{{ route('blog.show', $blog->slug) }}">Read Article</a>
                        </p>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <div class="eskimo-date-meta">
                            <span>{{ $blog->author_name ?: 'Wisherpro Editorial' }}</span>
                        </div>
                        <div class="eskimo-date-meta">
                            <time datetime="{{ ($blog->published_at ?? $blog->created_at)->toIso8601String() }}">
                                {{ ($blog->published_at ?? $blog->created_at)->format('M d, Y') }}
                            </time>
                        </div>
                    </div>
                </div>
            </article>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <p class="text-muted" style="font-size: 1.05rem;">No blog articles published yet{{ $activeTag ? ' for #' . $activeTag : '' }}.</p>
            @if($activeTag)
                <a href="{{ route('blog.index') }}" class="btn btn-default" style="border-radius: 0 !important;">View All Articles</a>
            @endif
        </div>
        @endforelse
    </div>
</div>

{{ $blogs->links('vendor.pagination.custom') }}

<style>
.blog-tag-filter {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.blog-filter-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    color: #334155;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    text-decoration: none !important;
    transition: all 0.15s ease;
}
.blog-filter-chip:hover {
    border-color: #212529;
    color: #212529;
    background: #f8fafc;
}
.blog-filter-chip.active {
    background: #212529;
    border-color: #212529;
    color: #ffffff !important;
}
.blog-filter-chip .chip-count {
    font-size: 11px;
    opacity: 0.8;
}
</style>
@endsection
