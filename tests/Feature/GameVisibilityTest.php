<?php

namespace Tests\Feature;

use App\Models\Game;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GameVisibilityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_published_games_are_visible_to_guests(): void
    {
        $game = Game::factory()->create(['title' => 'Visible Test Game']);

        $this->get('/games')->assertOk()->assertSee('Visible Test Game');
        $this->get('/games/' . $game->slug)->assertOk()->assertSee('Visible Test Game');
    }

    public function test_draft_games_are_hidden_from_the_public(): void
    {
        $game = Game::factory()->draft()->create(['title' => 'Secret Draft Game']);

        $this->get('/games')->assertOk()->assertDontSee('Secret Draft Game');
        $this->get('/')->assertOk()->assertDontSee('Secret Draft Game');
        $this->get('/games/' . $game->slug)->assertNotFound();
        $this->get('/games/' . $game->slug . '/play')->assertNotFound();
    }

    public function test_play_page_needs_a_play_url(): void
    {
        $without = Game::factory()->create(['play_url' => null]);
        $with = Game::factory()->create(['play_url' => 'https://example.com/play']);

        $this->get('/games/' . $without->slug . '/play')->assertNotFound();
        $this->get('/games/' . $with->slug . '/play')->assertOk();
    }

    public function test_search_filters_by_title(): void
    {
        Game::factory()->create(['title' => 'Alpha Runner']);
        Game::factory()->create(['title' => 'Beta Puzzle']);

        $this->get('/games?q=Alpha')->assertOk()->assertSee('Alpha Runner')->assertDontSee('Beta Puzzle');
    }
}
