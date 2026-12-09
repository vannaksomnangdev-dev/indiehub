@extends('layouts.portal')

@section('title', 'Games')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-10">
        <h1 class="text-3xl font-extrabold text-white">Games</h1>

        <form action="{{ route('games.index') }}" method="GET" class="mt-6 grid gap-3 sm:grid-cols-5">
            <input type="search" name="q" value="{{ $search }}" placeholder="Search by title..."
                   class="block w-full rounded-lg border-zinc-700 bg-zinc-800 text-zinc-100 placeholder-zinc-500 focus:border-violet-500 focus:ring-violet-500 sm:col-span-2">

            <select name="category"
                    class="block w-full rounded-lg border-zinc-700 bg-zinc-800 text-zinc-100 focus:border-violet-500 focus:ring-violet-500">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected($categorySlug === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>

            <select name="sort"
                    class="block w-full rounded-lg border-zinc-700 bg-zinc-800 text-zinc-100 focus:border-violet-500 focus:ring-violet-500">
                <option value="newest" @selected($sort === 'newest')>Newest first</option>
                <option value="top" @selected($sort === 'top')>Top rated</option>
                <option value="title" @selected($sort === 'title')>Title A-Z</option>
            </select>

            <div class="flex gap-2">
                <button type="submit"
                        class="flex-1 rounded-lg bg-violet-600 px-4 py-2 text-sm font-semibold text-white hover:bg-violet-500">Filter</button>
                @if ($search !== '' || $categorySlug !== '' || $sort !== 'newest')
                    <a href="{{ route('games.index') }}"
                       class="rounded-lg border border-zinc-700 px-4 py-2 text-sm text-zinc-300 hover:bg-zinc-800">Clear</a>
                @endif
            </div>
        </form>

        <p class="mt-4 text-sm text-zinc-400">{{ $games->total() }} {{ \Illuminate\Support\Str::plural('game', $games->total()) }} found</p>

        @if ($games->isEmpty())
            <div class="mt-6 rounded-xl border border-dashed border-zinc-700 p-10 text-center text-zinc-400">
                No games match your search. Try a different title or category.
            </div>
        @else
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($games as $game)
                    @include('games._card', ['game' => $game])
                @endforeach
            </div>

            <div class="mt-8">
                {{ $games->links() }}
            </div>
        @endif
    </div>
@endsection
