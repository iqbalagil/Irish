<div id="nav-backdrop" class="nav-backdrop"></div>
<aside id="nav-sidebar" class="nav-sidebar" aria-label="Navigasi Utama" aria-hidden="true">
    <div class="nav-sidebar-head">
        <a class="logo" href="{{ route('home') }}">
            <img src="{{ asset('asset/icon.png') }}" alt="IRISH icon">
            IRISH
        </a>
        <button type="button" id="nav-close" class="close-dialog" aria-label="Tutup menu">&times;</button>
    </div>
    <nav class="nav-sidebar-links">
        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" @if(request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
        <a href="{{ route('katalog') }}" class="nav-link {{ request()->routeIs('katalog') ? 'active' : '' }}" @if(request()->routeIs('katalog')) aria-current="page" @endif>Katalog Produk</a>
        <a href="{{ route('booking.public') }}" class="nav-link {{ request()->routeIs('booking.public') ? 'active' : '' }}" @if(request()->routeIs('booking.public')) aria-current="page" @endif>Booking Tempat</a>
        @if (session('role') === 'admin')
            <a href="{{ route('dashboard.index') }}" class="nav-link">Dashboard Admin</a>
        @endif
    </nav>
    <div class="nav-sidebar-account">
        @if (session('username'))
            <p class="nav-sidebar-user">Masuk sebagai <strong>{{ session('username') }}</strong></p>
            <form action="{{ route('logout') }}" method="post">
                @csrf
                <button type="submit" class="nav-btn nav-btn-outline nav-btn-full">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="nav-btn nav-btn-primary nav-btn-full">Masuk</a>
            <a href="{{ route('register') }}" class="nav-btn nav-btn-outline nav-btn-full">Daftar</a>
        @endif
    </div>
</aside>
