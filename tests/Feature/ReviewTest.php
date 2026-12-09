<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_new_reviews_start_pending(): void
    {
        $game = Game::factory()->create();
        $player = $this->makePlayer();

        $this->actingAs($player)->post(route('reviews.store', $game->id), [
            'rating' => 4,
            'comment' => 'Fun little pending review text',
        ])->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'user_id' => $player->id,
            'game_id' => $game->id,
            'status' => 'pending',
        ]);
    }

    public function test_only_approved_reviews_are_public(): void
    {
        $game = Game::factory()->create();
        Review::factory()->approved()->create(['game_id' => $game->id, 'comment' => 'Approved comment visible']);
        Review::factory()->create(['game_id' => $game->id, 'comment' => 'Pending comment hidden']);
        Review::factory()->create(['game_id' => $game->id, 'comment' => 'Rejected comment hidden', 'status' => 'rejected']);

        $this->get('/games/' . $game->slug)
            ->assertSee('Approved comment visible')
            ->assertDontSee('Pending comment hidden')
            ->assertDontSee('Rejected comment hidden');
    }

    public function test_a_player_has_one_review_per_game(): void
    {
        $game = Game::factory()->create();
        $player = $this->makePlayer();

        $this->actingAs($player)->post(route('reviews.store', $game->id), ['rating' => 3, 'comment' => 'First version']);
        $this->actingAs($player)->post(route('reviews.store', $game->id), ['rating' => 5, 'comment' => 'Second version']);

        $this->assertSame(1, Review::where('user_id', $player->id)->where('game_id', $game->id)->count());
        $this->assertDatabaseHas('reviews', ['user_id' => $player->id, 'comment' => 'Second version', 'rating' => 5]);
    }

    public function test_editing_an_approved_review_sends_it_back_to_pending(): void
    {
        $game = Game::factory()->create();
        $player = $this->makePlayer();
        $review = Review::factory()->approved()->create(['user_id' => $player->id, 'game_id' => $game->id]);

        $this->actingAs($player)->post(route('reviews.store', $game->id), ['rating' => 2, 'comment' => 'Changed my mind']);

        $this->assertSame('pending', $review->fresh()->status);
    }

    public function test_rating_must_be_between_one_and_five(): void
    {
        $game = Game::factory()->create();

        $this->actingAs($this->makePlayer())
            ->post(route('reviews.store', $game->id), ['rating' => 9, 'comment' => 'Too generous'])
            ->assertSessionHasErrors('rating');

        $this->assertSame(0, Review::count());
    }

    public function test_a_player_cannot_delete_someone_elses_review(): void
    {
        $review = Review::factory()->approved()->create();

        $this->actingAs($this->makePlayer())
            ->delete(route('reviews.destroy', $review->id))
            ->assertForbidden();

        $this->assertDatabaseHas('reviews', ['id' => $review->id]);
    }

    public function test_a_player_can_delete_their_own_review(): void
    {
        $player = $this->makePlayer();
        $review = Review::factory()->create(['user_id' => $player->id]);

        $this->actingAs($player)->delete(route('reviews.destroy', $review->id))->assertRedirect();

        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);
    }

    public function test_admin_can_approve_a_review(): void
    {
        $review = Review::factory()->create();

        $this->actingAs($this->makeAdmin())
            ->patch(route('admin.reviews.approve', $review->id))
            ->assertRedirect();

        $this->assertSame('approved', $review->fresh()->status);
    }

    public function test_players_cannot_moderate_reviews(): void
    {
        $review = Review::factory()->create();

        $this->actingAs($this->makePlayer())
            ->patch(route('admin.reviews.approve', $review->id))
            ->assertForbidden();

        $this->assertSame('pending', $review->fresh()->status);
    }
}
