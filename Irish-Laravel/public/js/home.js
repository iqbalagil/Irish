const productList = document.querySelector('#product-list');
const productsStatus = document.querySelector('#products-status');
const rupiah = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });
const catalogSearch = document.querySelector('#catalog-search');
const catalogCategory = document.querySelector('#catalog-category');
const catalogPagination = document.querySelector('#catalog-pagination');
let products = [];
let currentPage = 1;
let searchTimer = null;

function renderProducts(list) {
  if (!productList) return;
  productList.replaceChildren();
  for (const product of list) {
    const detailUrl = `/katalog/${encodeURIComponent(product.id)}`;
    const card = document.createElement('article');
    card.className = 'product-card';
    const imgLink = document.createElement('a');
    imgLink.href = detailUrl;
    imgLink.className = 'product-card-media';
    imgLink.setAttribute('aria-label', `Lihat detail ${product.name}`);
    const img = document.createElement('img');
    img.src = product.image;
    img.alt = product.name;
    img.width = 223;
    img.height = 223;
    img.style.imageRendering = 'auto';
    img.style.objectFit = 'cover';
    imgLink.append(img);
    const body = document.createElement('div');
    body.className = 'product-body';
    const title = document.createElement('h3');
    const titleLink = document.createElement('a');
    titleLink.href = detailUrl;
    titleLink.className = 'product-title-link';
    titleLink.textContent = product.name;
    title.append(titleLink);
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
    const buyLink = document.createElement('a');
    buyLink.href = detailUrl;
    buyLink.className = 'product-buy-link';
    buyLink.textContent = 'Beli produk';
    const actions = document.createElement('div');
    actions.className = 'product-card-actions';
    actions.append(buyLink);
    body.append(title, category, description, price, stock, actions);
    card.append(imgLink, body);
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
  navToggle.classList.toggle('is-open', open);
  navSidebar.setAttribute('aria-hidden', String(!open));
  navToggle.setAttribute('aria-expanded', String(open));
  navToggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
}

navToggle?.addEventListener('click', () => {
  const isOpen = navSidebar?.classList.contains('is-open') ?? false;
  setSidebarOpen(!isOpen);
});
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
