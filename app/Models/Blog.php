<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\Tags\HasTags;
use Spatie\Tags\Tag;

class Blog extends Model
{
    use HasFactory;
    use HasTags;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'image',
        'image_alt',
        'author_name',
        'status',
        'published_at',
        'focus_keyword',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'meta_robots',
        'og_title',
        'og_description',
        'og_image',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public static function getTagClassName(): string
    {
        return Tag::class;
    }

    /**
     * Scope to retrieve publicly visible blog posts.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->where('status', 'published')
              ->orWhere(function (Builder $sq) {
                  $sq->where('status', 'scheduled')
                     ->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
              });
        });
    }

    /**
     * SEO Title accessor with fallback.
     */
    public function getSeoTitleAttribute(): string
    {
        return $this->meta_title ?: ($this->title . ' | Wisherpro Blog');
    }

    /**
     * SEO Description accessor with excerpt/content fallback.
     */
    public function getSeoDescriptionAttribute(): string
    {
        if ($this->meta_description) {
            return $this->meta_description;
        }
        if ($this->excerpt) {
            return Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($this->excerpt))), 155);
        }
        $raw = strip_tags($this->content ?? '');
        $cleaned = trim(preg_replace('/\s+/', ' ', $raw));
        return $cleaned ? Str::limit($cleaned, 155) : ($this->title . ' - Read the full article on the Wisherpro Blog.');
    }

    /**
     * SEO Keywords accessor with tags fallback.
     */
    public function getSeoKeywordsAttribute(): string
    {
        if ($this->meta_keywords) {
            return $this->meta_keywords;
        }
        if ($this->relationLoaded('tags') || $this->tags()->exists()) {
            $tagNames = $this->tags->pluck('name')->implode(', ');
            if ($tagNames) {
                return trim(($this->focus_keyword ? $this->focus_keyword . ', ' : '') . $tagNames);
            }
        }
        return trim(($this->focus_keyword ? $this->focus_keyword . ', ' : '') . 'blog, articles, memories, quotes, wisherpro');
    }

    /**
     * Effective Open Graph title.
     */
    public function getEffectiveOgTitleAttribute(): string
    {
        return $this->og_title ?: $this->seo_title;
    }

    /**
     * Effective Open Graph description.
     */
    public function getEffectiveOgDescriptionAttribute(): string
    {
        return $this->og_description ?: $this->seo_description;
    }

    /**
     * Effective Open Graph image URL.
     */
    public function getEffectiveOgImageUrlAttribute(): string
    {
        if ($this->og_image) {
            return asset('storage/' . $this->og_image);
        }
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('default.png');
    }

    /**
     * Estimated reading time in minutes.
     */
    public function getReadingTimeAttribute(): int
    {
        $words = str_word_count(strip_tags($this->content ?? ''));
        return max(1, (int) ceil($words / 200));
    }

    /**
     * Approximate word count.
     */
    public function getWordCountAttribute(): int
    {
        return str_word_count(strip_tags($this->content ?? ''));
    }

    /**
     * Compute a lightweight SEO readiness score (0-100) for admin reporting.
     */
    public function getSeoScoreAttribute(): int
    {
        $score = 0;
        $kw = strtolower(trim((string) $this->focus_keyword));
        $title = strtolower((string) ($this->meta_title ?: $this->title));
        $desc = (string) ($this->meta_description ?: $this->excerpt);
        $plainContent = strip_tags((string) $this->content);

        if ($kw !== '') {
            $score += 15;
            if (str_contains($title, $kw)) {
                $score += 15;
            }
            if ($desc && str_contains(strtolower($desc), $kw)) {
                $score += 15;
            }
            if (str_contains(strtolower($this->slug ?? ''), Str::slug($kw))) {
                $score += 10;
            }
            if (str_contains(strtolower($plainContent), $kw)) {
                $score += 10;
            }
        } else {
            // Partial credit when core metadata is present without focus keyword
            if ($this->meta_title) $score += 15;
            if ($this->meta_description) $score += 15;
        }

        if (mb_strlen($this->meta_description ?? '') >= 120 && mb_strlen($this->meta_description ?? '') <= 165) {
            $score += 10;
        }
        if ($this->word_count >= 300) {
            $score += 10;
        }
        if ($this->image && $this->image_alt) {
            $score += 10;
        }
        if (preg_match('/<h[23][^>]*>/i', (string) $this->content)) {
            $score += 5;
        }

        return min(100, $score);
    }

    /**
     * Whether this blog should be indexed by search engines.
     */
    public function getIsIndexableAttribute(): bool
    {
        $robots = strtolower((string) ($this->meta_robots ?: 'index, follow'));
        return !str_contains($robots, 'noindex');
    }
}
