(() => {
  const page = document.querySelector('.product-detail-page');
  if (!page) return;

  const productId = Number(page.dataset.productId || 0);
  const unitPrice = Number(page.dataset.productPrice || 0);
  let currentStock = Number(page.dataset.productStock || 0);
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const rupiah = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
  });

  function escHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  // ── Image Preview Zoom Dialog ──────────────────────────────
  const zoomDialog = document.querySelector('#preview-zoom-dialog');
  const openZoomBtn = document.querySelector('#open-preview-zoom');
  const previewImg = document.querySelector('#detail-preview-img');
  const closeZoomBtn = document.querySelector('#close-preview-zoom');

  if (zoomDialog) {
    const openZoom = () => zoomDialog.showModal();
    openZoomBtn?.addEventListener('click', openZoom);
    previewImg?.addEventListener('click', openZoom);
    closeZoomBtn?.addEventListener('click', () => zoomDialog.close());
    zoomDialog.addEventListener('click', (e) => {
      if (e.target === zoomDialog) zoomDialog.close();
    });
  }

  // ── Buy Product Dialog & Stock Update ──────────────────────
  const buyDialog = document.querySelector('#detail-buy-dialog');
  const openBuyBtn = document.querySelector('#open-buy-dialog');
  const closeBuyBtn = document.querySelector('#close-buy-dialog');
  const checkoutForm = document.querySelector('#detail-checkout-form');
  const qtyInput = document.querySelector('#detail-quantity');
  const paymentSelect = document.querySelector('#detail-payment-method');
  const totalEl = document.querySelector('#detail-total');
  const buyBtn = document.querySelector('#detail-buy-button');
  const checkoutMsg = document.querySelector('#detail-checkout-message');
  const stockBadge = document.querySelector('#detail-stock-badge');

  if (buyDialog) {
    openBuyBtn?.addEventListener('click', () => {
      if (currentStock <= 0) return;
      if (checkoutMsg) {
        checkoutMsg.textContent = '';
        checkoutMsg.style.color = '';
      }
      updateCheckoutTotal();
      buyDialog.showModal();
    });
    closeBuyBtn?.addEventListener('click', () => buyDialog.close());
    buyDialog.addEventListener('click', (e) => {
      if (e.target === buyDialog) buyDialog.close();
    });
  }

  function syncStockUi() {
    if (stockBadge) {
      stockBadge.textContent = currentStock > 0 ? `Stok: ${currentStock}` : 'Stok Habis';
      stockBadge.classList.toggle('is-available', currentStock > 0);
      stockBadge.classList.toggle('is-empty', currentStock <= 0);
    }
    const outOfStock = currentStock <= 0;
    if (qtyInput) {
      qtyInput.max = String(Math.min(20, Math.max(1, currentStock)));
      qtyInput.disabled = outOfStock;
      if (!outOfStock && Number(qtyInput.value) > currentStock) {
        qtyInput.value = String(currentStock);
      }
    }
    if (paymentSelect) paymentSelect.disabled = outOfStock;
    if (openBuyBtn) {
      openBuyBtn.disabled = outOfStock;
      openBuyBtn.textContent = outOfStock ? 'Stok Habis' : 'Beli Produk';
    }
    if (buyBtn) {
      buyBtn.disabled = outOfStock;
      buyBtn.textContent = outOfStock ? 'Stok Habis' : 'Beli Sekarang';
    }
  }

  function updateCheckoutTotal() {
    if (!qtyInput || !totalEl) return;
    const qty = Number(qtyInput.value);
    const maxAllowed = Math.min(20, Math.max(1, currentStock));
    if (!Number.isInteger(qty) || qty < 1 || qty > maxAllowed) {
      totalEl.textContent = `Masukkan jumlah 1 sampai ${maxAllowed}.`;
      return;
    }
    totalEl.textContent = `Total: ${rupiah.format(unitPrice * qty)}`;
  }

  qtyInput?.addEventListener('input', updateCheckoutTotal);

  checkoutForm?.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (currentStock <= 0) return;
    if (!checkoutForm.reportValidity()) return;

    const quantity = Number(qtyInput?.value || 0);
    if (!Number.isInteger(quantity) || quantity < 1 || quantity > Math.min(20, currentStock)) {
      if (checkoutMsg) {
        checkoutMsg.textContent = `Jumlah harus antara 1 dan ${Math.min(20, currentStock)}.`;
        checkoutMsg.style.color = '#da4242';
      }
      return;
    }

    if (buyBtn) buyBtn.disabled = true;
    if (checkoutMsg) {
      checkoutMsg.textContent = 'Memproses transaksi...';
      checkoutMsg.style.color = '';
    }

    try {
      const response = await fetch('/api/checkout', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify({
          productId,
          buyerName: checkoutForm.elements.buyerName.value.trim(),
          buyerEmail: checkoutForm.elements.buyerEmail.value.trim(),
          quantity,
          paymentMethod: checkoutForm.elements.paymentMethod.value,
        }),
      });
      const result = await response.json();
      if (!response.ok || result.success === false) {
        throw new Error(result.error || `HTTP ${response.status}`);
      }

      currentStock = Math.max(0, currentStock - quantity);
      syncStockUi();
      updateCheckoutTotal();

      const trxCode = result.id || result.kode_transaksi || '';
      if (checkoutMsg) {
        checkoutMsg.textContent = `Pembelian berhasil (${trxCode})! Total: ${rupiah.format(result.total ?? unitPrice * quantity)}.`;
        checkoutMsg.style.color = '#2e9e5b';
      }
    } catch (err) {
      if (checkoutMsg) {
        checkoutMsg.textContent = `Transaksi gagal: ${err.message}`;
        checkoutMsg.style.color = '#da4242';
      }
    } finally {
      if (buyBtn && currentStock > 0) buyBtn.disabled = false;
    }
  });

  // ── Star Picker Hint ───────────────────────────────────────
  const ratingLabels = {
    1: '1 Bintang — Kurang memuaskan',
    2: '2 Bintang — Cukup',
    3: '3 Bintang — Lumayan',
    4: '4 Bintang — Bagus',
    5: '5 Bintang — Sangat bagus!',
  };
  const starHint = document.querySelector('#star-picker-hint');
  const starRadios = document.querySelectorAll('.star-picker input[name="rating"]');

  starRadios.forEach((radio) => {
    radio.addEventListener('change', () => {
      if (starHint) {
        starHint.textContent = ratingLabels[Number(radio.value)] || 'Pilih 1 - 5 bintang';
      }
    });
  });

  // ── Submit Rating & Refresh Summary ────────────────────────
  const ratingForm = document.querySelector('#detail-rating-form');
  const reviewMsg = document.querySelector('#detail-review-message');
  const reviewSubmit = document.querySelector('#detail-review-submit');
  const feedbackList = document.querySelector('#detail-feedback-list');
  const reviewsTotalEl = document.querySelector('#detail-reviews-total');
  const topAvgEl = document.querySelector('#detail-top-avg');
  const topCountEl = document.querySelector('#detail-top-count');
  const summaryAvgEl = document.querySelector('#summary-avg-score');
  const summaryStarsEl = document.querySelector('#summary-stars-display');
  const summaryCountEl = document.querySelector('#summary-rating-count');
  const breakdownEl = document.querySelector('#rating-breakdown-list');

  function updateRatingSummary(list) {
    const rated = list.filter((fb) => Number.isInteger(fb.rating) && fb.rating >= 1 && fb.rating <= 5);
    const count = rated.length;
    const avg = count > 0
      ? (rated.reduce((sum, fb) => sum + fb.rating, 0) / count)
      : 0;
    const avgText = avg.toFixed(1);
    const rounded = Math.round(avg);

    if (topAvgEl) topAvgEl.textContent = avgText;
    if (topCountEl) topCountEl.textContent = `(${count} rating)`;
    if (summaryAvgEl) summaryAvgEl.textContent = avgText;
    if (summaryCountEl) {
      summaryCountEl.textContent = count > 0 ? `Berdasarkan ${count} rating` : 'Belum ada rating';
    }
    if (reviewsTotalEl) reviewsTotalEl.textContent = String(list.length);

    if (summaryStarsEl) {
      let starsHtml = '';
      for (let s = 1; s <= 5; s += 1) {
        starsHtml += `<span class="${s <= rounded ? 'star-filled' : 'star-empty'}">&#9733;</span>`;
      }
      summaryStarsEl.innerHTML = starsHtml;
    }

    if (breakdownEl) {
      for (let star = 5; star >= 1; star -= 1) {
        const row = breakdownEl.querySelector(`.rating-bar-row[data-star="${star}"]`);
        if (!row) continue;
        const starCount = rated.filter((fb) => fb.rating === star).length;
        const pct = count > 0 ? Math.round((starCount / count) * 100) : 0;
        const fill = row.querySelector('.rating-bar-fill');
        const countSpan = row.querySelector('.rating-bar-count');
        if (fill) fill.style.width = `${pct}%`;
        if (countSpan) countSpan.textContent = String(starCount);
      }
    }
  }

  async function refreshFeedbacks() {
    if (!feedbackList) return;
    const res = await fetch(`/api/feedback?product_id=${encodeURIComponent(productId)}`);
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    const list = await res.json();
    if (!Array.isArray(list)) return;

    updateRatingSummary(list);

    if (list.length === 0) {
      feedbackList.innerHTML = '<p class="shop-status">Belum ada ulasan untuk produk ini. Jadilah yang pertama memberi rating!</p>';
      return;
    }

    feedbackList.replaceChildren();
    for (const fb of list) {
      const item = document.createElement('article');
      item.className = 'feedback-item';
      const starsHtml = fb.rating
        ? `<span class="feedback-stars" aria-label="${fb.rating} dari 5 bintang">${'★'.repeat(fb.rating)}${'☆'.repeat(5 - fb.rating)}</span>`
        : '';
      item.innerHTML = `
        <div class="feedback-item-head">
          <p class="feedback-item-name">${escHtml(fb.nama_pengguna)}</p>
          ${starsHtml}
        </div>
        <p class="feedback-item-date">${escHtml(fb.tanggal)}</p>
        <p class="feedback-item-pesan">${escHtml(fb.pesan)}</p>
      `;
      feedbackList.append(item);
    }
  }

  ratingForm?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const selectedStar = ratingForm.querySelector('input[name="rating"]:checked');
    if (!selectedStar) {
      if (reviewMsg) {
        reviewMsg.textContent = 'Silakan pilih rating 1 sampai 5 bintang terlebih dahulu.';
        reviewMsg.style.color = '#da4242';
      }
      return;
    }
    if (!ratingForm.reportValidity()) return;

    if (reviewSubmit) reviewSubmit.disabled = true;
    if (reviewMsg) {
      reviewMsg.textContent = 'Mengirim ulasan...';
      reviewMsg.style.color = '';
    }

    try {
      const body = new FormData(ratingForm);
      const res = await fetch('/api/feedback', {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
        },
        body,
      });
      const data = await res.json();
      if (!res.ok || data.success === false) {
        throw new Error(data.error || `HTTP ${res.status}`);
      }

      const savedName = ratingForm.elements.nama_pengguna.value;
      ratingForm.reset();
      ratingForm.elements.product_id.value = String(productId);
      ratingForm.elements.nama_pengguna.value = savedName;
      if (starHint) starHint.textContent = 'Pilih 1 - 5 bintang';

      await refreshFeedbacks();

      if (reviewMsg) {
        reviewMsg.textContent = 'Terima kasih! Rating dan ulasan kamu berhasil disimpan.';
        reviewMsg.style.color = '#2e9e5b';
      }
    } catch (err) {
      if (reviewMsg) {
        reviewMsg.textContent = `Gagal: ${err.message}`;
        reviewMsg.style.color = '#da4242';
      }
    } finally {
      if (reviewSubmit) reviewSubmit.disabled = false;
    }
  });
})();
