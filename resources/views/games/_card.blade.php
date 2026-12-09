<a href="{{ route('games.show', $game->slug) }}"
   class="group block overflow-hidden rounded-xl border border-zinc-800 bg-zinc-900 transition hover:border-violet-500">
    <div class="aspect-video w-full bg-zinc-800">
        @if ($game->cover_url)
            <img src="{{ $game->cover_url }}" alt="{{ $game->title }} cover" loading="lazy"
                 class="h-full w-full object-cover">
        @else
            <div class="flex h-full w-full items-center justify-center bg-violet-900/40 text-5xl font-extrabold text-violet-300">
                {{ mb_strtoupper(mb_substr($game->title, 0, 1)) }}
            </div>
        @endif
    </div>
    <div class="p-4">
        <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-semibold uppercase tracking-wide text-violet-400">{{ $game->category->name }}</span>
            @if ($game->approved_rating)
                <span class="text-xs text-amber-400">★ {{ number_format($game->approved_rating, 1) }}</span>
            @endif
        </div>
        <h3 class="mt-1 text-lg font-bold text-white group-hover:text-violet-300">{{ $game->title }}</h3>
        <p class="text-sm text-zinc-400">by {{ $game->developer_name }}</p>
        <p class="mt-2 line-clamp-2 text-sm text-zinc-300">{{ $game->description }}</p>
    </div>
</a>
