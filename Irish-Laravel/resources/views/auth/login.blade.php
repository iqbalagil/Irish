<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Irish</title>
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
                </a>

                <div class="auth-body">
                    <form class="auth-form" id="login-form" action="{{ route('login.post') }}" method="post">
                        @csrf
                        <h1>LOGIN</h1>
                        <p>Enter your email and password to sign in</p>

                        <div class="field">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="nama@email.com" value="{{ old('email') }}" autocomplete="email" required>
                        </div>
                        <div class="field">
                            <label for="password">Kata Sandi</label>
                            <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                        </div>
                        <p>Dont have account? <a href="{{ route('register') }}" class="link">Sign Up</a></p>

                        @if (session('error'))
                            <p id="login-message" class="auth-message error" role="alert">{{ session('error') }}</p>
                        @elseif ($errors->any())
                            <p id="login-message" class="auth-message error" role="alert">{{ $errors->first() }}</p>
                        @elseif (request()->has('registered'))
                            <p id="login-message" class="auth-message success" role="status">Register berhasil! Silakan login.</p>
                        @endif

                        <button type="submit" class="btn btn-primary btn-block auth-submit">Masuk</button>
                    </form>
                </div>
            </div>

            <aside class="auth-visual">
            </aside>
        </section>
    </main>

</body>

</html>
