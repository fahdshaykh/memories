@extends('dashboard.layouts.admin')

@section('title', 'Blogs - Admin Dashboard')

@section('script')
<script src="{{ asset('admin/assets/bundles/datatables/datatables.min.js') }}"></script>
<script src="{{ asset('admin/assets/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/page/datatables.js') }}"></script>
@endsection

@section('content')
<style>
.sharp-corner,
.sharp-corner * {
    border-radius: 0 !important;
}
.blog-thumb-box {
    width: 72px;
    height: 48px;
    border: 1px solid #e2e8f0;
    overflow: hidden;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #f1f5f9;
}
.blog-thumb-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card sharp-corner">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Blog Articles</h4>
                    <a href="{{ route('blogs.create') }}" class="btn btn-primary sharp-corner">
                        <i class="fas fa-plus mr-1"></i> Write New Blog
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover sharp-corner" id="save-stage" style="width:100%;">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">#</th>
                                    <th style="width: 90px;">Cover</th>
                                    <th>Title &amp; Slug</th>
                                    <th>Tags</th>
                                    <th style="width: 110px;">Status</th>
                                    <th style="width: 100px;">SEO Score</th>
                                    <th style="width: 140px;">Published</th>
                                    <th style="width: 140px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($blogs as $index => $blog)
                                    @php
                                        $seoScore = $blog->seo_score;
                                        $scoreClass = $seoScore >= 80 ? 'badge-success' : ($seoScore >= 50 ? 'badge-warning' : 'badge-danger');
                                        $statusClass = $blog->status === 'published' ? 'badge-success' : ($blog->status === 'scheduled' ? 'badge-info' : 'badge-secondary');
                                    @endphp
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div class="blog-thumb-box">
                                                @if($blog->image)
                                                    <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->image_alt ?: $blog->title }}" onerror="this.onerror=null; this.src='{{ asset('default.png') }}';">
                                                @else
                                                    <i class="fas fa-newspaper text-muted"></i>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <strong>{{ $blog->title }}</strong>
                                            <div class="text-muted small">
                                                <code>/blog/{{ $blog->slug }}</code>
                                                @if(!$blog->is_indexable)
                                                    <span class="badge badge-light border ml-1">noindex</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @forelse($blog->tags->take(3) as $tag)
                                                <span class="badge badge-dark mb-1">{{ $tag->name }}</span>
                                            @empty
                                                <span class="text-muted small">—</span>
                                            @endforelse
                                        </td>
                                        <td>
                                            <span class="badge {{ $statusClass }} text-uppercase">{{ $blog->status }}</span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $scoreClass }}">{{ $seoScore }}/100</span>
                                        </td>
                                        <td class="small text-muted">
                                            {{ $blog->published_at ? $blog->published_at->format('M d, Y H:i') : 'Not set' }}
                                        </td>
                                        <td>
                                            <div class="btn-group align-top sharp-corner">
                                                @if($blog->status === 'published')
                                                    <a href="{{ route('blog.show', $blog->slug) }}" target="_blank"
                                                       class="btn btn-sm btn-outline-secondary sharp-corner mr-1" title="View Live">
                                                        <i class="fas fa-external-link-alt"></i>
                                                    </a>
                                                @endif
                                                <a href="{{ route('blogs.edit', $blog->id) }}"
                                                   class="btn btn-sm btn-outline-primary sharp-corner mr-1" title="Edit">
                                                    <i class="fas fa-pen"></i>
                                                </a>
                                                <form method="post" action="{{ route('blogs.destroy', $blog->id) }}"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Are you sure you want to delete this blog article?');">
                                                    @method('DELETE')
                                                    @csrf
                                                    <button class="btn btn-sm btn-outline-danger sharp-corner" type="submit" title="Delete">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
