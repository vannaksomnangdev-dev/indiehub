<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" style="color-scheme: dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Home') | IndieHub</title>
    <style>[x-cloak] { display: none !important; }</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-950 font-sans text-zinc-100 antialiased">

<header class="sticky top-0 z-30 border-b border-zinc-800 bg-zinc-950/95" x-data="{ open: false }">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
        <a href="{{ route('home') }}" class="text-xl font-extrabold tracking-tight text-white">
            Indie<span class="text-violet-400">Hub</span>
        </a>

        <nav class="hidden items-center gap-6 text-sm md:flex">
            <a href="{{ route('home') }}" class="text-zinc-300 hover:text-white">Home</a>
            <a href="{{ route('games.index') }}" class="text-zinc-300 hover:text-white">Games</a>
            <a href="{{ route('about') }}" class="text-zinc-300 hover:text-white">About</a>
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="text-violet-300 hover:text-violet-200">Admin</a>
                @endif
                <a href="{{ route('profile.edit') }}" class="text-zinc-300 hover:text-white">{{ auth()->user()->name }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-zinc-400 hover:text-white">Log out</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-zinc-300 hover:text-white">Log in</a>
                <a href="{{ route('register') }}"
                   class="rounded-lg bg-violet-600 px-3 py-1.5 font-semibold text-white hover:bg-violet-500">Register</a>
            @endauth
        </nav>

        <button type="button" @click="open = !open" class="rounded-lg border border-zinc-700 px-3 py-1.5 text-zinc-300 md:hidden"
                aria-label="Toggle menu">Menu</button>
    </div>

    <nav x-show="open" x-cloak class="space-y-3 border-t border-zinc-800 px-4 py-4 text-sm md:hidden">
        <a href="{{ route('home') }}" class="block text-zinc-300">Home</a>
        <a href="{{ route('games.index') }}" class="block text-zinc-300">Games</a>
        <a href="{{ route('about') }}" class="block text-zinc-300">About</a>
        @auth
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="block text-violet-300">Admin</a>
            @endif
            <a href="{{ route('profile.edit') }}" class="block text-zinc-300">{{ auth()->user()->name }}</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-zinc-400">Log out</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="block text-zinc-300">Log in</a>
            <a href="{{ route('register') }}" class="block text-violet-300">Register</a>
        @endauth
    </nav>
</header>

@include('partials.flash')

<main>
    @yield('content')
</main>

<footer class="mt-16 border-t border-zinc-800 py-8 text-center text-sm text-zinc-500">
    IndieHub &middot; a university Laravel project &middot; sample data is marked "(Sample)"
</footer>

</body>
</html>
