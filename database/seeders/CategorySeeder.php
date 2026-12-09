<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'action' => ['Action', 'Fast, reflex-based games.'],
            'adventure' => ['Adventure', 'Explore worlds and follow stories.'],
            'puzzle' => ['Puzzle', 'Think your way to the solution.'],
            'platformer' => ['Platformer', 'Run, jump and reach the finish.'],
            'racing' => ['Racing', 'Speed and competition.'],
            'typing' => ['Typing', 'Games played with your keyboard skills.'],
        ];

        foreach ($categories as $slug => [$name, $description]) {
            Category::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'description' => $description]
            );
        }
    }
}
