const productList = document.querySelector('#product-list');
const productsStatus = document.querySelector('#products-status');
const dialog = document.querySelector('#transaction-dialog');
const form = document.querySelector('#transaction-form');
const quantityInput = document.querySelector('#quantity');
const payButton = document.querySelector('#pay-button');
const transactionMessage = document.querySelector('#transaction-message');
const rupiah = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });
const catalogSearch = document.querySelector('#catalog-search');
const catalogCategory = document.querySelector('#catalog-category');
const catalogPagination = document.querySelector('#catalog-pagination');
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
let products = [];
let selectedProduct = null;
let currentPage = 1;
let searchTimer = null;

function renderProducts(list) {
  if (!productList) return;
  productList.replaceChildren();
  for (const product of list) {
    const card = document.createElement('article');
    card.className = 'product-card';
    const img = document.createElement('img');
    img.src = product.image;
    img.alt = product.name;
    img.width = 223;
    img.height = 223;
    img.style.imageRendering = 'auto';
    img.style.objectFit = 'cover';
    const body = document.createElement('div');
    body.className = 'product-body';
    const title = document.createElement('h3');
    title.textContent = product.name;
    const category = document.createElement('span');
    category.className = 'product-category';
    category.textContent = product.category;
    const description = document.createElement('p');
    description.textContent = product.description;
    const price = document.createElement('strong');
    price.textContent = rupiah.format(product.price);
    const stock = document.createElement('span');
    stock.className = 'product-stock';
    stock.textContent = `Stok: ${product.stock}`;
    const button = document.createElement('button');
    button.type = 'button';
    button.dataset.productId = String(product.id);
    button.textContent = 'Beli produk';
    const feedbackBtn = document.createElement('button');
    feedbackBtn.type = 'button';
    feedbackBtn.className = 'product-feedback-btn';
    feedbackBtn.dataset.feedbackProductId = String(product.id);
    feedbackBtn.textContent = 'Ulasan produk';
    const actions = document.createElement('div');
    actions.className = 'product-card-actions';
    actions.append(button, feedbackBtn);
    body.append(title, category, description, price, stock, actions);
    card.append(img, body);
    productList.append(card);
  }
}

function renderPagination(meta) {
  if (!catalogPagination) return;
  catalogPagination.replaceChildren();
  const lastPage = Number(meta?.last_page || 1);
  const page = Number(meta?.current_page || 1);
  if (lastPage <= 1) return;

  const addPageBtn = (label, targetPage, disabled, active = false) => {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = `page-btn${active ? ' is-active' : ''}`;
    btn.textContent = label;
    btn.disabled = disabled;
    if (!disabled && !active) {
      btn.addEventListener('click', () => loadProducts(targetPage));
    }
    catalogPagination.append(btn);
  };

  addPageBtn('Sebelumnya', page - 1, page <= 1);
  for (let i = 1; i <= lastPage; i += 1) {
    addPageBtn(String(i), i, false, i === page);
  }
  addPageBtn('Berikutnya', page + 1, page >= lastPage);
}

async function loadProducts(page = currentPage) {
  if (!productList) return;
  currentPage = Math.max(1, Number(page) || 1);
  const params = new URLSearchParams({ page: String(currentPage), per_page: '8' });
  const q = (catalogSearch?.value || '').trim();
  const cat = catalogCategory?.value || '';
  if (q) params.set('q', q);
  if (cat) params.set('category', cat);

  try {
    const response = await fetch(`/api/products?${params.toString()}`);
    if (!response.ok) throw new Error(`HTTP ${response.status}`);
    const payload = await response.json();
    const list = Array.isArray(payload) ? payload : payload?.data;
    if (!Array.isArray(list)) throw new Error('Format produk tidak sesuai.');
    products = list;

    if (catalogCategory && Array.isArray(payload?.categories)) {
      const current = catalogCategory.value;
      catalogCategory.innerHTML = '<option value="">Semua Kategori</option>';
      for (const c of payload.categories) {
        const opt = document.createElement('option');
        opt.value = c;
        opt.textContent = c;
        catalogCategory.append(opt);
      }
      catalogCategory.value = current;
    }

    renderProducts(products);
    renderPagination(payload?.meta);
    if (productsStatus) {
      const total = Number(payload?.meta?.total ?? products.length);
      productsStatus.textContent = total > 0
        ? `${total} outfit tersedia. Pilih outfit untuk membeli.`
        : 'Tidak ada outfit yang sesuai.';
    }
  } catch (error) {
    if (productsStatus) {
      productsStatus.textContent = 'Outfit gagal dimuat dari database. Muat ulang halaman.';
    }
    console.error('Gagal memuat produk:', error);
  }
}

