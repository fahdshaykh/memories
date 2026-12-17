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

<!-- BLOG SINGLE-ROW HORIZONTAL LIST -->
<div class="blog-list-wrapper">
    @forelse($blogs as $blog)
    <article class="card blog-row-card">
        <div class="blog-row-inner">
            <a href="{{ route('blog.show', $blog->slug) }}" class="blog-row-media" aria-label="{{ $blog->title }}">
                <img src="{{ $blog->image ? asset('storage/' . $blog->image) : asset('default.png') }}"
                     alt="{{ $blog->image_alt ?: $blog->title }}"
                     loading="lazy"
                     decoding="async" />
            </a>
            <div class="blog-row-content">
                <div class="blog-row-top">
                    <div class="card-category d-flex justify-content-between align-items-center flex-wrap" style="gap: 10px;">
                        <span>
                            @if($blog->tags->first())
                                <a href="{{ route('blog.index', ['tag' => $blog->tags->first()->slug]) }}">#{{ $blog->tags->first()->name }}</a>
                            @else
                                <span>Article</span>
                            @endif
                        </span>
                        <span class="text-muted" style="font-size: 11px; font-weight: 600;">
                            <i class="fa fa-clock-o mr-1" aria-hidden="true"></i>{{ $blog->reading_time }} min read
                        </span>
                    </div>

                    <h2 class="card-title blog-row-title">
                        <a href="{{ route('blog.show', $blog->slug) }}">{{ $blog->title }}</a>
                    </h2>

                    <p class="blog-row-excerpt">
                        {{ $blog->excerpt ?: Str::limit(strip_tags($blog->content), 185) }}
                    </p>
                </div>

                <div class="blog-row-footer">
                    <div class="eskimo-date-meta blog-row-meta">
                        <span><i class="fa fa-user-o mr-1" aria-hidden="true"></i>{{ $blog->author_name ?: 'Wisherpro Editorial' }}</span>
                        <span class="mx-2">&bull;</span>
                        <time datetime="{{ ($blog->published_at ?? $blog->created_at)->toIso8601String() }}">
                            <i class="fa fa-calendar-o mr-1" aria-hidden="true"></i>{{ ($blog->published_at ?? $blog->created_at)->format('M d, Y') }}
                        </time>
                    </div>
                    <a href="{{ route('blog.show', $blog->slug) }}" class="blog-read-more">
                        Read Article <i class="fa fa-long-arrow-right ml-1" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </article>
    @empty
    <div class="text-center py-5">
        <p class="text-muted" style="font-size: 1.05rem;">No blog articles published yet{{ $activeTag ? ' for #' . $activeTag : '' }}.</p>
        @if($activeTag)
            <a href="{{ route('blog.index') }}" class="btn btn-default" style="border-radius: 0 !important;">View All Articles</a>
        @endif
    </div>
    @endforelse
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

/* Single-row horizontal card (Image Left, Text Right) */
.blog-list-wrapper {
    display: flex;
    flex-direction: column;
    gap: 30px;
    margin-bottom: 40px;
}
.blog-row-card {
    border: 1px solid rgba(0, 0, 0, 0.1);
    border-radius: 0 !important;
    background: #ffffff;
    transition: box-shadow 0.25s ease, border-color 0.25s ease;
    overflow: hidden;
}
.blog-row-card:hover {
    border-color: transparent;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
}
.blog-row-inner {
    display: flex;
    align-items: stretch;
}
.blog-row-media {
    flex: 0 0 38%;
    max-width: 38%;
    min-height: 250px;
    position: relative;
    overflow: hidden;
    background: #f1f5f9;
    display: block;
}
.blog-row-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.35s ease;
}
.blog-row-card:hover .blog-row-media img {
    transform: scale(1.04);
}
.blog-row-content {
    flex: 1;
    padding: 2rem 2.25rem;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.blog-row-title {
    font-size: 1.5rem;
    line-height: 1.35;
    margin: 10px 0 14px;
}
.blog-row-title a {
    color: #212529;
    text-decoration: none;
    transition: color 0.15s ease;
}
.blog-row-title a:hover {
    color: #51cbce;
}
.blog-row-excerpt {
    color: #555;
    font-size: 0.98rem;
    line-height: 1.65;
    margin-bottom: 1.5rem;
}
.blog-row-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding-top: 14px;
    border-top: 1px solid rgba(0, 0, 0, 0.07);
}
.blog-row-meta {
    font-size: 0.8rem;
    text-transform: uppercase;
    color: #64748b;
    letter-spacing: 0.4px;
}
.blog-read-more {
    font-size: 0.82rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: #212529;
    text-decoration: none !important;
    transition: color 0.15s ease;
}
.blog-read-more:hover {
    color: #51cbce;
}

@media (max-width: 767px) {
    .blog-row-inner {
        flex-direction: column;
    }
    .blog-row-media {
        flex: 0 0 auto;
        max-width: 100%;
        width: 100%;
        height: 220px;
        min-height: 220px;
    }
    .blog-row-content {
        padding: 1.5rem;
    }
    .blog-row-title {
        font-size: 1.3rem;
    }
}
</style>
@endsection
