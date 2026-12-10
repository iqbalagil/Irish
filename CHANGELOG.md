# Changelog

All notable changes to the **IRISH** project are documented in this file.

## [2026-12-10] Product Detail Buy Dialog

### Changed
- **Product Detail Checkout (`resources/views/katalog/show.blade.php`)**:
  - Replaced the inline **Beli Produk** form with a red **Beli Produk** trigger button (`#open-buy-dialog`, styled with `.pay-button` / `var(--red)`).
  - Moved the checkout form (`#detail-checkout-form`) into a modal dialog (`#detail-buy-dialog` using `.shop-dialog`) inside `@push('dialogs')`.
- **Product Detail Script (`public/js/product-detail.js`)**:
  - Added open, close, and backdrop-click handlers for `#detail-buy-dialog` and updated `syncStockUi()` to sync `#open-buy-dialog` when stock changes.
- **Styling (`public/css/home.css`)**:
  - Added `.detail-buy-actions` and `.detail-buy-trigger` styles for the product detail **Beli Produk** button.

## [2026-12-10] Product Detail Page, Customer Ratings & Catalog Flow Cleanup

### Added
- **Product Detail Page (`GET /katalog/{id}`, `katalog.show`)**:
  - `KatalogController::show()` loads approved products (`status_pengajuan = 'disetujui'`), associated customer feedback, average rating, and 1–5 star rating breakdown.
  - `resources/views/katalog/show.blade.php` with:
    - Large product image preview and zoom modal (`#preview-zoom-dialog`).
    - Live stock badge (`#detail-stock-badge`) and inline **Beli Produk** checkout form (`POST /api/checkout`).
    - Bottom **Rating & Ulasan Pelanggan** section with average score, star breakdown bars, interactive 5-star rating form (`POST /api/feedback`), and customer feedback list.
  - `public/js/product-detail.js` for image zoom, live total/stock updates on purchase, and live rating submission & summary recalculation.
- **Database & Feedback Rating Support**:
  - Migration `2026_12_10_144126_add_rating_to_feedback_data_table.php` adding nullable `rating` (`unsignedTinyInteger`) to `feedback_data`.
  - Updated `FeedbackData` model (`$fillable` and `$casts`) and `FeedbackController` (`index` and `store` with 1–5 star validation).

### Changed
- **Catalog & Home Product Cards (`public/js/home.js`)**:
  - Consolidated card actions into a single **Beli produk** link pointing directly to `/katalog/{id}` (alongside clickable image and title).
- **Styling (`public/css/home.css`)**:
  - Styled `.product-category` badge with `Arial`, `1px solid var(--red)` border, `#fff` background, and `var(--red)` text.
  - Added `.product-buy-link` button styling and responsive layout styles for the product detail page and rating section.

### Removed
- Removed the `#transaction-dialog` ("Beli produk" modal) and `#product-feedback-dialog` ("Ulasan produk" modal) along with `resources/views/partials/shop_dialogs.blade.php` and their `@include` / JS handlers from `home/index.blade.php`, `katalog/index.blade.php`, and `public/js/home.js`.
