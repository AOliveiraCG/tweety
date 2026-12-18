@extends('layouts.app')

@section('content')
<div>
    @foreach ( $users as $user )
    <div class="user-wrapper my-4 {{ $loop->first ? 'mt-0': ''}} flex items-center bg-blue-100 border border-blue-300 p-3 rounded-lg">
        <div class="user-big-avatar-wrapper">
            <a href="{{ $user->path() }}">
                <img class="user-avatar rounded-full" src="{{ $user->avatar }}" alt="{{ $user->username }}">
            </a>
        </div>
        <div class="user-info-wrapper ml-4 flex-col">
            <a href="{{ $user->path() }}">
                <h3 class="user-name text-lg" alt="{{ $user->username }}">{{ $user->name }}</h3>
            </a>
            <p class="text-sm italic">Joined {{ $user->created_at->diffForHumans() }}</p>
            <p class="text-xs">Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                Praesent ut est sit amet lacus pulvinar volutpat.</p>
        </div>
    </div>
    @endforeach
</div>
@endsection