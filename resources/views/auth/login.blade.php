@extends('layouts.app')

@section('content')
<div class="container mx-auto flex justify-center">
    <div class="px-16 py-8 bg-blue-100 border border-blue-300 rounded-lg">
        <div class="col-md-8">
            <div class="font-bold text-lg mb-4">{{ __('Login') }}</div>
            <form method="POST" action="{{ route('login') }}">
                @csrf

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
                    <div class="flex items-center">
                        <input id="checkbox" type="checkbox" class="mr-1" name="rememeberme" {{ old('rememeberme') ? 'checked' : '' }}" required autocomplete="rememeberme" autofocus>
                        <label for="rememeberme" class="uppercase font-bold text-xs text-gray-700">Remember Me</label>
                    </div>
                </div>
                <div class="mb-2">
                    <button type="submit" class="bg-blue-400 text-white rounded py-2 px-4 hover:bg-blue-500 mr-2">Login</button>
                
                    @if (Route::has('password.request'))
                        <a class="text-xs text-gray-700" href="{{ route('password.request') }}">
                            {{ __('Forgot Your Password?') }}
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
