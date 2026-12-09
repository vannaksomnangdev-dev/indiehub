<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featured = Game::published()
            ->where('is_featured', true)
            ->with('category')
            ->withApprovedRating()
            ->latest()
            ->take(6)
            ->get();

        $latest = Game::published()
            ->with('category')
            ->withApprovedRating()
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact('featured', 'latest'));
    }
}
