<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Game;
use App\Models\Review;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'games' => Game::count(),
                'published' => Game::published()->count(),
                'categories' => Category::count(),
                'reviews' => Review::count(),
                'pending' => Review::where('status', Review::STATUS_PENDING)->count(),
                'users' => User::count(),
            ],
            'latestGames' => Game::with('category')->latest()->take(5)->get(),
            'pendingReviews' => Review::with(['user', 'game'])
                ->where('status', Review::STATUS_PENDING)
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
