<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GameRequest;
use App\Models\Category;
use App\Models\Game;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GameController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $games = Game::with('category')
            ->when($search !== '', fn ($query) => $query->where('title', 'like', '%' . $search . '%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.games.index', compact('games', 'search'));
    }

    public function create(): View
    {
        return view('admin.games.create', [
            'game' => new Game(['status' => Game::STATUS_DRAFT]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(GameRequest $request): RedirectResponse
    {
        $game = new Game($this->payload($request));
        $game->slug = UniqueSlug::make(Game::class, $game->title);
        $game->save();

        return redirect()->route('admin.games.index')->with('success', 'Game created.');
    }

    public function edit(Game $game): View
    {
        return view('admin.games.edit', [
            'game' => $game,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(GameRequest $request, Game $game): RedirectResponse
    {
        $game->fill($this->payload($request, $game));

        if ($game->isDirty('title')) {
            $game->slug = UniqueSlug::make(Game::class, $game->title, $game->id);
        }

        $game->save();

        return redirect()->route('admin.games.index')->with('success', 'Game updated.');
    }

    public function destroy(Game $game): RedirectResponse
    {
        $this->deleteStoredCover($game->cover_image_path);
        $game->delete(); // its reviews are removed by the database cascade

        return redirect()->route('admin.games.index')->with('success', 'Game deleted.');
    }

    private function payload(GameRequest $request, ?Game $game = null): array
    {
        return [
            'category_id' => $request->integer('category_id'),
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'developer_name' => $request->input('developer_name'),
            'play_url' => $request->filled('play_url') ? trim($request->input('play_url')) : null,
            'is_featured' => $request->boolean('is_featured'),
            'status' => $request->input('status'),
            'cover_image_path' => $this->resolveCover($request, $game),
        ];
    }

    /** Uploaded file wins, then a pasted URL, then "remove", otherwise keep what we have. */
    private function resolveCover(GameRequest $request, ?Game $game): ?string
    {
        $current = $game?->cover_image_path;

        if ($request->hasFile('cover_image')) {
            $this->deleteStoredCover($current);

            return $request->file('cover_image')->store('covers', 'public');
        }

        if ($request->filled('cover_url')) {
            $url = $request->input('cover_url');

            if ($current !== $url) {
                $this->deleteStoredCover($current);
            }

            return $url;
        }

        if ($request->boolean('remove_cover')) {
            $this->deleteStoredCover($current);

            return null;
        }

        return $current;
    }

    private function deleteStoredCover(?string $path): void
    {
        if ($path && ! Str::startsWith($path, ['http://', 'https://'])) {
            Storage::disk('public')->delete($path);
        }
    }
}
