@extends('layouts.admin')

@section('title', 'New category')

@section('content')
    <h1 class="mb-6 text-2xl font-extrabold text-white">New category</h1>
    @include('admin.categories._form', ['action' => route('admin.categories.store'), 'method' => 'POST'])
@endsection
