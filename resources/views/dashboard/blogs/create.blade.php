@extends('dashboard.layouts.admin')

@section('title', 'Write New Blog - Admin Dashboard')

@section('script')
<link rel="stylesheet" href="{{ asset('admin/assets/bundles/summernote/summernote-bs4.css') }}">
<script src="{{ asset('admin/assets/bundles/summernote/summernote-bs4.js') }}"></script>
<script>
function previewBlogImg(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('blog-image-preview-img').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const titleInput = document.getElementById('blog-title-input');
    const slugInput = document.getElementById('blog-slug-input');
    const statusSelect = document.getElementById('blog-status-select');
    const scheduleGroup = document.getElementById('blog-schedule-group');
    const notifyGroup = document.getElementById('blog-notify-group');
    let slugEdited = {{ old('slug') ? 'true' : 'false' }};

    if (typeof $ !== 'undefined' && $.fn.summernote) {
        $('#blog-content-editor').summernote({
            height: 360,
            minHeight: 280,
            placeholder: 'Write your SEO-friendly article here. Use H2/H3 headings for structure and table of contents...',
            dialogsInBody: true
        });
    }

    if (slugInput) {
        slugInput.addEventListener('input', function () {
            slugEdited = this.value.trim().length > 0;
        });
    }

    if (titleInput && slugInput) {
        titleInput.addEventListener('input', function () {
            if (!slugEdited) {
                slugInput.value = this.value
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/(^-|-$)/g, '');
                slugInput.dispatchEvent(new Event('input'));
                slugEdited = false;
            }
        });
    }

    function syncStatusUi() {
        if (!statusSelect) return;
        const val = statusSelect.value;
        if (scheduleGroup) {
            scheduleGroup.style.display = (val === 'scheduled' || val === 'published') ? 'block' : 'none';
        }
        if (notifyGroup) {
            notifyGroup.style.display = (val === 'published') ? 'block' : 'none';
        }
    }

    if (statusSelect) {
        statusSelect.addEventListener('change', syncStatusUi);
        syncStatusUi();
    }
});
</script>
@endsection

@section('content')
<style>
.sharp-corner,
.sharp-corner * {
    border-radius: 0 !important;
}
.image-preview-sharp {
    width: 240px;
    height: 140px;
    border: 2px dashed #cbd5e1;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    overflow: hidden;
    background: #f8fafc;
}
.image-preview-sharp img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-12 col-xl-11 mx-auto">
            <div class="card sharp-corner">
                <form method="post" action="{{ route('blogs.store') }}" class="needs-validation" novalidate enctype="multipart/form-data">
                    @csrf
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Write New Blog Article</h4>
                        <a href="{{ route('blogs.index') }}" class="btn btn-sm btn-outline-secondary sharp-corner">
                            <i class="fas fa-arrow-left mr-1"></i> Back to Blogs
                        </a>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label class="font-weight-bold">Article Title <span class="text-danger">*</span></label>
                                    <input type="text" id="blog-title-input" name="title" value="{{ old('title') }}"
                                           class="form-control sharp-corner @error('title') is-invalid @enderror"
                                           placeholder="e.g. 10 Daily Habits That Build Lasting Happiness" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="font-weight-bold">Author Name</label>
                                    <input type="text" name="author_name" value="{{ old('author_name', 'Wisherpro Editorial') }}"
                                           class="form-control sharp-corner @error('author_name') is-invalid @enderror">
                                    @error('author_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">URL Slug</label>
                                    <input type="text" id="blog-slug-input" name="slug" value="{{ old('slug') }}"
                                           class="form-control sharp-corner @error('slug') is-invalid @enderror"
                                           placeholder="auto-generated-from-title">
                                    <small class="form-text text-muted">Short, keyword-rich URL slug (letters, numbers, hyphens).</small>
                                    @error('slug')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">Tags (comma separated)</label>
                                    <input type="text" name="tags" value="{{ old('tags') }}"
                                           class="form-control sharp-corner @error('tags') is-invalid @enderror"
                                           placeholder="mindfulness, life-lessons, productivity">
                                    <small class="form-text text-muted">Used for tag filtering and article schema tags.</small>
                                    @error('tags')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Short Excerpt / Summary</label>
                            <textarea name="excerpt" rows="2" maxlength="500"
                                      class="form-control sharp-corner @error('excerpt') is-invalid @enderror"
                                      placeholder="Concise 1-2 sentence hook displayed on blog cards and used as fallback snippet...">{{ old('excerpt') }}</textarea>
                            @error('excerpt')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Article Content <span class="text-danger">*</span></label>
                            <textarea id="blog-content-editor" name="content" class="form-control sharp-corner @error('content') is-invalid @enderror" required>{{ old('content') }}</textarea>
                            <small class="form-text text-muted">Tip: Use Heading 2 / Heading 3 blocks — they automatically generate an interactive Table of Contents on the article page.</small>
                            @error('content')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row align-items-start mt-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">Featured Cover Image</label>
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="image-preview-sharp mr-3" onclick="document.getElementById('blog-image-file').click();">
                                            <img id="blog-image-preview-img" src="{{ asset('default.png') }}" alt="Cover preview">
                                        </div>
                                        <div>
                                            <button type="button" class="btn btn-sm btn-outline-primary sharp-corner mb-1" onclick="document.getElementById('blog-image-file').click();">
                                                <i class="fas fa-upload mr-1"></i> Upload Image
                                            </button>
                                            <div class="text-muted small">Converted automatically to WebP. Max 5MB.</div>
                                        </div>
                                    </div>
                                    <input type="file" id="blog-image-file" name="image" class="d-none" accept="image/*" onchange="previewBlogImg(this)">
                                    @error('image')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">Featured Image Alt Text (SEO &amp; Accessibility)</label>
                                    <input type="text" name="image_alt" value="{{ old('image_alt') }}"
                                           class="form-control sharp-corner @error('image_alt') is-invalid @enderror"
                                           placeholder="Descriptive alt text containing focus keyword">
                                    @error('image_alt')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Publish Status <span class="text-danger">*</span></label>
                                            <select name="status" id="blog-status-select" class="form-control sharp-corner @error('status') is-invalid @enderror">
                                                <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>Published</option>
                                                <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                                                <option value="scheduled" {{ old('status') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6" id="blog-schedule-group">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Publish Date &amp; Time</label>
                                            <input type="datetime-local" name="published_at" value="{{ old('published_at') }}"
                                                   class="form-control sharp-corner @error('published_at') is-invalid @enderror">
                                            @error('published_at')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mt-1" id="blog-notify-group">
                                    <label class="custom-switch pl-0">
                                        <input type="checkbox" name="notify_subscribers" value="1" class="custom-switch-input" {{ old('notify_subscribers') ? 'checked' : '' }}>
                                        <span class="custom-switch-indicator sharp-corner"></span>
                                        <span class="custom-switch-description">Notify newsletter subscribers on publish</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Pro SEO & Google Ranking Suite -->
                        @include('dashboard.partials.blog_seo_fields', ['blog' => null])
                    </div>

                    <div class="card-footer text-right">
                        <a href="{{ route('blogs.index') }}" class="btn btn-secondary sharp-corner mr-2">Cancel</a>
                        <button type="submit" class="btn btn-primary sharp-corner px-4">
                            <i class="fas fa-paper-plane mr-1"></i> Save Blog Article
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
