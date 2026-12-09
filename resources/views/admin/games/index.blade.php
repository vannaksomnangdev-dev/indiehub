@extends('layouts.admin')

@section('title', 'Games')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-extrabold text-white">Games</h1>
        <a href="{{ route('admin.games.create') }}"
           class="rounded-lg bg-violet-600 px-4 py-2 text-sm font-semibold text-white hover:bg-violet-500">+ New game</a>
    </div>

    <form method="GET" action="{{ route('admin.games.index') }}" class="mt-6 flex max-w-md gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Search by title..."
               class="block w-full rounded-lg border-zinc-700 bg-zinc-800 text-zinc-100 placeholder-zinc-500 focus:border-violet-500 focus:ring-violet-500">
        <button type="submit" class="rounded-lg border border-zinc-700 px-4 py-2 text-sm text-zinc-200 hover:bg-zinc-800">Search</button>
    </form>

    <div class="mt-6 overflow-x-auto rounded-xl border border-zinc-800">
        <table class="min-w-full divide-y divide-zinc-800 text-sm">
            <thead class="bg-zinc-900 text-left text-zinc-400">
                <tr>
                    <th class="px-4 py-3">Title</th>
                    <th class="px-4 py-3">Category</th>
                    <th class="px-4 py-3">Developer</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Featured</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                @forelse ($games as $game)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-white">{{ $game->title }}</td>
                        <td class="px-4 py-3 text-zinc-300">{{ $game->category->name }}</td>
                        <td class="px-4 py-3 text-zinc-300">{{ $game->developer_name }}</td>
                        <td class="px-4 py-3">@include('partials.status-badge', ['status' => $game->status])</td>
                        <td class="px-4 py-3 text-zinc-300">{{ $game->is_featured ? 'Yes' : 'No' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-3">
                                @if ($game->isPublished())
                                    <a href="{{ route('games.show', $game->slug) }}" target="_blank" class="text-zinc-300 hover:text-white">View</a>
                                @endif
                                <a href="{{ route('admin.games.edit', $game->id) }}" class="text-violet-300 hover:text-violet-200">Edit</a>
                                <form method="POST" action="{{ route('admin.games.destroy', $game->id) }}"
                                      onsubmit="return confirm('Delete this game and all of its reviews?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-zinc-400">No games found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $games->links() }}</div>
@endsection
