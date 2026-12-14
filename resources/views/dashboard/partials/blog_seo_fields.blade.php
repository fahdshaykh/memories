@php
    $mFocus = old('focus_keyword', $blog->focus_keyword ?? '');
    $mTitle = old('meta_title', $blog->meta_title ?? '');
    $mDesc = old('meta_description', $blog->meta_description ?? '');
    $mKeywords = old('meta_keywords', $blog->meta_keywords ?? '');
    $mCanonical = old('canonical_url', $blog->canonical_url ?? '');
    $mRobots = old('meta_robots', $blog->meta_robots ?? 'index, follow');
    $ogTitle = old('og_title', $blog->og_title ?? '');
    $ogDesc = old('og_description', $blog->og_description ?? '');
    $ogImgPath = $blog->og_image ?? null;
    $ogImgUrl = ($ogImgPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($ogImgPath))
        ? asset('storage/' . $ogImgPath)
        : '';
@endphp

<div class="card mt-4 border sharp-corner" style="border: 1px solid #cbd5e1 !important; box-shadow: 0 2px 10px rgba(0,0,0,0.04);">
    <div class="card-header d-flex justify-content-between align-items-center" style="cursor: pointer; background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 14px 20px;" data-toggle="collapse" data-target="#blogSeoSuiteCollapse" aria-expanded="true">
        <h5 class="mb-0" style="font-size: 1.05rem; font-weight: 700; color: #0f172a !important;">
            <i class="fas fa-chart-line text-primary mr-2"></i> Pro SEO &amp; Google Ranking Suite
        </h5>
        <div class="d-flex align-items-center">
            <span id="seo-score-badge" class="badge badge-dark px-3 py-2 mr-2 sharp-corner" style="font-size: 0.8rem; font-weight: 700;">
                SEO Score: <span id="seo-score-value">0</span>/100
            </span>
        </div>
    </div>

    <div class="collapse show" id="blogSeoSuiteCollapse">
        <div class="card-body">
            <div class="row">
                <!-- Left: Google SERP Preview & Core SEO Inputs -->
                <div class="col-lg-8">
                    <!-- Google SERP Live Snippet Preview -->
                    <div class="mb-4 p-3 bg-white sharp-corner" style="border: 1px solid #dadce0;">
                        <div class="text-muted small mb-2 text-uppercase font-weight-bold" style="letter-spacing: 0.5px; font-size: 0.72rem;">
                            <i class="fab fa-google text-danger mr-1"></i> Google Search Snippet Preview
                        </div>
                        <div style="font-family: Arial, sans-serif;">
                            <div style="color: #202124; font-size: 13px; line-height: 1.3; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                <span style="color: #5f6368;">{{ url('/blog') }}/</span><span id="seo-preview-slug" style="color: #202124; font-weight: 600;">{{ $blog->slug ?? 'your-blog-slug' }}</span>
                            </div>
                            <div id="seo-preview-title" style="color: #1a0dab; font-size: 19px; line-height: 1.3; margin-top: 4px; font-weight: 400; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ $mTitle ?: ($blog->title ?? 'Your Blog Article Title | Wisherpro Blog') }}
                            </div>
                            <div id="seo-preview-desc" style="color: #4d5156; font-size: 13.5px; line-height: 1.55; word-wrap: break-word; margin-top: 4px;">
                                {{ $mDesc ?: 'Add a compelling 150-160 character meta description with your focus keyword to maximize click-through rate in Google search.' }}
                            </div>
                        </div>
                    </div>

                    <!-- Focus Keyword -->
                    <div class="form-group">
                        <label class="font-weight-bold">
                            Focus Keyword / Keyphrase <span class="badge badge-info ml-1 sharp-corner">Recommended</span>
                        </label>
                        <input type="text"
                               name="focus_keyword"
                               id="focus_keyword_input"
                               value="{{ $mFocus }}"
                               class="form-control sharp-corner"
                               placeholder="e.g. morning mindfulness habits">
                        <small class="form-text text-muted">Primary search phrase you want this article to rank for. The live checklist on the right evaluates optimization automatically.</small>
                        @error('focus_keyword')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Meta Title -->
                    <div class="form-group">
                        <div class="d-flex justify-content-between align-items-center">
                            <label class="font-weight-bold">SEO Meta Title</label>
                            <small id="meta-title-counter" class="text-muted">0 / 60 characters</small>
                        </div>
                        <input type="text"
                               name="meta_title"
                               id="meta_title_input"
                               value="{{ $mTitle }}"
                               class="form-control sharp-corner"
                               maxlength="100"
                               placeholder="Custom SEO title (defaults to Article Title if blank)">
                        <small class="form-text text-muted">Optimal: 50–60 characters. Put your focus keyword near the start.</small>
                        @error('meta_title')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Meta Description -->
                    <div class="form-group">
                        <div class="d-flex justify-content-between align-items-center">
                            <label class="font-weight-bold">SEO Meta Description</label>
                            <small id="meta-desc-counter" class="text-muted">0 / 160 characters</small>
                        </div>
                        <textarea name="meta_description"
                                  id="meta_desc_input"
                                  rows="3"
                                  maxlength="255"
                                  class="form-control sharp-corner"
                                  placeholder="Compelling 130-160 character summary inviting readers to click...">{{ $mDesc }}</textarea>
                        @error('meta_description')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Meta Keywords</label>
                                <input type="text"
                                       name="meta_keywords"
                                       value="{{ $mKeywords }}"
                                       class="form-control sharp-corner"
                                       placeholder="keyword 1, keyword 2, keyword 3">
                                @error('meta_keywords')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Search Engine Indexing (Robots)</label>
                                <select name="meta_robots" class="form-control sharp-corner">
                                    <option value="index, follow" {{ $mRobots === 'index, follow' ? 'selected' : '' }}>Index, Follow (Recommended)</option>
                                    <option value="noindex, follow" {{ $mRobots === 'noindex, follow' ? 'selected' : '' }}>Noindex, Follow</option>
                                    <option value="index, nofollow" {{ $mRobots === 'index, nofollow' ? 'selected' : '' }}>Index, Nofollow</option>
                                    <option value="noindex, nofollow" {{ $mRobots === 'noindex, nofollow' ? 'selected' : '' }}>Noindex, Nofollow</option>
                                </select>
                                @error('meta_robots')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Canonical URL (Optional)</label>
                        <input type="url"
                               name="canonical_url"
                               value="{{ $mCanonical }}"
                               class="form-control sharp-corner"
                               placeholder="Leave blank to automatically use {{ url('/blog/your-slug') }}">
                        @error('canonical_url')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Open Graph / Social Sharing Overrides -->
                    <div class="border p-3 mt-3 sharp-corner" style="background: #f8fafc;">
                        <a class="d-flex justify-content-between align-items-center text-dark font-weight-bold text-decoration-none" data-toggle="collapse" href="#blogOgCollapse" role="button" aria-expanded="false">
                            <span><i class="fas fa-share-alt text-primary mr-2"></i> Open Graph &amp; Social Media Overrides (Optional)</span>
                            <i class="fas fa-chevron-down small"></i>
                        </a>
                        <div class="collapse mt-3" id="blogOgCollapse">
                            <div class="form-group">
                                <label>Social / OG Title</label>
                                <input type="text" name="og_title" value="{{ $ogTitle }}" class="form-control sharp-corner" placeholder="Defaults to SEO Meta Title">
                                @error('og_title')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Social / OG Description</label>
                                <textarea name="og_description" rows="2" class="form-control sharp-corner" placeholder="Defaults to SEO Meta Description">{{ $ogDesc }}</textarea>
                                @error('og_description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group mb-0">
                                <label>Custom Social Share Image (1200x630 recommended)</label>
                                @if($ogImgUrl)
                                    <div class="mb-2">
                                        <img src="{{ $ogImgUrl }}" alt="Current OG Image" style="max-height: 90px; border: 1px solid #cbd5e1;">
                                    </div>
                                @endif
                                <input type="file" name="og_image" class="form-control-file" accept="image/*">
                                <small class="form-text text-muted">Defaults to the Featured Cover Image if left empty.</small>
                                @error('og_image')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Live On-Page SEO Checklist -->
                <div class="col-lg-4 mt-4 mt-lg-0">
                    <div class="p-3 bg-light border sharp-corner" style="border-color: #e2e8f0 !important;">
                        <h6 class="font-weight-bold text-uppercase mb-3" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                            <i class="fas fa-tasks text-primary mr-1"></i> Live SEO Readiness Checklist
                        </h6>
                        <div class="progress mb-3 sharp-corner" style="height: 8px;">
                            <div id="seo-score-bar" class="progress-bar bg-warning" role="progressbar" style="width: 0%;"></div>
                        </div>
                        <div class="small text-muted mb-3">
                            Word Count: <strong id="seo-word-count">0</strong> words &bull;
                            Est. Read: <strong id="seo-read-time">1 min</strong>
                        </div>
                        <ul class="list-unstyled mb-0 small" id="seo-checklist">
                            <li class="mb-2" data-check="focus"><i class="fas fa-circle text-muted mr-2"></i><span>Add a Focus Keyword</span></li>
                            <li class="mb-2" data-check="title-kw"><i class="fas fa-circle text-muted mr-2"></i><span>Focus keyword in Title / Meta Title</span></li>
                            <li class="mb-2" data-check="desc-kw"><i class="fas fa-circle text-muted mr-2"></i><span>Focus keyword in Meta Description</span></li>
                            <li class="mb-2" data-check="desc-len"><i class="fas fa-circle text-muted mr-2"></i><span>Meta Description is 120–160 chars</span></li>
                            <li class="mb-2" data-check="slug-kw"><i class="fas fa-circle text-muted mr-2"></i><span>Focus keyword appears in URL Slug</span></li>
                            <li class="mb-2" data-check="content-kw"><i class="fas fa-circle text-muted mr-2"></i><span>Focus keyword used in Content</span></li>
                            <li class="mb-2" data-check="word-count"><i class="fas fa-circle text-muted mr-2"></i><span>Article length &ge; 300 words</span></li>
                            <li class="mb-2" data-check="headings"><i class="fas fa-circle text-muted mr-2"></i><span>Includes H2/H3 subheadings</span></li>
                            <li class="mb-0" data-check="image-alt"><i class="fas fa-circle text-muted mr-2"></i><span>Featured Image Alt Text set</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const titleInput = document.querySelector('input[name="title"]');
    const slugInput = document.querySelector('input[name="slug"]');
    const excerptInput = document.querySelector('textarea[name="excerpt"]');
    const contentInput = document.querySelector('textarea[name="content"]');
    const imageAltInput = document.querySelector('input[name="image_alt"]');
    const focusInput = document.getElementById('focus_keyword_input');
    const metaTitleInput = document.getElementById('meta_title_input');
    const metaDescInput = document.getElementById('meta_desc_input');

    const previewTitle = document.getElementById('seo-preview-title');
    const previewDesc = document.getElementById('seo-preview-desc');
    const previewSlug = document.getElementById('seo-preview-slug');
    const titleCounter = document.getElementById('meta-title-counter');
    const descCounter = document.getElementById('meta-desc-counter');
    const scoreValueEl = document.getElementById('seo-score-value');
    const scoreBadgeEl = document.getElementById('seo-score-badge');
    const scoreBarEl = document.getElementById('seo-score-bar');
    const wordCountEl = document.getElementById('seo-word-count');
    const readTimeEl = document.getElementById('seo-read-time');

    function slugify(str) {
        return (str || '').toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
    }

    function getRawContentHtml() {
        if (typeof $ !== 'undefined' && contentInput && $(contentInput).next('.note-editor').length) {
            return $(contentInput).summernote('code') || '';
        }
        return contentInput ? contentInput.value : '';
    }

    function setCheck(key, passed) {
        const item = document.querySelector('#seo-checklist li[data-check="' + key + '"]');
        if (!item) return;
        const icon = item.querySelector('i');
        if (passed) {
            icon.className = 'fas fa-check-circle text-success mr-2';
            item.classList.remove('text-muted');
        } else {
            icon.className = 'fas fa-times-circle text-danger mr-2';
            item.classList.add('text-muted');
        }
    }

    function evaluateSeo() {
        const rawTitle = titleInput ? titleInput.value.trim() : '';
        const customMetaTitle = metaTitleInput ? metaTitleInput.value.trim() : '';
        const effectiveTitle = customMetaTitle || rawTitle;

        const customDesc = metaDescInput ? metaDescInput.value.trim() : '';
        const excerptVal = excerptInput ? excerptInput.value.trim() : '';
        const rawHtml = getRawContentHtml();
        const plainText = rawHtml.replace(/<[^>]*>?/gm, ' ').replace(/\s+/g, ' ').trim();

        const effectiveDesc = customDesc || excerptVal || (plainText ? plainText.substring(0, 155) + '...' : '');
        const effectiveSlug = (slugInput && slugInput.value.trim()) ? slugInput.value.trim() : (slugify(rawTitle) || 'your-blog-slug');
        const focusKw = focusInput ? focusInput.value.trim().toLowerCase() : '';
        const altVal = imageAltInput ? imageAltInput.value.trim() : '';

        // Update SERP preview
        if (previewTitle) {
            const t = effectiveTitle || 'Your Blog Article Title | Wisherpro Blog';
            previewTitle.textContent = t.length > 65 ? t.substring(0, 65) + '...' : t;
        }
        if (previewDesc) {
            const d = effectiveDesc || 'Add a compelling 150-160 character meta description with your focus keyword to maximize click-through rate in Google search.';
            previewDesc.textContent = d.length > 165 ? d.substring(0, 165) + '...' : d;
        }
        if (previewSlug) {
            previewSlug.textContent = effectiveSlug;
        }

        // Counters
        if (titleCounter && metaTitleInput) {
            const len = metaTitleInput.value.length;
            titleCounter.textContent = len + ' / 60 characters';
            titleCounter.style.color = (len >= 45 && len <= 60) ? '#28a745' : (len > 60 ? '#dc3545' : '#6c757d');
        }
        if (descCounter && metaDescInput) {
            const len = metaDescInput.value.length;
            descCounter.textContent = len + ' / 160 characters';
            descCounter.style.color = (len >= 120 && len <= 160) ? '#28a745' : (len > 160 ? '#dc3545' : '#6c757d');
        }

        const words = plainText ? plainText.split(/\s+/).filter(Boolean).length : 0;
        const readMins = Math.max(1, Math.ceil(words / 200));
        if (wordCountEl) wordCountEl.textContent = words;
        if (readTimeEl) readTimeEl.textContent = readMins + ' min';

        // Checklist checks
        const hasFocus = focusKw.length > 0;
        const titleHasKw = hasFocus && effectiveTitle.toLowerCase().includes(focusKw);
        const descHasKw = hasFocus && (customDesc || excerptVal).toLowerCase().includes(focusKw);
        const descLenOk = (metaDescInput ? metaDescInput.value.trim().length : 0) >= 120 && (metaDescInput ? metaDescInput.value.trim().length : 0) <= 165;
        const slugHasKw = hasFocus && effectiveSlug.toLowerCase().includes(slugify(focusKw));
        const contentHasKw = hasFocus && plainText.toLowerCase().includes(focusKw);
        const wordCountOk = words >= 300;
        const hasHeadings = /<h[23][^>]*>/i.test(rawHtml);
        const hasAlt = altVal.length > 0;

        setCheck('focus', hasFocus);
        setCheck('title-kw', titleHasKw);
        setCheck('desc-kw', descHasKw);
        setCheck('desc-len', descLenOk);
        setCheck('slug-kw', slugHasKw);
        setCheck('content-kw', contentHasKw);
        setCheck('word-count', wordCountOk);
        setCheck('headings', hasHeadings);
        setCheck('image-alt', hasAlt);

        // Score calculation (mirrors Blog::getSeoScoreAttribute)
        let score = 0;
        if (hasFocus) {
            score += 15;
            if (titleHasKw) score += 15;
            if (descHasKw) score += 15;
            if (slugHasKw) score += 10;
            if (contentHasKw) score += 10;
        } else {
            if (customMetaTitle) score += 15;
            if (customDesc) score += 15;
        }
        if (descLenOk) score += 10;
        if (wordCountOk) score += 10;
        if (hasAlt) score += 10;
        if (hasHeadings) score += 5;
        score = Math.min(100, score);

        if (scoreValueEl) scoreValueEl.textContent = score;
        if (scoreBarEl) {
            scoreBarEl.style.width = score + '%';
            scoreBarEl.className = 'progress-bar ' + (score >= 80 ? 'bg-success' : (score >= 50 ? 'bg-warning' : 'bg-danger'));
        }
        if (scoreBadgeEl) {
            scoreBadgeEl.className = 'badge px-3 py-2 mr-2 sharp-corner ' + (score >= 80 ? 'badge-success' : (score >= 50 ? 'badge-warning' : 'badge-danger'));
        }
    }

    [titleInput, slugInput, excerptInput, contentInput, imageAltInput, focusInput, metaTitleInput, metaDescInput].forEach(el => {
        if (el) el.addEventListener('input', evaluateSeo);
    });

    if (typeof $ !== 'undefined' && contentInput) {
        $(contentInput).on('summernote.change', evaluateSeo);
    }

    evaluateSeo();
});
</script>
