<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="{{ asset('js/custom.js') }}" defer></script>
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">

    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">

</head>
<body>
    <div id="app">
        <section class="px-8 py-4">    
            <header class="container mx-auto">
                <div class="header-wrapper py-4">
                    <a href="{{ route('home') }}"><img src="/images/logo.png" alt="Tweety Logo" class="header-logo"></a> <a href="{{ route('home') }}"><h1 class="title">Tweety</h1></a>
                </div>
            </header>
        </section>
        
            <section class="px-8">
                <main class="container mx-auto">
                    <div class="lg:flex lg:justify-between">
                        @if ( auth()->check() )
                            <div class="lg:w-1/6 p-2">
                                @include( 'sidebars.links' )
                            </div>
                            <div class="tweety-middle-column lg:flex-1 lg:mx-12 p-2">
                                @yield('content')
                            </div>
                            <div class="lg:w-1/5 p-2">
                                @include( 'sidebars.friends')
                            </div>
                        @else 
                        @yield('content')
                        @endif
                    </div>
                </main>
            </section>

    </div>
<script src="https://unpkg.com/turbolinks"></script>
</body>
</html>
