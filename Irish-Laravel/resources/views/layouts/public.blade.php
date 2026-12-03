<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'IRISH')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    @stack('styles')
    <script src="{{ asset('js/home.js') }}" defer></script>
    @stack('scripts')
</head>
<body>
    <div class="wrap">
        @include('partials.public_header')
        @yield('content')
    </div>

    @include('partials.public_sidebar')
    @stack('dialogs')
</body>
</html>
