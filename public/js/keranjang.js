document.addEventListener('DOMContentLoaded', function () {
  function formatRupiah(num) {
    return 'Rp' + Number(num).toLocaleString('id-ID');
  }

  const cartContainer = document.getElementById('cart-items-container');
  const cartLayout = document.getElementById('cart-layout');
  const cartEmpty = document.getElementById('cart-empty');
  const subtotalEl = document.getElementById('cart-subtotal');
  const shippingEl = document.getElementById('cart-shipping');
  const totalEl = document.getElementById('cart-total');
  const rowDiscount = document.getElementById('row-discount');
  const cartDiscount = document.getElementById('cart-discount');
  const voucherInput = document.getElementById('voucherCodeInput');
  const applyVoucherBtn = document.getElementById('btnApplyVoucher');
  const noticeBox = document.getElementById('voucherAppliedNotice');
  const appliedCodeText = document.getElementById('appliedCodeText');
  const removeVoucherBtn = document.getElementById('btnRemoveVoucher');
  let currentSubtotal = 0;

  async function loadCart() {
    try {
      if (cartContainer) cartContainer.innerHTML = '<div style="grid-column: 1/-1; padding: 2rem; text-align: center; color: var(--text-gray);">Memuat keranjang...</div>';
      const response = await window.apiFetch('/cart');
      const cart = response.data && response.data.items ? response.data.items : [];
      renderCart(cart);
    } catch (e) {
      if(e.status === 401) {
          window.location.href = '/login';
      }
    }
  }

  function renderCart(cart) {
    if (!cart || cart.length === 0) {
      if (cartLayout) cartLayout.style.display = 'none';
      if (cartEmpty) cartEmpty.style.display = 'block';
      if (subtotalEl) subtotalEl.textContent = formatRupiah(0);
      if (shippingEl) shippingEl.textContent = 'Dihitung saat checkout';
      if (totalEl) totalEl.textContent = formatRupiah(0);
      if (typeof window.updateCartBadge === 'function') window.updateCartBadge();
      return;
    }

    if (cartLayout) cartLayout.style.display = 'grid';
    if (cartEmpty) cartEmpty.style.display = 'none';

    let subtotal = 0;

    if (cartContainer) {
      cartContainer.innerHTML = cart.map(function (item) {
        const qty = parseInt(item.qty || item.qty, 10) || 1;
        // The API flattens the product details into the item object
        const price = parseInt(item.price || item.harga, 10) || 0;
        const lineTotal = price * qty;
        subtotal += lineTotal;

        const thumbHtml = item.image || item.gambar
          ? '<img src="' + (item.image || item.gambar) + '" alt="' + (item.name || item.nama) + '" style="width:100%;height:100%;object-fit:contain;">'
          : '<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:var(--primary-green);"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>';

        return (
          '<div class="cart-item" data-id="' + item.id + '" data-product-id="' + item.product_id + '">' +
            '<div class="cart-item-thumb">' + thumbHtml + '</div>' +
            '<div>' +
              '<div class="cart-item-name">' + (item.name || item.nama) + '</div>' +
              '<div class="cart-item-cat">' + (item.category || item.kategori || '-') + '</div>' +
            '</div>' +
            '<div class="cart-item-price">' + formatRupiah(price) + '</div>' +
            '<div class="qty-selector">' +
              '<button class="qty-minus" type="button">−</button>' +
              '<input type="number" value="' + qty + '" min="1" max="' + (item.stock || 100) + '">' +
              '<button class="qty-plus" type="button">+</button>' +
            '</div>' +
            '<div class="cart-item-subtotal">' + formatRupiah(lineTotal) + '</div>' +
            '<button class="cart-item-remove" aria-label="Hapus produk" type="button">' +
              '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>' +
            '</button>' +
          '</div>'
        );
      }).join('');

      bindCartItemEvents();
    }

    currentSubtotal = subtotal;
    updateSummaryWithVoucher(subtotal);

    if (typeof window.updateCartBadge === 'function') {
      window.updateCartBadge();
    }
  }

  function updateSummaryWithVoucher(subtotal) {
    let discount = 0;
    let storedVoucher = null;

    try {
      const vStr = sessionStorage.getItem('sembakoku_voucher');
      if (vStr) storedVoucher = JSON.parse(vStr);
    } catch(e) {}

    if (storedVoucher && subtotal > 0) {
      if (subtotal >= (storedVoucher.min_spend || 0)) {
        if (storedVoucher.discount_type === 'percent') {
          discount = (subtotal * parseFloat(storedVoucher.discount_value)) / 100;
          if (storedVoucher.max_discount && discount > parseFloat(storedVoucher.max_discount)) {
            discount = parseFloat(storedVoucher.max_discount);
          }
        } else {
          discount = Math.min(parseFloat(storedVoucher.discount_value || storedVoucher.discount_amount), subtotal);
        }
        discount = Math.round(discount);

        if (rowDiscount) {
          rowDiscount.style.display = 'flex';
          if (cartDiscount) cartDiscount.textContent = '-' + formatRupiah(discount);
        }
        if (noticeBox) {
          noticeBox.style.display = 'flex';
          if (appliedCodeText) appliedCodeText.textContent = storedVoucher.code;
        }
        if (voucherInput) voucherInput.value = storedVoucher.code;
      } else {
        // Subtotal below minimum spend
        sessionStorage.removeItem('sembakoku_voucher');
        if (rowDiscount) rowDiscount.style.display = 'none';
        if (noticeBox) noticeBox.style.display = 'none';
        showToast(`Promo ${storedVoucher.code} dibatalkan karena minimal belanja ${formatRupiah(storedVoucher.min_spend)} belum tercapai.`, 'error');
      }
    } else {
      if (rowDiscount) rowDiscount.style.display = 'none';
      if (noticeBox) noticeBox.style.display = 'none';
    }

    const finalTotal = Math.max(0, subtotal - discount);
    if (subtotalEl) subtotalEl.textContent = formatRupiah(subtotal);
    if (shippingEl) shippingEl.textContent = subtotal > 0 ? 'Dihitung saat checkout (mulai Rp14.000)' : 'Rp0';
    if (totalEl) totalEl.textContent = formatRupiah(finalTotal);
  }

  // Handle Apply Voucher Button
  if (applyVoucherBtn) {
    applyVoucherBtn.addEventListener('click', async function () {
      const code = voucherInput ? voucherInput.value.trim().toUpperCase() : '';
      if (!code) {
        showToast('Masukkan kode promo terlebih dahulu.', 'error');
        return;
      }

      applyVoucherBtn.disabled = true;
      applyVoucherBtn.textContent = 'Memeriksa...';

      try {
        const res = await window.apiFetch('/vouchers/apply', {
          method: 'POST',
          body: JSON.stringify({ code: code, subtotal: currentSubtotal })
        });

        if (res.status === 'success') {
          sessionStorage.setItem('sembakoku_voucher', JSON.stringify(res.data));
          showToast(res.message || 'Kode promo berhasil digunakan!');
          updateSummaryWithVoucher(currentSubtotal);
        }
      } catch (err) {
        showToast(err.message || 'Kode promo tidak valid.', 'error');
      } finally {
        applyVoucherBtn.disabled = false;
        applyVoucherBtn.textContent = 'Gunakan';
      }
    });
  }

  // Handle Remove Voucher Button
  if (removeVoucherBtn) {
    removeVoucherBtn.addEventListener('click', function () {
      sessionStorage.removeItem('sembakoku_voucher');
      if (voucherInput) voucherInput.value = '';
      showToast('Kode promo berhasil dihapus.');
      updateSummaryWithVoucher(currentSubtotal);
    });
  }

  async function updateQty(itemId, productId, newQty) {
    try {
      if (newQty < 1) {
         await deleteItem(itemId);
         return;
      }
      await window.apiFetch(`/cart/${itemId}`, {
          method: 'PUT',
          body: JSON.stringify({ qty: newQty })
      });
      loadCart();
    } catch (e) {
      showToast(e.message || 'Gagal mengubah jumlah', 'error');
      loadCart(); // reload to reset invalid changes
    }
  }

  async function deleteItem(itemId) {
    try {
      await window.apiFetch(`/cart/${itemId}`, {
          method: 'DELETE'
      });
      showToast('Item dihapus dari keranjang');
      loadCart();
    } catch (e) {
      showToast('Gagal menghapus item', 'error');
    }
  }

  function bindCartItemEvents() {
    if (!cartContainer) return;

    cartContainer.querySelectorAll('.cart-item').forEach(function (itemEl) {
      const itemId = itemEl.getAttribute('data-id');
      const productId = itemEl.getAttribute('data-product-id');
      const minusBtn = itemEl.querySelector('.qty-minus');
      const plusBtn = itemEl.querySelector('.qty-plus');
      const input = itemEl.querySelector('input');
      const removeBtn = itemEl.querySelector('.cart-item-remove');

      if (minusBtn) {
        minusBtn.addEventListener('click', function () {
          const currentQty = parseInt(input.value);
          updateQty(itemId, productId, currentQty - 1);
        });
      }

      if (plusBtn) {
        plusBtn.addEventListener('click', function () {
          const currentQty = parseInt(input.value);
          updateQty(itemId, productId, currentQty + 1);
        });
      }

      if (input) {
        input.addEventListener('change', function () {
          const val = parseInt(input.value, 10);
          updateQty(itemId, productId, isNaN(val) ? 1 : val);
        });
      }

      if (removeBtn) {
        removeBtn.addEventListener('click', function () {
          deleteItem(itemId);
        });
      }
    });
  }

  const checkoutBtn = document.getElementById('btnCheckoutKeranjang') || document.querySelector('a[href*="/checkout"]');
  if (checkoutBtn) {
    checkoutBtn.addEventListener('click', function (e) {
      const token = localStorage.getItem('sembakoku_token');
      if (!token) {
        e.preventDefault();
        sessionStorage.setItem('redirect_after_login', '/checkout');
        window.location.href = '/login?redirect=' + encodeURIComponent('/checkout') + '&notice=' + encodeURIComponent('Silakan login terlebih dahulu untuk melakukan checkout.');
      }
    });
  }

  loadCart();
});
