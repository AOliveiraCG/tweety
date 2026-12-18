@extends('layouts.app')

@section('content')
<div class="container mx-auto flex justify-center">
    <div class="px-16 py-8 bg-blue-100 border border-blue-300 rounded-lg">
        <div class="col-md-8">
            <div class="font-bold text-lg mb-4">{{ __('Register') }}</div>
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-6">
                        <label for="username" class="block mb-2 uppercase font-bold text-xs text-gray-700">Username</label>
                        <input id="username" type="text" class="border border-gray-400 p-2 w-full" name="username" value="{{ old('username') }}" required autocomplete="email" autofocus>
                        @error('username')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="name" class="block mb-2 uppercase font-bold text-xs text-gray-700">Name</label>
                        <input id="name" type="text" class="border border-gray-400 p-2 w-full" name="name" value="{{ old('name') }}" required autocomplete="email" autofocus>
                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="email" class="block mb-2 uppercase font-bold text-xs text-gray-700">Email</label>
                        <input id="email" type="email" class="border border-gray-400 p-2 w-full" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="password" class="block mb-2 uppercase font-bold text-xs text-gray-700">Password</label>
                        <input id="password" type="password" class="border border-gray-400 p-2 w-full" name="password" value="{{ old('password') }}" required autocomplete="current-password" autofocus>
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="password-confirm" class="block mb-2 uppercase font-bold text-xs text-gray-700">Password</label>
                        <input id="password-confirm" type="password" class="border border-gray-400 p-2 w-full" name="password_confirmation" value="{{ old('password_confirmation') }}" required autocomplete="new-password" autofocus>
                    </div>

                    <div class="mb-2">
                        <button type="submit" class="bg-blue-400 text-white rounded py-2 px-4 hover:bg-blue-500 mr-2">{{ __('Register') }}</button>
                    </div>
            </form>
        </div>
    </div>
</div>
@endsection
