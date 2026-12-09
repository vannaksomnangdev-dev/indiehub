<?php

namespace App\Support;

use Illuminate\Support\Str;

class UniqueSlug
{
    /**
     * Build a URL slug from $text that is unique in the model's "slug" column.
     * Example: "Space Run" -> "space-run", and a second one -> "space-run-2".
     */
    public static function make(string $modelClass, string $text, ?int $ignoreId = null): string
    {
        $base = Str::slug($text) ?: 'item';
        $slug = $base;
        $counter = 2;

        while (
            $modelClass::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
