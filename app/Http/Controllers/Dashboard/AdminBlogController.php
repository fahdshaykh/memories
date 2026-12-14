<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBlogRequest;
use App\Http\Requests\UpdateBlogRequest;
use App\Jobs\SendNewsletterJob;
use App\Models\Blog;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class AdminBlogController extends Controller
{
    /**
     * Display a listing of blogs in the admin dashboard.
     */
    public function index()
    {
        $blogs = Blog::with('tags')->orderByDesc('id')->get();

        return view('dashboard.blogs.index', compact('blogs'));
    }

    /**
     * Show the form for creating a new blog article.
     */
    public function create()
    {
        return view('dashboard.blogs.create');
    }

    /**
     * Store a newly created blog article in storage.
     */
    public function store(StoreBlogRequest $request)
    {
        $data = $this->extractBlogAttributes($request);
        $data['slug'] = $this->generateUniqueSlug($request->slug ?: $request->title);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeWebpImage($request->file('image'), 'blog_images');
        }

        if ($request->hasFile('og_image')) {
            $data['og_image'] = $this->storeWebpImage($request->file('og_image'), 'blog_images/og');
        }

        $blog = Blog::create($data);
        $this->syncBlogTags($blog, $request->tags);

        if ($blog->status === 'published' && $request->boolean('notify_subscribers')) {
            $this->dispatchNewsletter($blog);
        }

        return redirect()->route('blogs.index')->with('success', 'Blog article created successfully!');
    }

    /**
     * Show the form for editing the specified blog article.
     */
    public function edit(Blog $blog)
    {
        $existingTags = $blog->tags->pluck('name')->implode(', ');

        return view('dashboard.blogs.edit', compact('blog', 'existingTags'));
    }

    /**
     * Update the specified blog article in storage.
     */
    public function update(UpdateBlogRequest $request, Blog $blog)
    {
        $wasPublished = $blog->status === 'published';
        $data = $this->extractBlogAttributes($request, $blog);
        $data['slug'] = $this->generateUniqueSlug($request->slug ?: $request->title, $blog->id);

        if ($request->hasFile('image')) {
            $this->deleteStoredFile($blog->image);
            $data['image'] = $this->storeWebpImage($request->file('image'), 'blog_images');
        }

        if ($request->hasFile('og_image')) {
            $this->deleteStoredFile($blog->og_image);
            $data['og_image'] = $this->storeWebpImage($request->file('og_image'), 'blog_images/og');
        }

        $blog->update($data);
        $this->syncBlogTags($blog, $request->tags);

        if (!$wasPublished && $blog->status === 'published' && $request->boolean('notify_subscribers')) {
            $this->dispatchNewsletter($blog);
        }

        return redirect()->route('blogs.index')->with('success', 'Blog article updated successfully!');
    }

    /**
     * Remove the specified blog article from storage.
     */
    public function destroy(Blog $blog)
    {
        $this->deleteStoredFile($blog->image);
        $this->deleteStoredFile($blog->og_image);
        $blog->delete();

        return redirect()->route('blogs.index')->with('success', 'Blog article deleted successfully!');
    }

    /**
     * Build normalized attribute array from validated request input.
     */
    private function extractBlogAttributes($request, ?Blog $existing = null): array
    {
        $status = $request->input('status', 'published');
        $publishedAt = $request->input('published_at');

        if ($status === 'published' && empty($publishedAt)) {
            $publishedAt = $existing?->published_at ?? now();
        } elseif ($status === 'draft' && empty($publishedAt)) {
            $publishedAt = $existing?->published_at;
        }

        return [
            'title'            => $request->title,
            'excerpt'          => $request->excerpt,
            'content'          => $request->content,
            'image_alt'        => $request->image_alt ?: $request->title,
            'author_name'      => $request->filled('author_name') ? $request->author_name : 'Wisherpro Editorial',
            'status'           => $status,
            'published_at'     => $publishedAt,
            'focus_keyword'    => $request->focus_keyword,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords'    => $request->meta_keywords,
            'canonical_url'    => $request->canonical_url,
            'meta_robots'      => $request->input('meta_robots', 'index, follow'),
            'og_title'         => $request->og_title,
            'og_description'   => $request->og_description,
        ];
    }

    /**
     * Generate a guaranteed unique slug for the blogs table.
     */
    private function generateUniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source, '-') ?: ('blog-' . time());
        $slug = $base;
        $counter = 1;

        while (
            Blog::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    /**
     * Convert uploaded image to WebP and save on public disk.
     */
    private function storeWebpImage(UploadedFile $file, string $directory): string
    {
        $filename = time() . '_' . uniqid() . '.webp';
        $img = Image::make($file->getRealPath())->encode('webp', 90);
        $path = $directory . '/' . $filename;

        Storage::disk('public')->put($path, $img->stream()->__toString());

        return $path;
    }

    /**
     * Delete a stored image if present on the public disk.
     */
    private function deleteStoredFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Sync comma-separated tags with Spatie Tags.
     */
    private function syncBlogTags(Blog $blog, ?string $rawTags): void
    {
        if (!empty(trim((string) $rawTags))) {
            $tagNames = array_filter(array_map('trim', explode(',', $rawTags)));
            $tagNames = array_map(
                fn ($tag) => preg_match('/[\x{0600}-\x{06FF}]/u', $tag) ? $tag : strtolower($tag),
                $tagNames
            );
            $blog->syncTags($tagNames);
        } else {
            $blog->detachTags($blog->tags);
        }
    }

    /**
     * Queue newsletter notification safely.
     */
    private function dispatchNewsletter(Blog $blog): void
    {
        try {
            dispatch(new SendNewsletterJob($blog, 'blog'));
        } catch (\Exception $e) {
            Log::error('Blog newsletter dispatch failed: ' . $e->getMessage());
        }
    }
}
