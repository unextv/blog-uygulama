<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'title_tr',
        'title_en',
        'slug_tr',
        'slug_en',
        'excerpt_tr',
        'excerpt_en',
        'content_tr',
        'content_en',
        'featured_image',
        'meta_title_tr',
        'meta_title_en',
        'meta_description_tr',
        'meta_description_en',
        'tags',
        'is_published',
        'is_featured',
        'published_at',
        'view_count',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
        'view_count' => 'integer',
        'tags' => 'array',
    ];

        public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

        public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

        public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

        public function approvedComments(): HasMany
    {
        return $this->hasMany(Comment::class)->where('is_approved', true);
    }

        public function scopePublished($query)
    {
        return $query->where('is_published', true)
                    ->whereNotNull('published_at')
                    ->where('published_at', '<=', now());
    }

        public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

        public function scopeLatest($query)
    {
        return $query->orderBy('published_at', 'desc');
    }

        public function scopeHasEnglish($query)
    {
        return $query->whereNotNull('title_en')
                    ->where('title_en', '!=', '')
                    ->whereNotNull('content_en')
                    ->where('content_en', '!=', '')
                    ->whereNotNull('slug_en')
                    ->where('slug_en', '!=', '');
    }

        public function scopeHasTurkish($query)
    {
        return $query->whereNotNull('title_tr')
                    ->where('title_tr', '!=', '')
                    ->whereNotNull('content_tr')
                    ->where('content_tr', '!=', '')
                    ->whereNotNull('slug_tr')
                    ->where('slug_tr', '!=', '');
    }

        public function getTitle(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        if ($locale === 'en' && !empty($this->title_en)) {
            return $this->title_en;
        }

        return $this->title_tr ?? 'Başlık Bulunamadı';
    }

        public function getContent(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        if ($locale === 'en' && !empty($this->content_en)) {
            return $this->content_en;
        }

        return $this->content_tr ?? '';
    }

        public function getExcerpt(?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();

        if ($locale === 'en' && $this->excerpt_en) {
            return $this->excerpt_en;
        }

        return $this->excerpt_tr;
    }

        public function getSlug(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        if ($locale === 'en' && !empty($this->slug_en)) {
            return $this->slug_en;
        }

        return $this->slug_tr ?? 'post-slug';
    }

        public function getMetaTitle(?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();

        if ($locale === 'en' && $this->meta_title_en) {
            return $this->meta_title_en;
        }

        return $this->meta_title_tr;
    }

        public function getMetaDescription(?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();

        if ($locale === 'en' && $this->meta_description_en) {
            return $this->meta_description_en;
        }

        return $this->meta_description_tr;
    }

        public function getTranslation(string $field, string $locale = null)
    {
        $locale = $locale ?? app()->getLocale();
        $fieldName = "{$field}_{$locale}";
        if (!empty($this->{$fieldName})) {
            return $this->{$fieldName};
        }
        $fallbackLocale = $locale === 'en' ? 'tr' : 'en';
        $fallbackField = "{$field}_{$fallbackLocale}";

        if (!empty($this->{$fallbackField})) {
            return $this->{$fallbackField};
        }
        if ($field === 'title') {
            return "Yazı #{$this->id}";
        }

        return null;
    }

        public function incrementViewCount(): void
    {
        $this->increment('view_count');
    }

        public function getTruncatedContent(int $limit = 200, ?string $locale = null): string
    {
        $content = $this->getContent($locale);
        return truncateText(strip_tags($content), $limit);
    }

        public function getImageUrl(): string
    {
        return get_image($this->featured_image);
    }
}
