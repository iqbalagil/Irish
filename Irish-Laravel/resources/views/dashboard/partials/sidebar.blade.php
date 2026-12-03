<aside class="sidebar">
    <a href="{{ route('home') }}" class="sidebar-brand" title="Kembali ke Beranda">
        <img src="{{ asset('asset/icon-dashboard.png') }}" width="32" height="32" alt="Irish">
        <span>IRISH</span>
    </a>

    <nav class="sidebar-nav">
        <a href="{{ route('dashboard.index') }}" class="{{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
            <img src="{{ asset('asset/dashboard/barChart-icon.png') }}" alt="" width="19" height="19">
            Data Penjualan
        </a>
        <a href="{{ route('dashboard.booking') }}" class="{{ request()->routeIs('dashboard.booking') ? 'active' : '' }}">
            <img src="{{ asset('asset/dashboard/home-icon.png') }}" alt="" width="19" height="19">
            Booking Tempat
        </a>
        <a href="{{ route('dashboard.produk') }}" class="{{ request()->routeIs('dashboard.produk') ? 'active' : '' }}">
            <img src="{{ asset('asset/dashboard/product-icon.png') }}" alt="" width="19" height="19">
            Product
        </a>
        <a href="{{ route('dashboard.feedback') }}" class="{{ request()->routeIs('dashboard.feedback') ? 'active' : '' }}">
            <img src="{{ asset('asset/dashboard/speechBubble-icon.png') }}" alt="" width="19" height="19">
            Feedback
        </a>
    </nav>

    <button type="button" class="sidebar-profile js-open-profile" id="open-profile" aria-haspopup="dialog">
        <span class="avatar" aria-hidden="true">{{ strtoupper(mb_substr($adminProfile->nama_admin ?? 'A', 0, 1)) }}</span>
        <span class="sidebar-profile-text">
            <strong id="sidebar-admin-name">{{ $adminProfile->nama_admin }}</strong>
            <small id="sidebar-admin-email">{{ $adminProfile->email_admin }}</small>
        </span>
    </button>

    <form class="sidebar-logout" action="{{ route('logout') }}" method="post">
        @csrf
        <button type="submit">Keluar</button>
    </form>
</aside>