catalogSearch?.addEventListener('input', () => {
  window.clearTimeout(searchTimer);
  searchTimer = window.setTimeout(() => loadProducts(1), 250);
});
catalogCategory?.addEventListener('change', () => loadProducts(1));

document.querySelector('#header-search-link')?.addEventListener('click', (event) => {
  if (catalogSearch) {
    event.preventDefault();
    catalogSearch.focus();
    catalogSearch.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }
});

function updateTotal() {
  if (!selectedProduct || !quantityInput) return;
  const quantity = Number(quantityInput.value);
  const totalEl = document.querySelector('#transaction-total');
  if (!totalEl) return;
  totalEl.textContent =
    Number.isInteger(quantity) && quantity > 0 && quantity <= 20
      ? `Total: ${rupiah.format(selectedProduct.price * quantity)}`
      : 'Masukkan jumlah 1 sampai 20.';
}

if (productList && dialog && form && quantityInput) {
  productList.addEventListener('mousedown', (event) => {
    if (event.button !== 0) return;
    const button = event.target.closest('button[data-product-id]');
    if (!button || !productList.contains(button)) return;
    button.classList.add('is-pressed');
    window.setTimeout(() => button.classList.remove('is-pressed'), 180);
  });

  productList.addEventListener('click', (event) => {
    const button = event.target.closest('button[data-product-id]');
    if (!button || !productList.contains(button)) return;
    selectedProduct = products.find((product) => String(product.id) === button.dataset.productId);
    if (!selectedProduct) return;
    form.reset();
    quantityInput.value = '1';
    if (transactionMessage) transactionMessage.textContent = '';
    const selectedEl = document.querySelector('#selected-product');
    if (selectedEl) {
      selectedEl.textContent = `${selectedProduct.name} — ${rupiah.format(selectedProduct.price)} / unit`;
    }
    updateTotal();
    dialog.showModal();
    document.querySelector('#buyer-name')?.focus();
  });

  quantityInput.addEventListener('input', updateTotal);
  document.querySelector('#close-transaction')?.addEventListener('click', () => dialog.close());
  dialog.addEventListener('click', (event) => {
    if (event.target === dialog) dialog.close();
  });

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (!selectedProduct || !form.reportValidity()) return;
    const quantity = Number(quantityInput.value);
    if (!Number.isInteger(quantity) || quantity < 1 || quantity > 20) return;

    if (payButton) payButton.disabled = true;
    if (transactionMessage) transactionMessage.textContent = 'Memproses transaksi...';
    try {
      const response = await fetch('/api/checkout', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify({
          productId: selectedProduct.id,
          buyerName: form.elements.buyerName.value.trim(),
          buyerEmail: form.elements.buyerEmail.value.trim(),
          quantity,
          paymentMethod: form.elements.paymentMethod.value,
        }),
      });
      const result = await response.json();
      if (!response.ok || result.success === false) {
        throw new Error(result.error || `HTTP ${response.status}`);
      }

      const trxCode = result.id || result.kode_transaksi || '';
      const prodName = result.productName || selectedProduct.name;
      form.dispatchEvent(new CustomEvent('transaction:paid', {
        bubbles: true,
        detail: { ...result, id: trxCode, productName: prodName },
      }));
      dialog.close();
      window.alert(`${prodName} berhasil dibeli (${trxCode}). Pembayaran masuk.`);
      await loadProducts();
    } catch (error) {
      if (transactionMessage) transactionMessage.textContent = `Transaksi gagal: ${error.message}`;
    } finally {
      if (payButton) payButton.disabled = false;
    }
  });
}

