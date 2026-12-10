@extends('layouts.public')

@section('title', $product->nama_produk . ' — IRISH')

@push('scripts')
    <script src="{{ asset('js/product-detail.js') }}" defer></script>
@endpush

@section('content')
    <main class="product-detail-page" data-product-id="{{ $product->id }}" data-product-price="{{ (int) $product->harga }}" data-product-stock="{{ (int) $product->stok }}">
        <nav class="detail-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('katalog') }}" class="detail-back-link">&larr; Kembali ke Katalog</a>
            <span aria-hidden="true">/</span>
            <span>{{ $product->kategori }}</span>
        </nav>

        <section class="detail-hero" aria-label="Preview dan Pembelian Produk">
            <div class="detail-preview-col">
                <div class="detail-preview-frame">
                    <img
                        id="detail-preview-img"
                        src="{{ asset($product->foto) }}"
                        alt="{{ $product->nama_produk }}"
                        class="detail-preview-img"
                    >
                    <button type="button" id="open-preview-zoom" class="detail-zoom-btn" aria-label="Perbesar preview produk">
                        Perbesar Preview
                    </button>
                </div>
            </div>

            <div class="detail-info-col">
                <span class="product-category">{{ $product->kategori }}</span>
                <h1 class="detail-title">{{ $product->nama_produk }}</h1>

                <div class="detail-meta-row">
                    <a href="#rating-section" class="detail-rating-pill" id="detail-top-rating">
                        <span class="star-filled" aria-hidden="true">&#9733;</span>
                        <strong id="detail-top-avg">{{ number_format($averageRating, 1) }}</strong>
                        <span id="detail-top-count">({{ $ratingCount }} rating)</span>
                    </a>
                    <span
                        id="detail-stock-badge"
                        class="detail-stock-badge {{ $product->stok > 0 ? 'is-available' : 'is-empty' }}"
                    >
                        {{ $product->stok > 0 ? 'Stok: ' . $product->stok : 'Stok Habis' }}
                    </span>
                </div>

                <p class="detail-price">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                <p class="detail-description">{{ $product->deskripsi }}</p>

                <div class="detail-buy-actions">
                    <button
                        type="button"
                        id="open-buy-dialog"
                        class="pay-button detail-buy-trigger"
                        @if ($product->stok <= 0) disabled @endif
                    >
                        {{ $product->stok > 0 ? 'Beli Produk' : 'Stok Habis' }}
                    </button>
                </div>
            </div>
        </section>

        <section id="rating-section" class="detail-rating-section" aria-label="Rating dan Ulasan Pelanggan">
            <div class="detail-rating-header">
                <h2>Rating &amp; Ulasan Pelanggan</h2>
                <p class="shop-status">Penilaian berdasarkan feedback customer untuk produk ini.</p>
            </div>

            <div class="detail-rating-summary">
                <div class="rating-score-card">
                    <div class="rating-score-big" id="summary-avg-score">{{ number_format($averageRating, 1) }}</div>
                    <div class="rating-stars-display" id="summary-stars-display" aria-label="Rata-rata {{ number_format($averageRating, 1) }} dari 5 bintang">
                        @for ($s = 1; $s <= 5; $s++)
                            <span class="{{ $s <= round($averageRating) ? 'star-filled' : 'star-empty' }}">&#9733;</span>
                        @endfor
                    </div>
                    <p class="rating-score-caption" id="summary-rating-count">
                        {{ $ratingCount > 0 ? "Berdasarkan {$ratingCount} rating" : 'Belum ada rating' }}
                    </p>
                </div>

                <div class="rating-breakdown-card" id="rating-breakdown-list">
                    @foreach ($ratingBreakdown as $star => $info)
                        <div class="rating-bar-row" data-star="{{ $star }}">
                            <span class="rating-bar-label">{{ $star }} &#9733;</span>
                            <div class="rating-bar-track">
                                <div class="rating-bar-fill" style="width: {{ $info['percent'] }}%"></div>
                            </div>
                            <span class="rating-bar-count">{{ $info['count'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="detail-feedback-layout">
                <div class="detail-review-form-card">
                    <h3>Beri Rating Produk Ini</h3>
                    <form id="detail-rating-form" class="feedback-form" novalidate>
                        @csrf
                        <input type="hidden" id="detail-review-product-id" name="product_id" value="{{ $product->id }}">

                        <div class="star-picker-group">
                            <span class="star-picker-label">Rating Anda</span>
                            <div class="star-picker" role="radiogroup" aria-label="Pilih rating bintang 1 sampai 5">
                                @for ($i = 5; $i >= 1; $i--)
                                    <input
                                        type="radio"
                                        id="rating-star-{{ $i }}"
                                        name="rating"
                                        value="{{ $i }}"
                                        required
                                    >
                                    <label for="rating-star-{{ $i }}" title="{{ $i }} bintang">&#9733;</label>
                                @endfor
                            </div>
                            <span id="star-picker-hint" class="star-picker-hint">Pilih 1 - 5 bintang</span>
                        </div>

                        <label for="detail-review-name">Nama</label>
                        <input
                            id="detail-review-name"
                            name="nama_pengguna"
                            type="text"
                            maxlength="40"
                            value="{{ $prefillName }}"
                            placeholder="Namamu"
                            required
                        >

                        <label for="detail-review-pesan">Ulasan</label>
                        <textarea
                            id="detail-review-pesan"
                            name="pesan"
                            rows="4"
                            placeholder="Bagaimana kualitas dan kondisi produk ini?"
                            required
                        ></textarea>

                        <p id="detail-review-message" class="shop-status" role="status" aria-live="polite"></p>
                        <button type="submit" id="detail-review-submit" class="pay-button">Kirim Rating &amp; Ulasan</button>
                    </form>
                </div>

                <div class="detail-reviews-list-card">
                    <h3>Ulasan Pelanggan (<span id="detail-reviews-total">{{ $feedbacks->count() }}</span>)</h3>
                    <div id="detail-feedback-list" class="detail-feedback-list">
                        @forelse ($feedbacks as $fb)
                            <article class="feedback-item">
                                <div class="feedback-item-head">
                                    <p class="feedback-item-name">{{ $fb->nama_pengguna }}</p>
                                    @if ($fb->rating)
                                        <span class="feedback-stars" aria-label="{{ $fb->rating }} dari 5 bintang">
                                            {{ str_repeat('★', (int) $fb->rating) . str_repeat('☆', 5 - (int) $fb->rating) }}
                                        </span>
                                    @endif
                                </div>
                                <p class="feedback-item-date">{{ date('d M Y', strtotime($fb->tanggal)) }}</p>
                                <p class="feedback-item-pesan">{{ $fb->pesan }}</p>
                            </article>
                        @empty
                            <p class="shop-status">Belum ada ulasan untuk produk ini. Jadilah yang pertama memberi rating!</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('dialogs')
    <dialog id="detail-buy-dialog" class="shop-dialog" aria-labelledby="detail-buy-dialog-title">
        <form id="detail-checkout-form" novalidate>
            @csrf
            <div class="dialog-heading">
                <h2 id="detail-buy-dialog-title">Beli Produk</h2>
                <button type="button" id="close-buy-dialog" class="close-dialog" aria-label="Tutup">&times;</button>
            </div>
            <p class="selected-product">
                {{ $product->nama_produk }} &mdash; Rp {{ number_format($product->harga, 0, ',', '.') }}
            </p>

            <label for="detail-buyer-name">Nama pembeli</label>
            <input
                id="detail-buyer-name"
                name="buyerName"
                type="text"
                maxlength="80"
                value="{{ $prefillName }}"
                placeholder="Nama lengkap"
                required
            >

            <label for="detail-buyer-email">Email pembeli</label>
            <input
                id="detail-buyer-email"
                name="buyerEmail"
                type="email"
                maxlength="254"
                value="{{ $prefillEmail }}"
                placeholder="email@contoh.com"
                required
            >

            <label for="detail-quantity">Jumlah</label>
            <input
                id="detail-quantity"
                name="quantity"
                type="number"
                min="1"
                max="{{ min(20, max(1, (int) $product->stok)) }}"
                value="1"
                @if ($product->stok <= 0) disabled @endif
                required
            >

            <label for="detail-payment-method">Metode pembayaran</label>
            <select id="detail-payment-method" name="paymentMethod" @if ($product->stok <= 0) disabled @endif required>
                <option value="">Pilih metode</option>
                <option value="Transfer bank">Transfer bank</option>
                <option value="E-wallet">E-wallet</option>
                <option value="Tunai">Tunai</option>
            </select>

            <p id="detail-total" class="transaction-total">
                Total: Rp {{ number_format($product->harga, 0, ',', '.') }}
            </p>
            <p id="detail-checkout-message" class="shop-status" role="status" aria-live="polite"></p>
            <button
                id="detail-buy-button"
                type="submit"
                class="pay-button"
                @if ($product->stok <= 0) disabled @endif
            >
                {{ $product->stok > 0 ? 'Beli Sekarang' : 'Stok Habis' }}
            </button>
        </form>
    </dialog>

    <dialog id="preview-zoom-dialog" class="shop-dialog preview-zoom-dialog" aria-label="Preview Gambar Produk">
        <div class="dialog-heading">
            <h2>{{ $product->nama_produk }}</h2>
            <button type="button" id="close-preview-zoom" class="close-dialog" aria-label="Tutup">&times;</button>
        </div>
        <img src="{{ asset($product->foto) }}" alt="{{ $product->nama_produk }}" class="preview-zoom-img">
    </dialog>
@endpush
