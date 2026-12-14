@extends('layouts.app')

@php
    $articleUrl = $blog->canonical_url ?: route('blog.show', $blog->slug);
    $publishedIso = ($blog->published_at ?? $blog->created_at ?? now())->toIso8601String();
    $modifiedIso = ($blog->updated_at ?? $blog->published_at ?? now())->toIso8601String();
@endphp

@section('title', $blog->seo_title)
@section('meta_description', $blog->seo_description)
@section('meta_keywords', $blog->seo_keywords)
@section('canonical_url', $articleUrl)
@section('meta_robots', $blog->meta_robots ?: 'index, follow')
@section('og_type', 'article')
@section('og_title', $blog->effective_og_title)
@section('og_description', $blog->effective_og_description)
@section('og_image', $blog->effective_og_image_url)

@section('og_article_tags')
<meta property="article:published_time" content="{{ $publishedIso }}">
<meta property="article:modified_time" content="{{ $modifiedIso }}">
<meta property="article:author" content="{{ $blog->author_name ?: 'Wisherpro Editorial' }}">
@foreach($blog->tags as $t)
<meta property="article:tag" content="{{ $t->name }}">
@endforeach
@endsection

@section('schema_json')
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
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": {{ json_encode($blog->title) }},
            "item": "{{ route('blog.show', $blog->slug) }}"
        }
    ]
}
</script>

<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BlogPosting",
    "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "{{ route('blog.show', $blog->slug) }}"
    },
    "headline": {{ json_encode($blog->title) }},
    "description": {{ json_encode($blog->seo_description) }},
    "image": [
        "{{ $blog->effective_og_image_url }}"
    ],
    "datePublished": "{{ $publishedIso }}",
    "dateModified": "{{ $modifiedIso }}",
    "author": {
        "@type": "Person",
        "name": {{ json_encode($blog->author_name ?: 'Wisherpro Editorial') }}
    },
    "publisher": {
        "@type": "Organization",
        "name": "Wisherpro",
        "logo": {
            "@type": "ImageObject",
            "url": "{{ asset('default.png') }}"
        }
    },
    "wordCount": {{ $blog->word_count }},
    "timeRequired": "PT{{ $blog->reading_time }}M",
    "keywords": {{ json_encode($blog->seo_keywords) }}
}
</script>
@endsection

@section('content')
<div class="clearfix"></div>

<!-- BREADCRUMBS -->
<nav aria-label="breadcrumb" class="mb-3" style="padding-top: 10px;">
    <ol class="breadcrumb bg-transparent p-0 m-0" style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">
        <li class="breadcrumb-item"><a href="{{ url('/') }}" style="color: #64748b; text-decoration: none;">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('blog.index') }}" style="color: #64748b; text-decoration: none;">Blog</a></li>
        <li class="breadcrumb-item active text-truncate" aria-current="page" style="color: #0f172a; max-width: 340px;">{{ $blog->title }}</li>
    </ol>
</nav>

<!-- PAGE TITLE -->
<div class="eskimo-page-title">
    <h1><span>{{ $blog->title }}</span></h1>
    <div class="eskimo-page-title-meta" style="display: flex; flex-wrap: wrap; gap: 16px; align-items: center;">
        <div class="eskimo-author-meta"><i class="fa fa-user-o mr-1"></i> {{ $blog->author_name ?: 'Wisherpro Editorial' }}</div>
        <div class="eskimo-date-meta">
            <i class="fa fa-calendar-o mr-1"></i>
            <time datetime="{{ $publishedIso }}">{{ ($blog->published_at ?? $blog->created_at)->format('M d, Y') }}</time>
        </div>
        <div class="eskimo-reading-time text-muted" style="font-size: 12px; font-weight: 600;">
            <i class="fa fa-clock-o mr-1"></i> {{ $blog->reading_time }} min read ({{ number_format($blog->word_count) }} words)
        </div>
    </div>
</div>

<!-- FEATURED IMAGE -->
@if($blog->image)
<div class="eskimo-featured-img">
    <img src="{{ asset('storage/' . $blog->image) }}"
         alt="{{ $blog->image_alt ?: $blog->title }}"
         fetchpriority="high"
         decoding="async" />
</div>
@endif

<!-- EXCERPT CALLOUT -->
@if($blog->excerpt)
<div class="blog-excerpt-callout mb-4">
    <p class="mb-0">{{ $blog->excerpt }}</p>
</div>
@endif

<!-- TABLE OF CONTENTS -->
@if(count($toc) >= 2)
<div class="blog-toc-box mb-4">
    <div class="blog-toc-title"><i class="fa fa-list-ul mr-2"></i> Table of Contents</div>
    <ul class="blog-toc-list">
        @foreach($toc as $item)
            <li class="{{ $item['level'] === 3 ? 'toc-sub' : '' }}">
                <a href="#{{ $item['id'] }}">{{ $item['text'] }}</a>
            </li>
        @endforeach
    </ul>
</div>
@endif

