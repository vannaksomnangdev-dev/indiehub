@extends('layouts.admin')

@section('title', 'Edit category')

@section('content')
    <h1 class="mb-6 text-2xl font-extrabold text-white">Edit category</h1>
    @include('admin.categories._form', ['action' => route('admin.categories.update', $category->id), 'method' => 'PUT'])
@endsection
