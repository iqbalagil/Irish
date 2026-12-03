@extends('layouts.auth')

@section('title', 'Masuk — Irish')

@section('content')
    <form class="auth-form" id="login-form" action="{{ route('login.post') }}" method="post">
        @csrf
        <h1>MASUK</h1>
        <p>Masukkan email dan kata sandi untuk masuk ke akun Anda</p>

        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="nama@email.com" value="{{ old('email') }}" autocomplete="email" required>
        </div>
        <div class="field">
            <label for="password">Kata Sandi</label>
            <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
        </div>
        <p>Belum punya akun? <a href="{{ route('register') }}" class="link">Daftar</a></p>

        @if (session('error'))
            <p id="login-message" class="auth-message error" role="alert">{{ session('error') }}</p>
        @elseif ($errors->any())
            <p id="login-message" class="auth-message error" role="alert">{{ $errors->first() }}</p>
        @elseif (request()->has('registered'))
            <p id="login-message" class="auth-message success" role="status">Pendaftaran berhasil! Silakan masuk.</p>
        @endif

        <button type="submit" class="btn btn-primary btn-block auth-submit">Masuk</button>
    </form>
@endsection