document.querySelector('.style')?.addEventListener('transaction:paid', (event) => {
  if (productsStatus) {
    productsStatus.textContent = `Pembayaran ${event.detail.id} berhasil disimpan ke database.`;
  }
});

window.addEventListener('load', () => {
  loadProducts();
});

// ── Home Carousel Dots ────────────────────────────────────────
const carouselEl = document.querySelector('.carousel');
const carouselTrack = document.querySelector('#carousel-track');
const carouselDots = document.querySelectorAll('#carousel-dots .dot');

if (carouselEl && carouselTrack && carouselDots.length > 0) {
  carouselDots.forEach((dot) => {
    dot.addEventListener('click', () => {
      const index = Number(dot.dataset.slide || 0);
      const slide = carouselTrack.children[index];
      if (!slide) return;
      carouselEl.scrollTo({ left: slide.offsetLeft - carouselTrack.offsetLeft, behavior: 'smooth' });
      carouselDots.forEach((d) => d.classList.remove('on'));
      dot.classList.add('on');
    });
  });
}

// ── Burger Sidebar Navigation ─────────────────────────────────
const navToggle   = document.querySelector('#nav-toggle');
const navSidebar  = document.querySelector('#nav-sidebar');
const navBackdrop = document.querySelector('#nav-backdrop');
const navClose    = document.querySelector('#nav-close');

function setSidebarOpen(open) {
  if (!navSidebar || !navBackdrop || !navToggle) return;
  navSidebar.classList.toggle('is-open', open);
  navBackdrop.classList.toggle('is-open', open);
  navSidebar.setAttribute('aria-hidden', String(!open));
  navToggle.setAttribute('aria-expanded', String(open));
}

navToggle?.addEventListener('click', () => setSidebarOpen(true));
navClose?.addEventListener('click', () => setSidebarOpen(false));
navBackdrop?.addEventListener('click', () => setSidebarOpen(false));
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && navSidebar?.classList.contains('is-open')) {
    setSidebarOpen(false);
  }
});

