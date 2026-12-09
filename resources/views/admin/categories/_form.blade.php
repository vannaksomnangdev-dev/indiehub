@php
    $input = 'mt-1 block w-full rounded-lg border-zinc-700 bg-zinc-800 text-zinc-100 placeholder-zinc-500 focus:border-violet-500 focus:ring-violet-500';
@endphp

<form method="POST" action="{{ $action }}" class="max-w-xl space-y-5 rounded-xl border border-zinc-800 bg-zinc-900 p-6">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label for="name" class="text-sm font-medium text-zinc-300">Name</label>
        <input id="name" name="name" type="text" value="{{ old('name', $category->name) }}" maxlength="100" required class="{{ $input }}">
        @error('name') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="text-sm font-medium text-zinc-300">Description (optional)</label>
        <textarea id="description" name="description" rows="3" maxlength="500" class="{{ $input }}">{{ old('description', $category->description) }}</textarea>
        @error('description') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-3">
        <button type="submit" class="rounded-lg bg-violet-600 px-5 py-2 text-sm font-semibold text-white hover:bg-violet-500">Save</button>
        <a href="{{ route('admin.categories.index') }}" class="rounded-lg border border-zinc-700 px-5 py-2 text-sm text-zinc-300 hover:bg-zinc-800">Cancel</a>
    </div>
</form>
