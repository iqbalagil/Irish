@extends('layouts.auth')

@section('title', 'Daftar — Irish')

@section('content')
    <form class="auth-form" id="register-form" action="{{ route('register.post') }}" method="post">
        @csrf
        <h1>DAFTAR</h1>
        <p>Lengkapi username, email, dan kata sandi untuk membuat akun baru</p>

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
                <label for="password">Kata Sandi</label>
                <input type="password" id="password" name="password" placeholder="Min. 8 karakter" minlength="8" autocomplete="new-password" required>
            </div>
            <div class="field">
                <label for="password2">Konfirmasi Kata Sandi</label>
                <input type="password" id="password2" name="password2" placeholder="Ulangi kata sandi" minlength="8" autocomplete="new-password" required>
            </div>
        </div>
        <p>Sudah punya akun? <a href="{{ route('login') }}" class="link">Masuk</a></p>

        @if ($errors->any())
            <p id="register-message" class="auth-message error" role="alert">{{ $errors->first() }}</p>
        @endif

        <button type="submit" class="btn btn-primary btn-block auth-submit">Daftar</button>
    </form>
@endsection