function escHtml(str) {
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

// ── Per-Product Feedback Dialog ───────────────────────────────
const pfDialog   = document.querySelector('#product-feedback-dialog');
const pfForm     = document.querySelector('#product-feedback-form');
const pfList     = document.querySelector('#pf-list');
const pfMessage  = document.querySelector('#pf-message');
const pfProdId   = document.querySelector('#pf-product-id');
const pfProdName = document.querySelector('#pf-product-name');

async function loadProductFeedbacks(productId) {
  if (!pfList) return;
  pfList.innerHTML = '<p class="shop-status">Memuat ulasan...</p>';
  try {
    const res = await fetch(`/api/feedback?product_id=${encodeURIComponent(productId)}`);
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    const data = await res.json();
    if (!Array.isArray(data) || data.length === 0) {
      pfList.innerHTML = '<p class="shop-status">Belum ada ulasan untuk produk ini.</p>';
      return;
    }
    pfList.replaceChildren();
    for (const fb of data) {
      const item = document.createElement('div');
      item.className = 'feedback-item';
      item.innerHTML = `
        <p class="feedback-item-name">${escHtml(fb.nama_pengguna)}</p>
        <p class="feedback-item-date">${escHtml(fb.tanggal)}</p>
        <p class="feedback-item-pesan">${escHtml(fb.pesan)}</p>
      `;
      pfList.append(item);
    }
  } catch (err) {
    pfList.innerHTML = '<p class="shop-status">Gagal memuat ulasan produk.</p>';
  }
}

if (productList && pfDialog && pfForm) {
  productList.addEventListener('click', (event) => {
    const btn = event.target.closest('button[data-feedback-product-id]');
    if (!btn || !productList.contains(btn)) return;
    const product = products.find((p) => String(p.id) === btn.dataset.feedbackProductId);
    if (!product) return;

    pfForm.reset();
    pfProdId.value = String(product.id);
    pfProdName.textContent = `${product.name} — ${product.category}`;
    pfMessage.textContent = '';
    pfDialog.showModal();
    loadProductFeedbacks(product.id);
  });

  document.querySelector('#close-product-feedback')?.addEventListener('click', () => pfDialog.close());
  pfDialog.addEventListener('click', (event) => {
    if (event.target === pfDialog) pfDialog.close();
  });
}

if (pfForm) {
  pfForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!pfForm.reportValidity()) return;
    const submitBtn = pfForm.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    pfMessage.textContent = 'Mengirim...';
    pfMessage.style.color = '';

    try {
      const body = new FormData(pfForm);
      const res  = await fetch('/api/feedback', {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
        },
        body,
      });
      const data = await res.json();
      if (!res.ok || data.success === false) throw new Error(data.error || `HTTP ${res.status}`);

      const currentId = pfProdId.value;
      pfForm.reset();
      pfProdId.value = currentId;
      pfMessage.textContent = 'Ulasan produk berhasil dikirim!';
      pfMessage.style.color = '#2e9e5b';
      await loadProductFeedbacks(currentId);
    } catch (err) {
      pfMessage.textContent = `Gagal: ${err.message}`;
      pfMessage.style.color = '#da4242';
    } finally {
      submitBtn.disabled = false;
    }
  });
}

// ── Public Booking Dialog ─────────────────────────────────────
const publicBookingDialog = document.querySelector('#public-booking-dialog');
const pbTempatId = document.querySelector('#pb-tempat-id');
const pbPlaceInfo = document.querySelector('#pb-place-info');

if (publicBookingDialog && pbTempatId && pbPlaceInfo) {
  document.querySelectorAll('.js-book-place').forEach((btn) => {
    btn.addEventListener('click', () => {
      pbTempatId.value = btn.dataset.placeId || '';
      const price = rupiah.format(Number(btn.dataset.placePrice || 0));
      pbPlaceInfo.textContent = `${btn.dataset.placeName} — ${price} / jam`;
      publicBookingDialog.showModal();
    });
  });

  document.querySelector('#close-public-booking')?.addEventListener('click', () => publicBookingDialog.close());
  publicBookingDialog.addEventListener('click', (event) => {
    if (event.target === publicBookingDialog) publicBookingDialog.close();
  });
}

// ── Edit Public Booking Dialog ────────────────────────────────
const editPublicBookingDialog = document.querySelector('#edit-public-booking-dialog');
const editPublicBookingForm = document.querySelector('#edit-public-booking-form');

if (editPublicBookingDialog && editPublicBookingForm) {
  document.querySelectorAll('.js-edit-my-booking').forEach((btn) => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.bookingId;
      editPublicBookingForm.action = `/booking/${id}/update`;
      document.querySelector('#epb-tempat-id').value = btn.dataset.tempatId || '';
      document.querySelector('#epb-nama').value = btn.dataset.nama || '';
      document.querySelector('#epb-hp').value = btn.dataset.hp || '';
      document.querySelector('#epb-tanggal').value = btn.dataset.tanggal || '';
      document.querySelector('#epb-mulai').value = btn.dataset.mulai || '';
      document.querySelector('#epb-selesai').value = btn.dataset.selesai || '';
      document.querySelector('#epb-keperluan').value = btn.dataset.keperluan || '';
      editPublicBookingDialog.showModal();
    });
  });

  document.querySelector('#close-edit-public-booking')?.addEventListener('click', () => editPublicBookingDialog.close());
  editPublicBookingDialog.addEventListener('click', (event) => {
    if (event.target === editPublicBookingDialog) editPublicBookingDialog.close();
  });
}
