@extends('layouts.portal')

@section('title', 'Not allowed')

@section('content')
    @include('errors._message', [
        'code' => 403,
        'heading' => 'You are not allowed to do that',
        'text' => (isset($exception) && $exception->getMessage() !== '') ? $exception->getMessage() : 'Your account does not have permission to open this page.',
    ])
@endsection