<!-- ARTICLE CONTENT -->
<div class="eskimo-page-content blog-article-body">
    {!! $renderedContent !!}

    <!-- TAGS -->
    @if($blog->tags->count() > 0)
    <div class="eskimo-meta-tags mt-4">
        @foreach($blog->tags as $tag)
            <span class="badge badge-default">
                <a href="{{ route('blog.index', ['tag' => $tag->slug]) }}">#{{ $tag->name }}</a>
            </span>
        @endforeach
    </div>
    @endif

    <!-- SHARE BAR -->
    <div class="blog-share-bar mt-4 pt-3">
        <span class="share-label">Share this article:</span>
        <div class="share-actions">
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($articleUrl) }}" target="_blank" rel="noopener" class="blog-share-btn fb">
                <i class="fa fa-facebook"></i> Facebook
            </a>
            <a href="https://twitter.com/intent/tweet?url={{ urlencode($articleUrl) }}&text={{ urlencode($blog->title) }}" target="_blank" rel="noopener" class="blog-share-btn tw">
                <i class="fa fa-twitter"></i> X / Twitter
            </a>
            <a href="https://api.whatsapp.com/send?text={{ urlencode($blog->title . ' - ' . $articleUrl) }}" target="_blank" rel="noopener" class="blog-share-btn wa">
                <i class="fa fa-whatsapp"></i> WhatsApp
            </a>
            <button type="button" class="blog-share-btn copy" id="copy-blog-link-btn" data-url="{{ $articleUrl }}">
                <i class="fa fa-link"></i> Copy Link
            </button>
        </div>
    </div>
</div>

<!-- RELATED ARTICLES -->
@if($relatedBlogs->count() > 0)
<div class="blog-related-section mt-5">
    <h3 class="eskimo-title-with-border"><span>Related Articles</span></h3>
    <div class="row mt-4">
        @foreach($relatedBlogs as $rel)
        <div class="col-md-4 mb-4">
            <article class="card blog-related-card h-100">
                <a href="{{ route('blog.show', $rel->slug) }}">
                    <img src="{{ $rel->image ? asset('storage/' . $rel->image) : asset('default.png') }}"
                         alt="{{ $rel->image_alt ?: $rel->title }}"
                         class="blog-related-img"
                         loading="lazy">
                </a>
                <div class="card-body">
                    <div class="text-muted small mb-1">{{ $rel->reading_time }} min read</div>
                    <h5 class="card-title mb-2" style="font-size: 1rem; line-height: 1.35;">
                        <a href="{{ route('blog.show', $rel->slug) }}">{{ $rel->title }}</a>
                    </h5>
                    <p class="small text-muted mb-0">
                        {{ Str::limit($rel->excerpt ?: strip_tags($rel->content), 90) }}
                    </p>
                </div>
            </article>
        </div>
        @endforeach
    </div>
</div>
@endif

<style>
.blog-excerpt-callout {
    background: #f8fafc;
    border-left: 4px solid #51cbce;
    padding: 16px 20px;
    font-size: 1.05rem;
    font-weight: 500;
    color: #334155;
}
.blog-toc-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    padding: 18px 22px;
}
.blog-toc-title {
    font-size: 13px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: #212529;
    margin-bottom: 10px;
}
.blog-toc-list {
    list-style: none;
    padding-left: 0;
    margin-bottom: 0;
}
.blog-toc-list li {
    margin-bottom: 6px;
}
.blog-toc-list li.toc-sub {
    padding-left: 18px;
    font-size: 0.92rem;
}
.blog-toc-list a {
    color: #334155;
    text-decoration: none;
    font-weight: 600;
}
.blog-toc-list a:hover {
    color: #51cbce;
}
.blog-article-body h2,
.blog-article-body h3 {
    scroll-margin-top: 24px;
    margin-top: 1.6em;
}
.blog-share-bar {
    border-top: 1px solid #e2e8f0;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}
.share-label {
    font-size: 12px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: #212529;
}
.share-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.blog-share-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    color: #ffffff !important;
    background: #212529;
    border: none;
    text-decoration: none !important;
    cursor: pointer;
    transition: opacity 0.15s ease;
}
.blog-share-btn:hover { opacity: 0.88; }
.blog-share-btn.fb { background: #1877f2; }
.blog-share-btn.tw { background: #111111; }
.blog-share-btn.wa { background: #25d366; }
.blog-related-card {
    border: 1px solid #e2e8f0;
    border-radius: 0 !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.04);
}
.blog-related-img {
    width: 100%;
    height: 165px;
    object-fit: cover;
}
</style>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const copyBtn = document.getElementById('copy-blog-link-btn');
    if (copyBtn) {
        copyBtn.addEventListener('click', function () {
            const url = this.getAttribute('data-url');
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(() => {
                    copyBtn.innerHTML = '<i class="fa fa-check"></i> Copied!';
                    setTimeout(() => {
                        copyBtn.innerHTML = '<i class="fa fa-link"></i> Copy Link';
                    }, 2000);
                });
            }
        });
    }
});
</script>
@endsection
