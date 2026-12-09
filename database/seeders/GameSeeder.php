<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Game;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    /** Clearly marked sample listings so the site is not empty during demos. */
    public function run(): void
    {
        $samples = [
            ['neon-dash-sample', 'Neon Dash (Sample)', 'racing', true],
            ['block-brain-sample', 'Block Brain (Sample)', 'puzzle', true],
            ['pixel-hopper-sample', 'Pixel Hopper (Sample)', 'platformer', true],
            ['key-storm-sample', 'Key Storm (Sample)', 'typing', false],
            ['lost-lantern-sample', 'Lost Lantern (Sample)', 'adventure', false],
            ['star-guard-sample', 'Star Guard (Sample)', 'action', false],
        ];

        foreach ($samples as [$slug, $title, $categorySlug, $featured]) {
            $category = Category::where('slug', $categorySlug)->first();

            if (! $category) {
                continue;
            }

            Game::firstOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $category->id,
                    'title' => $title,
                    'description' => 'This is a sample listing used to demonstrate the IndieHub catalogue. '
                        . 'Replace or delete it from the admin dashboard.',
                    'developer_name' => 'IndieHub Demo Studio',
                    'is_featured' => $featured,
                    'status' => Game::STATUS_PUBLISHED,
                ]
            );
        }
    }
}
