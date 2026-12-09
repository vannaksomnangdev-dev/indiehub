@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-2xl font-extrabold text-white">Dashboard</h1>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @php
            $cards = [
                ['Games', $stats['games'], $stats['published'] . ' published'],
                ['Categories', $stats['categories'], null],
                ['Reviews', $stats['reviews'], $stats['pending'] . ' pending'],
                ['Users', $stats['users'], null],
            ];
        @endphp
        @foreach ($cards as [$label, $value, $note])
            <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-5">
                <p class="text-sm text-zinc-400">{{ $label }}</p>
                <p class="mt-1 text-3xl font-extrabold text-white">{{ $value }}</p>
                @if ($note)
                    <p class="mt-1 text-xs text-zinc-500">{{ $note }}</p>
                @endif
            </div>
        @endforeach
    </div>

    <div class="mt-10 grid gap-8 lg:grid-cols-2">
        <section>
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-lg font-bold text-white">Reviews waiting for approval</h2>
                <a href="{{ route('admin.reviews.index') }}" class="text-sm text-violet-300 hover:text-violet-200">Moderate</a>
            </div>
            @forelse ($pendingReviews as $review)
                <div class="mb-3 rounded-xl border border-zinc-800 bg-zinc-900 p-4 text-sm">
                    <p class="font-semibold text-white">{{ $review->game->title }}
                        <span class="font-normal text-zinc-400">by {{ $review->user->name }}</span></p>
                    <p class="mt-1 text-zinc-300">{{ \Illuminate\Support\Str::limit($review->comment, 120) }}</p>
                </div>
            @empty
                <p class="rounded-xl border border-dashed border-zinc-700 p-6 text-center text-sm text-zinc-400">Nothing waiting. Nice!</p>
            @endforelse
        </section>

        <section>
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-lg font-bold text-white">Latest games</h2>
                <a href="{{ route('admin.games.create') }}" class="text-sm text-violet-300 hover:text-violet-200">+ New game</a>
            </div>
            @forelse ($latestGames as $game)
                <div class="mb-3 flex items-center justify-between rounded-xl border border-zinc-800 bg-zinc-900 p-4 text-sm">
                    <div>
                        <p class="font-semibold text-white">{{ $game->title }}</p>
                        <p class="text-zinc-400">{{ $game->category->name }}</p>
                    </div>
                    @include('partials.status-badge', ['status' => $game->status])
                </div>
            @empty
                <p class="rounded-xl border border-dashed border-zinc-700 p-6 text-center text-sm text-zinc-400">No games yet.</p>
            @endforelse
        </section>
    </div>
@endsection
