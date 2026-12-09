@extends('layouts.portal')

@section('title', 'Home')

@section('content')
    <section class="border-b border-zinc-800 bg-zinc-900">
        <div class="mx-auto max-w-6xl px-4 py-16 text-center">
            <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl">
                Discover indie games you can <span class="text-violet-400">play in your browser</span>
            </h1>
            <p class="mx-auto mt-4 max-w-2xl text-zinc-400">
                Browse small games made by independent developers, read reviews and share your own rating.
            </p>
            <form action="{{ route('games.index') }}" method="GET" class="mx-auto mt-8 flex max-w-xl gap-2">
                <input type="search" name="q" placeholder="Search games by title..."
                       class="block w-full rounded-lg border-zinc-700 bg-zinc-800 text-zinc-100 placeholder-zinc-500 focus:border-violet-500 focus:ring-violet-500">
                <button type="submit"
                        class="rounded-lg bg-violet-600 px-5 py-2 text-sm font-semibold text-white hover:bg-violet-500">Search</button>
            </form>
        </div>
    </section>

    @if ($featured->isNotEmpty())
        <section class="mx-auto mt-12 max-w-6xl px-4">
            <h2 class="mb-6 text-2xl font-bold text-white">Featured games</h2>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($featured as $game)
                    @include('games._card', ['game' => $game])
                @endforeach
            </div>
        </section>
    @endif

    <section class="mx-auto mt-12 max-w-6xl px-4">
        <div class="mb-6 flex items-end justify-between">
            <h2 class="text-2xl font-bold text-white">Recently added</h2>
            <a href="{{ route('games.index') }}" class="text-sm text-violet-300 hover:text-violet-200">See all games &rarr;</a>
        </div>

        @if ($latest->isEmpty())
            <div class="rounded-xl border border-dashed border-zinc-700 p-10 text-center text-zinc-400">
                No games have been published yet. Check back soon!
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($latest as $game)
                    @include('games._card', ['game' => $game])
                @endforeach
            </div>
        @endif
    </section>
@endsection
