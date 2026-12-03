const profileDialog = document.querySelector('#profile-dialog');
const profileForm = document.querySelector('#profile-form');
const salesRows = document.querySelector('#sales-rows');
const cancelProfileBtn = document.querySelector('#cancel-profile');
const receiptDialog = document.querySelector('#receipt-dialog');
const receiptBody = document.querySelector('#receipt-body');
const closeReceiptBtn = document.querySelector('#close-receipt');
const rupiah = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });

function openProfileModal() {
  if (!profileDialog || !profileForm) return;
  const namaEl = document.querySelector('#nama_admin') || document.querySelector('#sidebar-admin-name');
  const emailEl = document.querySelector('#email_admin') || document.querySelector('#sidebar-admin-email');
  if (namaEl && profileForm.elements.adminName) {
    profileForm.elements.adminName.value = namaEl.textContent.trim();
  }
  if (emailEl && profileForm.elements.adminEmail) {
    profileForm.elements.adminEmail.value = emailEl.textContent.trim();
  }
  const msg = document.querySelector('#profile-message');
  if (msg) msg.textContent = '';
  profileDialog.showModal();
}

document.querySelectorAll('#edit-profile, #open-profile, .js-open-profile').forEach((trigger) => {
  trigger.addEventListener('click', openProfileModal);
});

if (cancelProfileBtn && profileDialog) {
  cancelProfileBtn.addEventListener('click', () => profileDialog.close());
}

if (profileDialog) {
  profileDialog.addEventListener('click', (event) => {
    if (event.target === profileDialog) profileDialog.close();
  });
}

if (salesRows) {
  salesRows.addEventListener('click', (event) => {
    const button = event.target.closest('button[data-transaction-id]');
    if (!button || !salesRows.contains(button)) return;
    const { transactionId, productName, quantity, buyerName, buyerEmail, paymentMethod, total, status } = button.dataset;

    if (receiptDialog && receiptBody) {
      const rows = [
        ['Kode Transaksi', transactionId || '-'],
        ['Produk', `${productName || '-'} × ${quantity || 1}`],
        ['Pembeli', buyerName || '-'],
        ['Email', buyerEmail || '-'],
        ['Metode Pembayaran', paymentMethod || '-'],
        ['Total', rupiah.format(Number(total || 0))],
        ['Status', status || '-'],
      ];
      receiptBody.replaceChildren();
      for (const [label, value] of rows) {
        const row = document.createElement('div');
        row.className = 'receipt-row';
        const keyEl = document.createElement('strong');
        keyEl.textContent = label;
        const valEl = document.createElement('span');
        valEl.textContent = value;
        row.append(keyEl, valEl);
        receiptBody.append(row);
      }
      receiptDialog.showModal();
    } else {
      window.alert(
        `Detail Transaksi (${status})\n${productName} × ${quantity}\nPembeli: ${buyerName} (${buyerEmail})\nMetode: ${paymentMethod}\nTotal: ${rupiah.format(Number(total || 0))}`
      );
    }
  });
}

if (closeReceiptBtn && receiptDialog) {
  closeReceiptBtn.addEventListener('click', () => receiptDialog.close());
  receiptDialog.addEventListener('click', (event) => {
    if (event.target === receiptDialog) receiptDialog.close();
  });
}
