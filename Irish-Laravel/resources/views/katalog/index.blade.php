@extends('layouts.public')

@section('title', 'Katalog Produk — IRISH')

@section('content')
    <section class="style catalog-page">
        <h2>KATALOG PRODUK</h2>
        <div class="catalog-controls">
            <input id="catalog-search" type="search" placeholder="Cari produk preloved..." aria-label="Cari produk">
            <select id="catalog-category" aria-label="Filter kategori">
                <option value="">Semua Kategori</option>
            </select>
        </div>
        <p id="products-status" class="shop-status" role="status" aria-live="polite">Memuat produk...</p>
        <div id="product-list" class="style-product-grid"></div>
        <div id="catalog-pagination" class="catalog-pagination" aria-label="Navigasi halaman produk"></div>
    </section>
@endsection

@push('dialogs')
    @include('partials.shop_dialogs')
@endpush
