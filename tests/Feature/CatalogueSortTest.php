<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogueSortTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_games_can_be_sorted_by_rating_and_by_title(): void
    {
        $zeta = Game::factory()->create(['title' => 'Zeta Hero']);
        $alpha = Game::factory()->create(['title' => 'Alpha Hero']);

        Review::factory()->approved()->create(['game_id' => $zeta->id, 'rating' => 5]);
        Review::factory()->approved()->create(['game_id' => $alpha->id, 'rating' => 2]);

        $this->get('/games?sort=top')->assertOk()->assertSeeInOrder(['Zeta Hero', 'Alpha Hero']);
        $this->get('/games?sort=title')->assertOk()->assertSeeInOrder(['Alpha Hero', 'Zeta Hero']);
        $this->get('/games?sort=newest')->assertOk()->assertSeeInOrder(['Alpha Hero', 'Zeta Hero']);
    }

    public function test_unknown_sort_value_falls_back_to_newest(): void
    {
        Game::factory()->create(['title' => 'Fallback Game']);

        $this->get('/games?sort=drop-table')->assertOk()->assertSee('Fallback Game');
    }

    public function test_unapproved_reviews_do_not_change_the_rating_order(): void
    {
        $quiet = Game::factory()->create(['title' => 'Quiet Game']);
        $loud = Game::factory()->create(['title' => 'Loud Game']);

        Review::factory()->approved()->create(['game_id' => $quiet->id, 'rating' => 4]);
        Review::factory()->create(['game_id' => $loud->id, 'rating' => 5]); // pending

        $this->get('/games?sort=top')->assertSeeInOrder(['Quiet Game', 'Loud Game']);
    }
}
