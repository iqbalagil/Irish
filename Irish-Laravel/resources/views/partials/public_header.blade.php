<header>
    <button type="button" class="menu" id="nav-toggle" aria-label="Buka menu" aria-expanded="false" aria-controls="nav-sidebar"></button>
    <a class="logo" href="{{ route('home') }}" aria-label="IRISH home">
        <img src="{{ asset('asset/icon.png') }}" alt="IRISH icon">
        IRISH
    </a>
    <div class="account-bar">
        @if (session('username'))
            <span class="account-chip">
                <span class="account-avatar" aria-hidden="true">{{ strtoupper(mb_substr(session('username'), 0, 1)) }}</span>
                <span>Halo, <strong>{{ session('username') }}</strong></span>
            </span>
            @if (session('role') === 'admin')
                <a href="{{ route('dashboard.index') }}" class="nav-btn nav-btn-primary">Dashboard</a>
            @endif
            <form action="{{ route('logout') }}" method="post">
                @csrf
                <button type="submit" class="nav-btn nav-btn-outline">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="nav-btn nav-btn-primary">Masuk</a>
            <a href="{{ route('register') }}" class="nav-btn nav-btn-outline">Daftar</a>
        @endif
        <div class="icons">
            <a href="{{ route('katalog') }}" id="header-search-link" aria-label="Cari produk">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="10" cy="10" r="7"/><path d="M15 15l6 6"/></svg>
            </a>
            <a href="{{ route('katalog') }}" aria-label="Katalog belanja">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M1 2h4l1 3h16l-3 9H8L5 4H1z"/><circle cx="9" cy="20" r="2"/><circle cx="18" cy="20" r="2"/></svg>
            </a>
        </div>
    </div>
</header>
