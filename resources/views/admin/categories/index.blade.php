@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-extrabold text-white">Categories</h1>
        <a href="{{ route('admin.categories.create') }}"
           class="rounded-lg bg-violet-600 px-4 py-2 text-sm font-semibold text-white hover:bg-violet-500">+ New category</a>
    </div>

    <div class="mt-6 overflow-x-auto rounded-xl border border-zinc-800">
        <table class="min-w-full divide-y divide-zinc-800 text-sm">
            <thead class="bg-zinc-900 text-left text-zinc-400">
                <tr>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Slug</th>
                    <th class="px-4 py-3">Games</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                @forelse ($categories as $category)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-white">{{ $category->name }}</td>
                        <td class="px-4 py-3 text-zinc-400">{{ $category->slug }}</td>
                        <td class="px-4 py-3 text-zinc-300">{{ $category->games_count }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="text-violet-300 hover:text-violet-200">Edit</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category->id) }}"
                                      onsubmit="return confirm('Delete this category?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-zinc-400">No categories yet. Create the first one.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $categories->links() }}</div>
@endsection
