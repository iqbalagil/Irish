<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>IRISH</title>
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
<script src="{{ asset('js/home.js') }}" defer></script>
</head>
<body>
<div class="wrap">

  <header>
    <button type="button" class="menu" id="nav-toggle" aria-label="Buka menu" aria-expanded="false" aria-controls="nav-sidebar"></button>
    <a class="logo" href="{{ route('home') }}" aria-label="IRISH home">
      <img src="{{ asset('asset/icon.png') }}" alt="IRISH icon">
      IRISH
    </a>
    <div class="account-bar">
      @if (session('username'))
      <span>Halo, <strong>{{ session('username') }}</strong></span>
      <a href="{{ route('dashboard.index') }}">Dashboard</a>
      <form action="{{ route('logout') }}" method="post">
        @csrf
        <button type="submit">Logout</button>
      </form>
      @else
      <a href="{{ route('login') }}">Masuk</a>
      @endif
      <div class="icons">
        <a href="{{ route('katalog') }}" aria-label="Search"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="10" cy="10" r="7"/><path d="M15 15l6 6"/></svg></a>
        <a href="{{ route('katalog') }}" aria-label="Cart"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M1 2h4l1 3h16l-3 9H8L5 4H1z"/><circle cx="9" cy="20" r="2"/><circle cx="18" cy="20" r="2"/></svg><span class="badge">99+</span></a>
      </div>
    </div>
  </header>

  <section class="carousel" aria-label="Featured looks">
    <div class="track">
      <div class="slide"><img src="{{ asset('asset/home-asset/image-awal-1.png') }}" alt="Featured look 1"></div>
      <div class="slide"><img src="{{ asset('asset/home-asset/image-awal-2.png') }}" alt="Featured look 2"></div>
      <div class="slide"><img src="{{ asset('asset/home-asset/image-awal-4.png') }}" alt="Featured look 3"></div>
      <div class="slide"><img src="{{ asset('asset/home-asset/image-awal-5.png') }}" alt="Featured look 4"></div>
    </div>
  </section>
  <div class="dots"><span class="on"></span><span></span><span></span></div>

  <nav class="cats" aria-label="Categories">
    <a href="{{ route('katalog') }}"><img src="{{ asset('asset/home-asset/image-category-2.png') }}" alt="Category 2"></a>
    <a href="{{ route('katalog') }}"><img src="{{ asset('asset/home-asset/image-category-3.png') }}" alt="Category 3"></a>
    <a href="{{ route('katalog') }}"><img src="{{ asset('asset/home-asset/image-category-4.png') }}" alt="Category 4"></a>
    <a href="{{ route('katalog') }}"><img src="{{ asset('asset/home-asset/image-category-5.png') }}" alt="Category 5"></a>
  </nav>

  <section class="strip">
    <div class="pill"><i><svg viewBox="0 0 24 24"><path d="M2 14l20-9-8 17-3-7z" fill="#000"/></svg></i><span>Free shiping across world</span></div>
    <div class="pill"><i><svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="3" fill="#000"/><text x="12" y="16" font-size="10" text-anchor="middle" fill="#fff" font-weight="700">%</text></svg></i><span>Discount for up to 50%</span></div>
  </section>

  <section class="booking">
    <div class="rooms">
      <img src="{{ asset('asset/home-asset/pink-asset/card-img-1.png') }}" alt="Pink fur room">
      <img src="{{ asset('asset/home-asset/pink-asset/card-img-2.png') }}" alt="Sky window room">
    </div>
    <div class="copy">
      <h2>The Rooms</h2>
      <p>you can booking the room</p>
      <small>at Jakarta up to 10.00 pm</small>
    </div>
    <img class="cat-face" src="{{ asset('asset/home-asset/pink-asset/card-icon-cat.png') }}" alt="Cat icon">
    <a class="cta" href="{{ route('dashboard.booking') }}">BOOKING NOW</a>
  </section>

  <section class="style">
    <h2>STYLE</h2>
    <p id="products-status" class="shop-status" role="status" aria-live="polite">Memuat outfit...</p>
    <div id="product-list" class="style-product-grid"></div>

    <dialog id="transaction-dialog" class="shop-dialog" aria-labelledby="transaction-title">
      <form id="transaction-form">
        @csrf
        <div class="dialog-heading">
          <h2 id="transaction-title">Buat Transaksi</h2>
          <button type="button" id="close-transaction" class="close-dialog" aria-label="Tutup">&times;</button>
        </div>
        <p id="selected-product" class="selected-product"></p>
        <label for="buyer-name">Nama pembeli</label>
        <input id="buyer-name" name="buyerName" type="text" maxlength="80" required>
        <label for="buyer-email">Email pembeli</label>
        <input id="buyer-email" name="buyerEmail" type="email" required>
        <label for="quantity">Jumlah</label>
        <input id="quantity" name="quantity" type="number" min="1" max="20" value="1" required>
        <label for="payment-method">Metode pembayaran (simulasi)</label>
        <select id="payment-method" name="paymentMethod" required>
          <option value="">Pilih metode</option>
          <option value="Transfer bank">Transfer bank</option>
          <option value="E-wallet">E-wallet</option>
          <option value="Tunai">Tunai</option>
        </select>
        <p id="transaction-total" class="transaction-total"></p>
        <p id="transaction-message" class="shop-status" role="status" aria-live="polite"></p>
        <button id="pay-button" class="pay-button" type="submit">Bayar (simulasi)</button>
      </form>
    </dialog>

    <dialog id="product-feedback-dialog" class="shop-dialog" aria-labelledby="pf-dialog-title">
      <div class="dialog-heading">
        <h2 id="pf-dialog-title">Ulasan Produk</h2>
        <button type="button" id="close-product-feedback" class="close-dialog" aria-label="Tutup">&times;</button>
      </div>
      <p id="pf-product-name" class="selected-product"></p>
      <div id="pf-list" class="feedback-list pf-dialog-list">
        <p class="shop-status">Memuat ulasan...</p>
      </div>
      <form id="product-feedback-form" class="feedback-form" action="/api/feedback" method="post" novalidate>
        @csrf
        <input type="hidden" id="pf-product-id" name="product_id" value="">
        <label for="pf-nama">Nama</label>
        <input id="pf-nama" name="nama_pengguna" type="text" maxlength="40" placeholder="Namamu" required>
        <label for="pf-pesan">Ulasan</label>
        <textarea id="pf-pesan" name="pesan" rows="3" placeholder="Tulis ulasan untuk produk ini..." required></textarea>
        <p id="pf-message" class="shop-status" role="status" aria-live="polite"></p>
        <button type="submit" class="pay-button">Kirim Ulasan</button>
      </form>
    </dialog>
  </section>

</div>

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
    <a href="{{ route('home') }}" class="nav-link active" aria-current="page">Beranda</a>
    <a href="{{ route('katalog') }}" class="nav-link">Katalog Produk</a>
    @if (session('username'))
    <a href="{{ route('dashboard.index') }}" class="nav-link">Dashboard Admin</a>
    @endif
  </nav>
</aside>
</body>
</html>
