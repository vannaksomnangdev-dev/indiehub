@extends('layouts.portal')

@section('title', 'Page expired')

@section('content')
    @include('errors._message', [
        'code' => 419,
        'heading' => 'Page expired',
        'text' => 'Your session ran out while the page was open. Go back, refresh the page and try again.',
    ])
@endsection
