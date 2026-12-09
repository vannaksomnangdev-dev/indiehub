@extends('layouts.admin')

@section('title', 'Reviews')

@section('content')
    <h1 class="text-2xl font-extrabold text-white">Review moderation</h1>

    <div class="mt-6 flex flex-wrap gap-2 text-sm">
        @foreach ($filters as $filter)
            <a href="{{ route('admin.reviews.index', ['status' => $filter]) }}"
               class="rounded-full border px-4 py-1.5 {{ $status === $filter ? 'border-violet-500 bg-violet-600 text-white' : 'border-zinc-700 text-zinc-300 hover:bg-zinc-800' }}">
                {{ ucfirst($filter) }}
            </a>
        @endforeach
    </div>

    <div class="mt-6 overflow-x-auto rounded-xl border border-zinc-800">
        <table class="min-w-full divide-y divide-zinc-800 text-sm">
            <thead class="bg-zinc-900 text-left text-zinc-400">
                <tr>
                    <th class="px-4 py-3">Game</th>
                    <th class="px-4 py-3">Player</th>
                    <th class="px-4 py-3">Rating</th>
                    <th class="px-4 py-3">Comment</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                @forelse ($reviews as $review)
                    <tr class="align-top">
                        <td class="px-4 py-3 font-semibold text-white">{{ $review->game->title }}</td>
                        <td class="px-4 py-3 text-zinc-300">{{ $review->user->name }}</td>
                        <td class="px-4 py-3">@include('partials.stars', ['rating' => $review->rating])</td>
                        <td class="max-w-xs px-4 py-3 text-zinc-300">{{ $review->comment }}</td>
                        <td class="px-4 py-3">@include('partials.status-badge', ['status' => $review->status])</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-3">
                                @if ($review->status !== 'approved')
                                    <form method="POST" action="{{ route('admin.reviews.approve', $review->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-emerald-400 hover:text-emerald-300">Approve</button>
                                    </form>
                                @endif
                                @if ($review->status !== 'rejected')
                                    <form method="POST" action="{{ route('admin.reviews.reject', $review->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-amber-400 hover:text-amber-300">Reject</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('admin.reviews.destroy', $review->id) }}"
                                      onsubmit="return confirm('Delete this review?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-zinc-400">No reviews in this list.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $reviews->links() }}</div>
@endsection
