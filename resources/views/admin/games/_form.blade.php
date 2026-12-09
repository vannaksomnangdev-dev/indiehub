@php
    $input = 'mt-1 block w-full rounded-lg border-zinc-700 bg-zinc-800 text-zinc-100 placeholder-zinc-500 focus:border-violet-500 focus:ring-violet-500';
    $currentCoverIsUrl = $game->cover_image_path && \Illuminate\Support\Str::startsWith($game->cover_image_path, ['http://', 'https://']);
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data"
      class="max-w-3xl space-y-5 rounded-xl border border-zinc-800 bg-zinc-900 p-6">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="title" class="text-sm font-medium text-zinc-300">Title</label>
            <input id="title" name="title" type="text" value="{{ old('title', $game->title) }}" maxlength="150" required class="{{ $input }}">
            @error('title') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="developer_name" class="text-sm font-medium text-zinc-300">Developer name</label>
            <input id="developer_name" name="developer_name" type="text" value="{{ old('developer_name', $game->developer_name) }}" maxlength="100" required class="{{ $input }}">
            @error('developer_name') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="category_id" class="text-sm font-medium text-zinc-300">Category</label>
            <select id="category_id" name="category_id" required class="{{ $input }}">
                <option value="">Choose...</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) old('category_id', $game->category_id) === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            @if ($categories->isEmpty())
                <p class="mt-1 text-sm text-amber-300">Create a category first.</p>
            @endif
        </div>

        <div>
            <label for="status" class="text-sm font-medium text-zinc-300">Status</label>
            <select id="status" name="status" required class="{{ $input }}">
                <option value="draft" @selected(old('status', $game->status) === 'draft')>Draft (hidden from the public)</option>
                <option value="published" @selected(old('status', $game->status) === 'published')>Published</option>
            </select>
            @error('status') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="description" class="text-sm font-medium text-zinc-300">Description</label>
        <textarea id="description" name="description" rows="6" maxlength="5000" required class="{{ $input }}">{{ old('description', $game->description) }}</textarea>
        @error('description') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="play_url" class="text-sm font-medium text-zinc-300">Play URL (optional)</label>
        <input id="play_url" name="play_url" type="text" value="{{ old('play_url', $game->play_url) }}" maxlength="500"
               placeholder="https://your-host.com/game/index.html  or  /unity/my-build/index.html" class="{{ $input }}">
        <p class="mt-1 text-xs text-zinc-500">A full link to the game, or a path to a Unity WebGL build inside this site's public folder.</p>
        @error('play_url') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>

    <div class="space-y-4 rounded-lg border border-zinc-800 p-4">
        <p class="text-sm font-medium text-zinc-300">Cover image (optional)</p>

        @if ($game->cover_url)
            <img src="{{ $game->cover_url }}" alt="Current cover" class="h-28 rounded-lg border border-zinc-700 object-cover">
            <label class="flex items-center gap-2 text-sm text-zinc-300">
                <input type="checkbox" name="remove_cover" value="1" class="rounded border-zinc-600 bg-zinc-800 text-violet-600 focus:ring-violet-500">
                Remove current cover
            </label>
        @endif

        <div>
            <label for="cover_image" class="text-sm text-zinc-400">Upload a file (JPG, PNG or WebP, max 2 MB)</label>
            <input id="cover_image" name="cover_image" type="file" accept="image/png,image/jpeg,image/webp"
                   class="mt-1 block w-full text-sm text-zinc-300">
            @error('cover_image') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="cover_url" class="text-sm text-zinc-400">...or paste an image link</label>
            <input id="cover_url" name="cover_url" type="url" value="{{ old('cover_url', $currentCoverIsUrl ? $game->cover_image_path : '') }}"
                   placeholder="https://..." class="{{ $input }}">
            @error('cover_url') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            <p class="mt-1 text-xs text-zinc-500">On hosts that reset their disk after each deploy, an image link is safer than an upload.</p>
        </div>
    </div>

    <div class="flex items-center gap-2">
        <input type="hidden" name="is_featured" value="0">
        <input id="is_featured" type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $game->is_featured))
               class="rounded border-zinc-600 bg-zinc-800 text-violet-600 focus:ring-violet-500">
        <label for="is_featured" class="text-sm text-zinc-300">Featured on the home page</label>
    </div>

    <div class="flex gap-3">
        <button type="submit" class="rounded-lg bg-violet-600 px-5 py-2 text-sm font-semibold text-white hover:bg-violet-500">Save game</button>
        <a href="{{ route('admin.games.index') }}" class="rounded-lg border border-zinc-700 px-5 py-2 text-sm text-zinc-300 hover:bg-zinc-800">Cancel</a>
    </div>
</form>
