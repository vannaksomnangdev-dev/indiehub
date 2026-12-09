@extends('layouts.admin')

@section('title', 'Edit game')

@section('content')
    <h1 class="mb-6 text-2xl font-extrabold text-white">Edit game</h1>
    @include('admin.games._form', ['action' => route('admin.games.update', $game->id), 'method' => 'PUT'])
@endsection
