@extends('layouts.public')

@section('title', 'IRISH')

@section('content')
    <section class="carousel" aria-label="Featured looks">
        <div class="track" id="carousel-track">
            <div class="slide"><img src="{{ asset('asset/home-asset/image-awal-1.png') }}" alt="Featured look 1"></div>
            <div class="slide"><img src="{{ asset('asset/home-asset/image-awal-2.png') }}" alt="Featured look 2"></div>
            <div class="slide"><img src="{{ asset('asset/home-asset/image-awal-4.png') }}" alt="Featured look 3"></div>
            <div class="slide"><img src="{{ asset('asset/home-asset/image-awal-5.png') }}" alt="Featured look 4"></div>
        </div>
    </section>
    <div class="dots" id="carousel-dots" role="tablist" aria-label="Pilih slide">
        <button type="button" class="dot on" data-slide="0" aria-label="Slide 1"></button>
        <button type="button" class="dot" data-slide="1" aria-label="Slide 2"></button>
        <button type="button" class="dot" data-slide="2" aria-label="Slide 3"></button>
        <button type="button" class="dot" data-slide="3" aria-label="Slide 4"></button>
    </div>

    <nav class="cats" aria-label="Categories">
        <a href="{{ route('katalog') }}"><img src="{{ asset('asset/home-asset/image-category-2.png') }}" alt="Category 2"></a>
        <a href="{{ route('katalog') }}"><img src="{{ asset('asset/home-asset/image-category-3.png') }}" alt="Category 3"></a>
        <a href="{{ route('katalog') }}"><img src="{{ asset('asset/home-asset/image-category-4.png') }}" alt="Category 4"></a>
        <a href="{{ route('katalog') }}"><img src="{{ asset('asset/home-asset/image-category-5.png') }}" alt="Category 5"></a>
    </nav>

    <section class="strip">
        <div class="pill"><i><svg viewBox="0 0 24 24"><path d="M2 14l20-9-8 17-3-7z" fill="#000"/></svg></i><span>Gratis ongkir ke seluruh wilayah</span></div>
        <div class="pill"><i><svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="3" fill="#000"/><text x="12" y="16" font-size="10" text-anchor="middle" fill="#fff" font-weight="700">%</text></svg></i><span>Diskon hingga 50%</span></div>
    </section>

    <section class="booking">
        <div class="rooms">
            <img src="{{ asset('asset/home-asset/pink-asset/card-img-1.png') }}" alt="Pink fur room">
            <img src="{{ asset('asset/home-asset/pink-asset/card-img-2.png') }}" alt="Sky window room">
        </div>
        <div class="copy">
            <h2>The Rooms</h2>
            <p>Kamu bisa booking ruangan studio</p>
            <small>di Jakarta buka hingga pukul 22.00 WIB</small>
        </div>
        <img class="cat-face" src="{{ asset('asset/home-asset/pink-asset/card-icon-cat.png') }}" alt="Cat icon">
        <a class="cta" href="{{ route('booking.public') }}">BOOKING SEKARANG</a>
    </section>

    <section class="style">
        <h2>STYLE</h2>
        <p id="products-status" class="shop-status" role="status" aria-live="polite">Memuat outfit...</p>
        <div id="product-list" class="style-product-grid"></div>
    </section>
@endsection

@push('dialogs')
    @include('partials.shop_dialogs')
@endpush
