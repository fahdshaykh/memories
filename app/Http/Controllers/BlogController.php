<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Tags\Tag;

class BlogController extends Controller
{
    /**
     * Display the public blog index with optional tag filtering.
     */
    public function index(Request $request)
    {
        $activeTag = trim((string) $request->query('tag', ''));

        $blogsQuery = Blog::published()->with('tags');

        if ($activeTag !== '') {
            $tagModel = Tag::findFromString($activeTag)
                ?? Tag::where('slug->en', $activeTag)->first();

            if ($tagModel) {
                $blogsQuery->withAnyTags([$tagModel->name]);
            } else {
                // Fallback: force empty set if unknown tag requested
                $blogsQuery->whereRaw('1 = 0');
            }
        }

        $blogs = $blogsQuery
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $blogTags = Tag::query()
            ->select('tags.*', DB::raw('COUNT(taggables.taggable_id) as blogs_count'))
            ->join('taggables', function ($join) {
                $join->on('tags.id', '=', 'taggables.tag_id')
                     ->where('taggables.taggable_type', '=', Blog::class);
            })
            ->join('blogs', 'blogs.id', '=', 'taggables.taggable_id')
            ->where(function ($q) {
                $q->where('blogs.status', 'published')
                  ->orWhere(function ($sq) {
                      $sq->where('blogs.status', 'scheduled')
                         ->whereNotNull('blogs.published_at')
                         ->where('blogs.published_at', '<=', now());
                  });
            })
            ->groupBy('tags.id')
            ->orderByDesc('blogs_count')
            ->limit(15)
            ->get();

        return view('blogs.index', compact('blogs', 'blogTags', 'activeTag'));
    }

    /**
     * Display an individual SEO-optimized blog article.
     */
    public function show(string $slug)
    {
        $blog = Blog::published()
            ->with('tags')
            ->where('slug', $slug)
            ->firstOrFail();

        [$renderedContent, $toc] = $this->buildTableOfContents((string) $blog->content);

        $tagNames = $blog->tags->pluck('name')->all();

        $relatedBlogs = Blog::published()
            ->with('tags')
            ->where('id', '!=', $blog->id)
            ->when(!empty($tagNames), fn ($q) => $q->withAnyTags($tagNames))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        if ($relatedBlogs->isEmpty()) {
            $relatedBlogs = Blog::published()
                ->with('tags')
                ->where('id', '!=', $blog->id)
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->take(3)
                ->get();
        }

        return view('blogs.show', compact('blog', 'renderedContent', 'toc', 'relatedBlogs'));
    }

    /**
     * Inject deterministic anchor IDs into H2/H3 headings and extract TOC entries.
     *
     * @return array{0: string, 1: array<int, array{id: string, text: string, level: int}>}
     */
    private function buildTableOfContents(string $html): array
    {
        $toc = [];
        $usedIds = [];

        $rendered = preg_replace_callback(
            '/<h([23])([^>]*)>(.*?)<\/h\1>/is',
            function ($matches) use (&$toc, &$usedIds) {
                $level = (int) $matches[1];
                $attrs = $matches[2];
                $inner = $matches[3];
                $plain = trim(html_entity_decode(strip_tags($inner), ENT_QUOTES, 'UTF-8'));

                if ($plain === '') {
                    return $matches[0];
                }

                if (preg_match('/\bid\s*=\s*["\']([^"\']+)["\']/i', $attrs, $idMatch)) {
                    $id = $idMatch[1];
                } else {
                    $baseId = Str::slug($plain) ?: 'section';
                    $id = $baseId;
                    $count = 2;
                    while (in_array($id, $usedIds, true)) {
                        $id = $baseId . '-' . $count++;
                    }
                    $attrs .= ' id="' . e($id) . '"';
                }

                $usedIds[] = $id;
                $toc[] = [
                    'id'    => $id,
                    'text'  => $plain,
                    'level' => $level,
                ];

                return '<h' . $level . $attrs . '>' . $inner . '</h' . $level . '>';
            },
            $html
        );

        return [$rendered ?? $html, $toc];
    }
}
