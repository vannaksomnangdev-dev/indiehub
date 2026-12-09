@extends('layouts.portal')

@section('title', 'Page not found')

@section('content')
    @include('errors._message', [
        'code' => 404,
        'heading' => 'Page not found',
        'text' => 'The page you are looking for does not exist or is no longer available.',
    ])
@endsection
