@extends('layouts.app')

@section('content')

    @include('profiles.banner', [
        'user' => $user
    ])

    @include('timeline', [
        'tweets' => $tweets
    ])
@endsection