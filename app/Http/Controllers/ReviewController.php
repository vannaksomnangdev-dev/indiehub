<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Game;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReviewController extends Controller
{
    /**
     * Create OR update the signed-in player's review for this game.
     * One review per player per game. Every save goes back to "pending".
     */
    public function store(StoreReviewRequest $request, Game $game): RedirectResponse
    {
        abort_unless($game->isPublished(), 404);

        $userId = $request->user()->id;

        $review = Review::where('user_id', $userId)
            ->where('game_id', $game->id)
            ->first() ?? new Review();

        // Sensitive fields are set explicitly here, never from request input.
        $review->user_id = $userId;
        $review->game_id = $game->id;
        $review->rating = (int) $request->validated('rating');
        $review->comment = $request->validated('comment');
        $review->status = Review::STATUS_PENDING;
        $review->save();

        return redirect()
            ->route('games.show', $game->slug)
            ->with('success', 'Thanks! Your review was saved and is waiting for approval.');
    }

    public function destroy(Request $request, Review $review): RedirectResponse
    {
        Gate::authorize('delete', $review);

        $slug = $review->game->slug;
        $review->delete();

        return redirect()
            ->route('games.show', $slug)
            ->with('success', 'Your review was deleted.');
    }
}
