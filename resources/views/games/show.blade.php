@extends('layouts.portal')

@section('title', $game->title)

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-10">
        <a href="{{ route('games.index') }}" class="text-sm text-zinc-400 hover:text-white">&larr; All games</a>

        <div class="mt-4 grid gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <div class="aspect-video w-full overflow-hidden rounded-xl border border-zinc-800 bg-zinc-800">
                    @if ($game->cover_url)
                        <img src="{{ $game->cover_url }}" alt="{{ $game->title }} cover" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full w-full items-center justify-center bg-violet-900/40 text-7xl font-extrabold text-violet-300">
                            {{ mb_strtoupper(mb_substr($game->title, 0, 1)) }}
                        </div>
                    @endif
                </div>

                <h1 class="mt-6 text-3xl font-extrabold text-white">{{ $game->title }}</h1>
                <p class="mt-4 whitespace-pre-line text-zinc-300">{{ $game->description }}</p>
            </div>

            <aside class="h-fit space-y-4 rounded-xl border border-zinc-800 bg-zinc-900 p-6">
                <div>
                    <p class="text-xs uppercase tracking-wide text-zinc-500">Category</p>
                    <a href="{{ route('games.index', ['category' => $game->category->slug]) }}"
                       class="font-semibold text-violet-300 hover:text-violet-200">{{ $game->category->name }}</a>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wide text-zinc-500">Developer</p>
                    <p class="font-semibold text-white">{{ $game->developer_name }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wide text-zinc-500">Rating</p>
                    @if ($reviews->isNotEmpty())
                        <p class="font-semibold text-white">
                            @include('partials.stars', ['rating' => $averageRating])
                            {{ number_format($averageRating, 1) }}
                            <span class="text-sm font-normal text-zinc-400">({{ $reviews->count() }} {{ \Illuminate\Support\Str::plural('review', $reviews->count()) }})</span>
                        </p>
                    @else
                        <p class="text-zinc-400">No ratings yet</p>
                    @endif
                </div>

                @if (filled($game->play_url))
                    <a href="{{ route('games.play', $game->slug) }}"
                       class="block rounded-lg bg-violet-600 px-4 py-3 text-center font-semibold text-white hover:bg-violet-500">
                        &#9654; Play now
                    </a>
                @else
                    <p class="rounded-lg border border-zinc-700 px-4 py-3 text-center text-sm text-zinc-400">
                        Playable version coming soon
                    </p>
                @endif
            </aside>
        </div>

        {{-- ---------------- Reviews ---------------- --}}
        <section class="mt-12 grid gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <h2 class="text-2xl font-bold text-white">Reviews</h2>

                @if ($reviews->isEmpty())
                    <div class="mt-4 rounded-xl border border-dashed border-zinc-700 p-8 text-center text-zinc-400">
                        No approved reviews yet. Be the first to review this game!
                    </div>
                @else
                    <div class="mt-4 space-y-4">
                        @foreach ($reviews as $review)
                            <article class="rounded-xl border border-zinc-800 bg-zinc-900 p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="font-semibold text-white">{{ $review->user->name }}</p>
                                    @include('partials.stars', ['rating' => $review->rating])
                                </div>
                                <p class="mt-2 whitespace-pre-line text-zinc-300">{{ $review->comment }}</p>
                                <p class="mt-2 text-xs text-zinc-500">{{ $review->created_at->diffForHumans() }}</p>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>

            <div>
                <h2 class="text-2xl font-bold text-white">{{ $myReview ? 'Your review' : 'Write a review' }}</h2>

                @auth
                    @php
                        $input = 'mt-1 block w-full rounded-lg border-zinc-700 bg-zinc-800 text-zinc-100 placeholder-zinc-500 focus:border-violet-500 focus:ring-violet-500';
                    @endphp

                    @if ($myReview)
                        <p class="mt-2 text-sm text-zinc-400">
                            Status: @include('partials.status-badge', ['status' => $myReview->status])
                            @if ($myReview->status === 'pending')
                                <span class="block pt-1">Only you can see it until an admin approves it.</span>
                            @endif
                        </p>
                    @endif

                    <form method="POST" action="{{ route('reviews.store', $game->id) }}"
                          class="mt-4 space-y-4 rounded-xl border border-zinc-800 bg-zinc-900 p-5">
                        @csrf

                        <div>
                            <label for="rating" class="text-sm font-medium text-zinc-300">Rating</label>
                            <select id="rating" name="rating" class="{{ $input }}" required>
                                <option value="">Choose...</option>
                                @for ($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}" @selected((int) old('rating', $myReview?->rating) === $i)>{{ $i }} - {{ str_repeat('★', $i) }}</option>
                                @endfor
                            </select>
                            @error('rating') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="comment" class="text-sm font-medium text-zinc-300">Comment</label>
                            <textarea id="comment" name="comment" rows="4" maxlength="1000" class="{{ $input }}" required>{{ old('comment', $myReview?->comment) }}</textarea>
                            @error('comment') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
                        </div>

                        @if ($myReview && $myReview->status === 'approved')
                            <p class="text-xs text-amber-300">Editing an approved review sends it back for approval.</p>
                        @endif

                        <button type="submit"
                                class="w-full rounded-lg bg-violet-600 px-4 py-2 text-sm font-semibold text-white hover:bg-violet-500">
                            {{ $myReview ? 'Update review' : 'Submit review' }}
                        </button>
                    </form>

                    @if ($myReview)
                        <form method="POST" action="{{ route('reviews.destroy', $myReview->id) }}" class="mt-3"
                              onsubmit="return confirm('Delete your review?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-red-400 hover:text-red-300">Delete my review</button>
                        </form>
                    @endif
                @else
                    <div class="mt-4 rounded-xl border border-zinc-800 bg-zinc-900 p-5 text-sm text-zinc-300">
                        <a href="{{ route('login') }}" class="font-semibold text-violet-300 hover:text-violet-200">Log in</a>
                        or
                        <a href="{{ route('register') }}" class="font-semibold text-violet-300 hover:text-violet-200">register</a>
                        to leave a review.
                    </div>
                @endauth
            </div>
        </section>
    </div>
@endsection
