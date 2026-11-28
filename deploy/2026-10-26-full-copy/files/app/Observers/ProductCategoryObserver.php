<?php

namespace App\Observers;

use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ProductCategoryObserver
{
    private const LOCALE_PRIORITY = ['en', 'nl', 'de', 'fr', 'ar', 'tr'];

    public function saving(ProductCategory $category): void
    {
        $category->slug = $this->resolveSlug($category);

        if ($category->sort_order === null) {
            $category->sort_order = 0;
        }
    }

    public function creating(ProductCategory $category): void
    {
        $this->saving($category);
    }

    public function updating(ProductCategory $category): void
    {
        $this->saving($category);
    }

    private function resolveSlug(ProductCategory $category): string
    {
        $raw = $category->getAttributes()['name'] ?? null;
        $decoded = is_string($raw) ? json_decode($raw, true) : (array) ($raw ?? []);
        $decoded = is_array($decoded) ? $decoded : [];

        $base = null;
        foreach (self::LOCALE_PRIORITY as $locale) {
            if (filled($decoded[$locale] ?? null)) {
                $base = (string) $decoded[$locale];
                break;
            }
        }

        if ($base === null) {
            foreach ($decoded as $value) {
                if (filled($value) && ! is_array($value)) {
                    $base = (string) $value;
                    break;
                }
            }
        }

        $slug = Str::limit((string) Str::slug($base ?? ''), 180, '');

        if ($slug === '') {
            $slug = 'category-' . Str::lower(Str::random(6));
        }

        return $this->makeUnique($category, $slug);
    }

    private function makeUnique(ProductCategory $category, string $slug): string
    {
        $query = $this->slugQuery()->where('slug', $slug);

        if ($category->exists) {
            $query->where('id', '<>', $category->getKey());
        }

        if (! $query->exists()) {
            return $slug;
        }

        $base = Str::limit($slug, 176, '');
        $suffix = 2;

        while (true) {
            $candidate = $base . '-' . $suffix;

            $clash = $this->slugQuery()->where('slug', $candidate);

            if ($category->exists) {
                $clash->where('id', '<>', $category->getKey());
            }

            if (! $clash->exists()) {
                return $candidate;
            }

            $suffix++;
        }
    }

    private function slugQuery()
    {
        return in_array(SoftDeletes::class, class_uses_recursive(ProductCategory::class), true)
            ? ProductCategory::withTrashed()
            : ProductCategory::query();
    }
}