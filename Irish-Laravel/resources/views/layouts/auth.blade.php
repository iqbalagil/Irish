<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk — Irish')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <main class="auth-page">
        <section class="auth-card">
            <div class="auth-pane">
                <a href="{{ route('home') }}" class="auth-logo">
                    <img src="{{ asset('asset/icon.png') }}" alt="Irish">
                    <span>IRISH</span>
                </a>

                <div class="auth-body">
                    @yield('content')
                </div>
            </div>

            <aside class="auth-visual"></aside>
        </section>
    </main>

    @php
        $authMessage = '';
        $authType = 'error';

        if (session('error')) {
            $authMessage = session('error');
        } elseif ($errors->any()) {
            $authMessage = $errors->first();
        } elseif (request()->routeIs('login') && request()->has('registered')) {
            $authMessage = 'Pendaftaran berhasil! Silakan masuk.';
            $authType = 'success';
        }
    @endphp

    <dialog
        id="auth-notification-dialog"
        class="auth-dialog"
        data-message="{{ $authMessage }}"
        data-type="{{ $authType }}"
        aria-labelledby="auth-dialog-title"
    >
        <div class="auth-dialog-head">
            <h2 id="auth-dialog-title">Informasi</h2>
            <button type="button" class="auth-dialog-close" data-auth-dialog-close aria-label="Tutup">&times;</button>
        </div>
        <p class="auth-dialog-message" data-auth-dialog-message role="{{ $authType === 'success' ? 'status' : 'alert' }}"></p>
        <button type="button" class="btn btn-primary btn-block" data-auth-dialog-close>OK</button>
    </dialog>

    <script>
        (() => {
            const dialog = document.getElementById('auth-notification-dialog');

            if (!dialog || !dialog.dataset.message) {
                return;
            }

            dialog.querySelector('[data-auth-dialog-message]').textContent = dialog.dataset.message;
            dialog.showModal();

            dialog.querySelectorAll('[data-auth-dialog-close]').forEach((button) => {
                button.addEventListener('click', () => dialog.close());
            });

            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) {
                    dialog.close();
                }
            });
        })();
    </script>
</body>
</html>
