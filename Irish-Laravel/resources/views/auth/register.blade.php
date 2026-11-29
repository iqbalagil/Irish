<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Irish</title>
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
                    <form class="auth-form" id="register-form" action="{{ route('register.post') }}" method="post">
                        @csrf
                        <h1>REGISTER</h1>
                        <p>Enter your information via username, email and password</p>

                        <div class="field">
                            <label for="nama">Username</label>
                            <input type="text" id="nama" name="nama" placeholder="user123" value="{{ old('nama') }}" maxlength="40" autocomplete="username" required>
                        </div>
                        <div class="field">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="user@email.com" value="{{ old('email') }}" autocomplete="email" required>
                        </div>
                        <div class="field-row">
                            <div class="field">
                                <label for="password">Password</label>
                                <input type="password" id="password" name="password" placeholder="Min. 8 character" minlength="8" autocomplete="new-password" required>
                            </div>
                            <div class="field">
                                <label for="password2">Password Confirmation</label>
                                <input type="password" id="password2" name="password2" placeholder="Fill password again" minlength="8" autocomplete="new-password" required>
                            </div>
                        </div>
                        <p>Already have an account <a href="{{ route('login') }}" class="link">Sign In</a></p>

                        @if ($errors->any())
                            <p id="register-message" class="auth-message error" role="alert">{{ $errors->first() }}</p>
                        @endif

                        <button type="submit" class="btn btn-primary btn-block auth-submit">SIGN UP</button>

                    </form>
                </div>
            </div>

            <aside class="auth-visual">
            </aside>
        </section>
    </main>

</body>
</html>
