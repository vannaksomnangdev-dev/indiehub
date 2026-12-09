<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Game;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_admin_can_create_a_category(): void
    {
        $this->actingAs($this->makeAdmin())
            ->post(route('admin.categories.store'), ['name' => 'Roguelike', 'description' => 'Run-based games'])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['name' => 'Roguelike', 'slug' => 'roguelike']);
    }

    public function test_a_category_with_games_cannot_be_deleted(): void
    {
        $category = Category::factory()->create();
        Game::factory()->create(['category_id' => $category->id]);

        $this->actingAs($this->makeAdmin())
            ->delete(route('admin.categories.destroy', $category->id))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_an_empty_category_can_be_deleted(): void
    {
        $category = Category::factory()->create();

        $this->actingAs($this->makeAdmin())
            ->delete(route('admin.categories.destroy', $category->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }
}
