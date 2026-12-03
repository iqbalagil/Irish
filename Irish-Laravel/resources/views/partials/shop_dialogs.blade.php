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
