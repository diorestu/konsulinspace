<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'Tips Bisnis',
        'Legalitas & PT',
        'Virtual Office',
        'Produktivitas Kerja',
        'Berita K-Space',
    ];

    protected $fillable = [
        'title',
        'slug',
        'category',
        'excerpt',
        'content',
        'featured_image',
        'author_name',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'status',
        'published_at',
        'is_featured',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
            'views_count' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Article $article) {
            if (empty($article->slug)) {
                $article->slug = static::generateUniqueSlug($article->title);
            }
            if ($article->status === 'published' && empty($article->published_at)) {
                $article->published_at = now();
            }
        });
    }

    /**
     * Generate a unique slug for the given title.
     */
    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'artikel';
        $slug = $baseSlug;
        $counter = 1;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$counter++;
        }

        return $slug;
    }

    public function getImageUrlAttribute(): string
    {
        if (empty($this->featured_image)) {
            return 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80';
        }

        if (str_starts_with($this->featured_image, 'http://') || str_starts_with($this->featured_image, 'https://')) {
            return $this->featured_image;
        }

        if (Storage::disk('public')->exists($this->featured_image)) {
            return Storage::disk('public')->url($this->featured_image);
        }

        return asset($this->featured_image);
    }

    public function getReadingTimeAttribute(): int
    {
        $words = str_word_count(strip_tags((string) $this->content));

        return max(1, (int) ceil($words / 200));
    }

    public function getFormattedPublishedDateAttribute(): string
    {
        $date = $this->published_at ?? $this->created_at;

        return $date ? $date->translatedFormat('d M Y') : '-';
    }

    /**
     * Render formatted HTML content safely even if plain text paragraphs were entered.
     */
    public function getFormattedContentAttribute(): string
    {
        $content = str_replace(["&nbsp;", "\xC2\xA0"], ' ', (string) $this->content);
        // If content already uses block-level HTML tags, return as-is; otherwise convert line breaks to paragraphs.
        if (preg_match('/<(p|h[1-6]|ul|ol|blockquote|div|table)\b/i', $content)) {
            return $content;
        }

        $paragraphs = preg_split('/\R{2,}/', trim($content));
        $html = array_map(function ($paragraph) {
            return '<p>'.nl2br(e(trim($paragraph))).'</p>';
        }, $paragraphs ?: []);

        return implode("\n", $html);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }
}
