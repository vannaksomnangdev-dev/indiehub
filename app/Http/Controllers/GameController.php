<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GameController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('category', ''));
        $sort = in_array($request->query('sort'), ['newest', 'top', 'title'], true)
            ? $request->query('sort')
            : 'newest';

        $games = Game::published()
            ->with('category')
            ->withApprovedRating()
            ->when($search !== '', fn ($query) => $query->where('title', 'like', '%' . $search . '%'))
            ->when($categorySlug !== '', fn ($query) => $query->whereHas(
                'category',
                fn ($category) => $category->where('slug', $categorySlug)
            ))
            ->when($sort === 'newest', fn ($query) => $query->latest()->orderByDesc('id'))
            ->when($sort === 'top', fn ($query) => $query->orderByDesc('approved_rating')->orderByDesc('id'))
            ->when($sort === 'title', fn ($query) => $query->orderBy('title'))
            ->paginate(9)
            ->withQueryString();

        return view('games.index', [
            'games' => $games,
            'categories' => Category::orderBy('name')->get(),
            'search' => $search,
            'categorySlug' => $categorySlug,
            'sort' => $sort,
        ]);
    }

    public function show(Request $request, Game $game): View
    {
        abort_unless($game->isPublished(), 404);

        $game->load('category');

        $reviews = $game->approvedReviews()
            ->with('user:id,name')
            ->latest()
            ->get();

        $myReview = $request->user()
            ? $game->reviews()->where('user_id', $request->user()->id)->first()
            : null;

        return view('games.show', [
            'game' => $game,
            'reviews' => $reviews,
            'averageRating' => $reviews->avg('rating'),
            'myReview' => $myReview,
        ]);
    }

    public function play(Game $game): View
    {
        abort_unless($game->isPublished() && filled($game->play_url), 404);

        return view('games.play', ['game' => $game]);
    }
}
