<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" style="color-scheme: dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | IndieHub Admin</title>
    <style>[x-cloak] { display: none !important; }</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-950 font-sans text-zinc-100 antialiased">

@php
    $adminLinks = [
        ['Dashboard', route('admin.dashboard'), request()->routeIs('admin.dashboard')],
        ['Games', route('admin.games.index'), request()->routeIs('admin.games.*')],
        ['Categories', route('admin.categories.index'), request()->routeIs('admin.categories.*')],
        ['Reviews', route('admin.reviews.index'), request()->routeIs('admin.reviews.*')],
    ];
@endphp

<header class="border-b border-zinc-800 bg-zinc-900">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3">
        <div class="flex items-center gap-6">
            <a href="{{ route('admin.dashboard') }}" class="text-lg font-extrabold text-white">
                Indie<span class="text-violet-400">Hub</span> <span class="text-sm font-medium text-zinc-400">Admin</span>
            </a>
            <nav class="flex flex-wrap gap-4 text-sm">
                @foreach ($adminLinks as [$label, $url, $active])
                    <a href="{{ $url }}"
                       class="{{ $active ? 'font-semibold text-violet-300' : 'text-zinc-300 hover:text-white' }}">{{ $label }}</a>
                @endforeach
            </nav>
        </div>
        <div class="flex items-center gap-4 text-sm">
            <a href="{{ route('home') }}" class="text-zinc-300 hover:text-white">View site</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-zinc-400 hover:text-white">Log out</button>
            </form>
        </div>
    </div>
</header>

@include('partials.flash')

<main class="mx-auto max-w-6xl px-4 py-8">
    @yield('content')
</main>

</body>
</html>
