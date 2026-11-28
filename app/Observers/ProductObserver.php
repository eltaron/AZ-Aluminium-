<?php

namespace App\Observers;

use App\Models\Product;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ProductObserver
{
    private const LOCALE_PRIORITY = ['en', 'nl', 'de', 'fr', 'ar', 'tr'];

    public function saving(Product $product): void
    {
        // Keep an existing slug so editing a product never changes its public URL.
        if (blank($product->slug)) {
            $product->slug = $this->resolveSlug($product);
        }

        if ($product->sort_order === null) {
            $product->sort_order = 0;
        }
    }

    public function creating(Product $product): void
    {
        $this->saving($product);
    }

    public function updating(Product $product): void
    {
        $this->saving($product);
    }

    private function resolveSlug(Product $product): string
    {
        $raw = $product->getAttributes()['name'] ?? null;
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
            $slug = 'product-' . Str::lower(Str::random(6));
        }

        return $this->makeUnique($product, $slug);
    }

    private function makeUnique(Product $product, string $slug): string
    {
        $query = $this->slugQuery()->where('slug', $slug);

        if ($product->exists) {
            $query->where('id', '<>', $product->getKey());
        }

        if (! $query->exists()) {
            return $slug;
        }

        $base = Str::limit($slug, 176, '');
        $suffix = 2;

        while (true) {
            $candidate = $base . '-' . $suffix;

            $clash = $this->slugQuery()->where('slug', $candidate);

            if ($product->exists) {
                $clash->where('id', '<>', $product->getKey());
            }

            if (! $clash->exists()) {
                return $candidate;
            }

            $suffix++;
        }
    }

    private function slugQuery()
    {
        return in_array(SoftDeletes::class, class_uses_recursive(Product::class), true)
            ? Product::withTrashed()
            : Product::query();
    }
}
