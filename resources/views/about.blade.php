@extends('layouts.portal')

@section('title', 'About')

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-12">
        <h1 class="text-3xl font-extrabold text-white">About IndieHub</h1>
        <p class="mt-4 text-zinc-300">
            IndieHub is a small portal for discovering and playing indie games right in your browser.
            Every game is listed by an administrator, and every review is checked before it appears.
        </p>

        <div class="mt-10 grid gap-6 sm:grid-cols-3">
            <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-5">
                <p class="text-2xl font-extrabold text-violet-400">1</p>
                <h2 class="mt-2 font-bold text-white">Browse</h2>
                <p class="mt-1 text-sm text-zinc-400">Search by title or filter by category. Sort by newest, top rated or A-Z.</p>
            </div>
            <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-5">
                <p class="text-2xl font-extrabold text-violet-400">2</p>
                <h2 class="mt-2 font-bold text-white">Play</h2>
                <p class="mt-1 text-sm text-zinc-400">Open a game page and press Play. No download is needed.</p>
            </div>
            <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-5">
                <p class="text-2xl font-extrabold text-violet-400">3</p>
                <h2 class="mt-2 font-bold text-white">Review</h2>
                <p class="mt-1 text-sm text-zinc-400">Create a free account, rate the game and leave a comment. An admin approves it before it goes public.</p>
            </div>
        </div>

        <h2 class="mt-12 text-xl font-bold text-white">Why reviews wait for approval</h2>
        <p class="mt-2 text-zinc-300">
            Moderation keeps the comments helpful and respectful for players and developers.
            You can always see your own pending review while you are logged in.
        </p>

        <p class="mt-10 text-sm text-zinc-500">
            This site is a university Laravel project. Games marked "(Sample)" are demonstration listings.
        </p>
    </div>
@endsection
