<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard — Irish')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    @stack('styles')
</head>
<body>
    <div class="dashboard">
        @include('dashboard.partials.sidebar')

        <main class="main">
            @include('dashboard.partials.topbar', ['title' => $pageTitle ?? 'Dashboard'])
            @if (session('profile_updated'))
                <p class="sales-message alert-success" role="status" aria-live="polite">{{ session('profile_updated') }}</p>
            @elseif (session('profile_error'))
                <p class="sales-message alert-error" role="alert">{{ session('profile_error') }}</p>
            @endif
            @yield('content')
        </main>
    </div>

    @stack('dialogs')
    @include('dashboard.partials.profile_dialog')
    @stack('scripts')
</body>
</html>
