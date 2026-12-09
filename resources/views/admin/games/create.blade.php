@extends('layouts.admin')

@section('title', 'New game')

@section('content')
    <h1 class="mb-6 text-2xl font-extrabold text-white">New game</h1>
    @include('admin.games._form', ['action' => route('admin.games.store'), 'method' => 'POST'])
@endsection
