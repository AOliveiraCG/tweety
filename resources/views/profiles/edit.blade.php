@extends('layouts.app')

@section('content')

    <form action="{{ $user->path() }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        <div class="mb-6">
            <label for="name" class="block mb-2 uppercase font-bold text-xs text-gray-700">Name</label>
            <input type="text" name="name" id="name" required class="border border-gray-400 p-2 w-full" value="{{ $user->name }}">
            @error('name')
                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="username" class="block mb-2 uppercase font-bold text-xs text-gray-700">Username</label>
            <input type="text" name="username" id="username" required class="border border-gray-400 p-2 w-full" value="{{ $user->username }}">
            @error('username')
                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-6">
            <div>
                <label for="avatar" class="block mb-2 uppercase font-bold text-xs text-gray-700">Avatar</label>

                <div class="relative inline-block">
                    <label for="avatar" class="block mb-2 uppercase font-bold text-xs text-gray-700 label-update-field-user-avatar">
                        @if ( $user->avatar !== NULL)
                            <img src="{{ $user->avatar }}" alt="your avatar" class="update-field-user-avatar border border-gray-400 rounded-full shadow">
                        @else
                            <img src="/images/upload-avatar.jpg" alt="your avatar" class="update-field-user-avatar">
                        @endif
                    </label>
                    <button type="button" class="remove-selected-avatar absolute top-0 right-0 rounded-full bg-red-600 text-white w-6 h-6 leading-none" aria-label="Remove selected avatar" hidden>&times;</button>
                </div>
                <input type="file" name="avatar" id="avatar" accept="image/*" class="hide border border-gray-400 p-2 w-full">
                @error('avatar')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>
            
        </div>
        <div class="mb-6">
            <label for="email" class="block mb-2 uppercase font-bold text-xs text-gray-700">Email</label>
            <input type="email" name="email" id="email" required class="border border-gray-400 p-2 w-full" value="{{ $user->email }}">
            @error('email')
                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-6">
            <label for="password" class="block mb-2 uppercase font-bold text-xs text-gray-700">Password</label>
            <input type="password" name="password" id="password" class="border border-gray-400 p-2 w-full">
            @error('password')
                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-6">
            <label for="password_confirmation" class="block mb-2 uppercase font-bold text-xs text-gray-700">Repeat Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="border border-gray-400 p-2 w-full">
            @error('password_confirmation')
                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-6 flex">
            <button type="submit" class="bg-blue-400 text-white rounded py-2 px-4 hover:bg-blue-500 mr-4">Update Profile</button>
            <a href="{{ $user->path() }}" class="hover:underline">Cancel</a>
        </div>
    </form>
@endsection