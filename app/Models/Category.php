<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name_tr',
        'name_en',
        'slug_tr',
        'slug_en',
        'description_tr',
        'description_en',
        'image',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

        public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

        public function publishedPosts(): HasMany
    {
        return $this->hasMany(Post::class)->published();
    }

        public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

        public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name_tr');
    }

        public function scopeHasEnglish($query)
    {
        return $query->whereNotNull('name_en')
                    ->where('name_en', '!=', '')
                    ->whereNotNull('slug_en')
                    ->where('slug_en', '!=', '');
    }

        public function scopeHasTurkish($query)
    {
        return $query->whereNotNull('name_tr')
                    ->where('name_tr', '!=', '')
                    ->whereNotNull('slug_tr')
                    ->where('slug_tr', '!=', '');
    }

        public function getName(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        if ($locale === 'en' && !empty($this->name_en)) {
            return $this->name_en;
        }

        if ($locale === 'tr' && !empty($this->name_tr)) {
            return $this->name_tr;
        }
        $fallbackLocale = $locale === 'en' ? 'tr' : 'en';
        $fallbackField = "name_{$fallbackLocale}";

        if (!empty($this->{$fallbackField})) {
            return $this->{$fallbackField};
        }
        return "Kategori #{$this->id}";
    }

        public function getDescription(?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        if ($locale === 'en' && !empty($this->description_en)) {
            return $this->description_en;
        }

        if ($locale === 'tr' && !empty($this->description_tr)) {
            return $this->description_tr;
        }

        return null;
    }

        public function getSlug(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        if ($locale === 'en' && !empty($this->slug_en)) {
            return $this->slug_en;
        }

        if ($locale === 'tr' && !empty($this->slug_tr)) {
            return $this->slug_tr;
        }
        $fallbackLocale = $locale === 'en' ? 'tr' : 'en';
        $fallbackField = "slug_{$fallbackLocale}";

        if (!empty($this->{$fallbackField})) {
            return $this->{$fallbackField};
        }
        return (string) $this->id;
    }

        public function getAvailableLanguages(): array
    {
        $languages = [];
        if (!empty($this->name_tr)) {
            $languages[] = 'tr';
        }

        if (!empty($this->name_en)) {
            $languages[] = 'en';
        }

        return $languages;
    }

        public function isAvailableInLanguage(string $locale): bool
    {
        if ($locale === 'tr') {
            return !empty($this->name_tr);
        }

        if ($locale === 'en') {
            return !empty($this->name_en);
        }

        return false;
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
        if ($field === 'name') {
            return "Kategori #{$this->id}";
        }

        return null;
    }
}
