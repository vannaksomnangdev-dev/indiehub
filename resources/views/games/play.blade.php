@extends('layouts.portal')

@section('title', 'Play ' . $game->title)

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-8">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <a href="{{ route('games.show', $game->slug) }}" class="text-sm text-zinc-400 hover:text-white">&larr; Back to {{ $game->title }}</a>
            <a href="{{ $game->play_url }}" target="_blank" rel="noopener"
               class="text-sm text-violet-300 hover:text-violet-200">Open in a new tab</a>
        </div>

        <div class="aspect-video w-full overflow-hidden rounded-xl border border-zinc-800 bg-black">
            <iframe src="{{ $game->play_url }}" title="{{ $game->title }}" class="h-full w-full"
                    allow="fullscreen; autoplay; gamepad" allowfullscreen></iframe>
        </div>

        <p class="mt-4 text-sm text-zinc-500">
            Best played on a desktop browser. If the game does not load here, use "Open in a new tab".
        </p>
    </div>
@endsection
