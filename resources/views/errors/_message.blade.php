<div class="mx-auto max-w-xl px-4 py-24 text-center">
    <p class="text-6xl font-extrabold text-violet-400">{{ $code }}</p>
    <h1 class="mt-4 text-2xl font-bold text-white">{{ $heading }}</h1>
    <p class="mt-3 text-zinc-400">{{ $text }}</p>
    <div class="mt-8 flex justify-center gap-3">
        <a href="{{ route('home') }}" class="rounded-lg bg-violet-600 px-5 py-2 text-sm font-semibold text-white hover:bg-violet-500">Go home</a>
        <a href="{{ route('games.index') }}" class="rounded-lg border border-zinc-700 px-5 py-2 text-sm text-zinc-200 hover:bg-zinc-800">Browse games</a>
    </div>
</div>
