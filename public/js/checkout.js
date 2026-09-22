document.addEventListener('DOMContentLoaded', async function () {
  function formatRupiah(num) {
    return 'Rp' + Number(num).toLocaleString('id-ID');
  }

  /* ---------- 1. DYNAMIC CHECKOUT SUMMARY ---------- */
  const itemsContainer = document.getElementById('checkoutItemsList');
  const shippingEl = document.getElementById('checkoutShipping');
  const totalEl = document.getElementById('checkoutTotal');
  const addressForm = document.getElementById('checkoutForm');
  let cartData = [];

  // If on checkout page (determined by existence of itemsContainer)
  if (itemsContainer) {
    const token = localStorage.getItem('sembakoku_token');
    if (!token) {
      sessionStorage.setItem('redirect_after_login', '/checkout');
      window.location.replace('/login?redirect=' + encodeURIComponent('/checkout') + '&notice=' + encodeURIComponent('Silakan login terlebih dahulu untuk melakukan checkout.'));
      return;
    }

    try {
      const res = await window.apiFetch('/cart');
      cartData = res.data && res.data.items ? res.data.items : [];
      
      if(cartData.length === 0) {
          window.location.href = '/keranjang';
          return;
      }

      let subtotal = 0;
      let html = cartData.map(function (item) {
        const qty = parseInt(item.qty, 10) || 1;
        const price = parseInt((item.price || item.harga), 10) || 0;
        const lineTotal = price * qty;
        subtotal += lineTotal;
        return (
          '<div class="summary-row">' +
            '<span>' + (item.name || item.nama) + ' x' + qty + '</span>' +
            '<strong>' + formatRupiah(lineTotal) + '</strong>' +
          '</div>'
        );
      }).join('');

      itemsContainer.innerHTML = html;

      const shipping = 10000;
      if (shippingEl) shippingEl.textContent = formatRupiah(shipping);
      if (totalEl) totalEl.textContent = formatRupiah(subtotal + shipping);
    } catch(e) {
      if(e.status === 401) window.location.href = '/login';
    }
  }

  // Auto-fill user profile in checkout form if logged in
  if (addressForm) {
    try {
      const userStr = localStorage.getItem('sembakoku_user');
      if (userStr) {
        const user = JSON.parse(userStr);
        const nameInput = addressForm.querySelector('input[name="name"]');
        const phoneInput = addressForm.querySelector('input[name="phone"]');
        const addressInput = addressForm.querySelector('textarea[name="address"]');
        if (nameInput && !nameInput.value && user.name) nameInput.value = user.name;
        if (phoneInput && !phoneInput.value && user.phone) phoneInput.value = user.phone;
        if (addressInput && !addressInput.value && user.address) addressInput.value = user.address;
      }
    } catch(e) {}
  }

  // Handle Checkout Submit
  if (addressForm) {
    addressForm.addEventListener('submit', async (e) => {
      e.preventDefault();

      const currentToken = localStorage.getItem('sembakoku_token');
      if (!currentToken) {
        sessionStorage.setItem('redirect_after_login', '/checkout');
        window.location.href = '/login?redirect=' + encodeURIComponent('/checkout') + '&notice=' + encodeURIComponent('Silakan login terlebih dahulu untuk melakukan checkout.');
        return;
      }
      
      // Get all input values
      const nameInput = addressForm.querySelector('input[name="name"]');
      const phoneInput = addressForm.querySelector('input[name="phone"]');
      const addressInput = addressForm.querySelector('textarea[name="address"], input[name="address"]');
      const cityInput = addressForm.querySelector('input[name="city"]');
      const postalCodeInput = addressForm.querySelector('input[name="postal_code"]');
      const notesInput = addressForm.querySelector('input[name="notes"]');
      
      const name = nameInput ? nameInput.value.trim() : '';
      const phone = phoneInput ? phoneInput.value.trim() : '';
      const address = addressInput ? addressInput.value.trim() : '';
      const city = cityInput && cityInput.value.trim() ? cityInput.value.trim() : 'Jakarta Selatan';
      const postal_code = postalCodeInput ? postalCodeInput.value.trim() : '';
      const notes = notesInput ? notesInput.value.trim() : '';
      
      // Get payment method
      const checkedPayment = document.querySelector('input[name="payment"]:checked');
      const paymentMethod = checkedPayment ? checkedPayment.value : 'Transfer Bank';
      
      let bankSub = null;
      if (paymentMethod === 'Transfer Bank') {
          const checkedBank = document.querySelector('input[name="bank_sub"]:checked');
          bankSub = checkedBank ? checkedBank.value : 'BCA';
      }

      const btn = addressForm.querySelector('button[type="submit"]');
      if(btn) {
          btn.disabled = true;
          btn.textContent = 'Memproses...';
      }

      try {
          const res = await window.apiFetch('/checkout', {
              method: 'POST',
              body: JSON.stringify({ 
                  name: name,
                  phone: phone,
                  address: address, 
                  city: city,
                  postal_code: postal_code,
                  payment_method: paymentMethod,
                  bank_sub: bankSub,
                  notes: notes
              })
          });

          if (res.status === 'success') {
              // Simpan ID pesanan di recent orders untuk akses tamu di riwayat pesanan
              try {
                  let recent = JSON.parse(localStorage.getItem('sembakoku_recent_orders') || '[]');
                  if (!recent.includes(res.data.id)) {
                      recent.unshift(res.data.id);
                      localStorage.setItem('sembakoku_recent_orders', JSON.stringify(recent.slice(0, 20)));
                  }
              } catch(e) {}

              // Refresh global cart badge
              if (typeof window.updateCartBadge === 'function') window.updateCartBadge();
              // Redirect to pembayaran page with order id
              window.location.href = '/pembayaran?order_id=' + res.data.id;
          }
      } catch(err) {
          let errorMsg = err.message || 'Gagal checkout';
          if (err.errors && typeof err.errors === 'object') {
              const firstKey = Object.keys(err.errors)[0];
              if (Array.isArray(err.errors[firstKey]) && err.errors[firstKey][0]) {
                  errorMsg = err.errors[firstKey][0];
              }
          }
          showToast(errorMsg, 'error');
          if(btn) {
              btn.disabled = false;
              btn.textContent = 'Bayar Sekarang';
          }
      }
    });
  }

  /* ---------- 2. DYNAMIC PEMBAYARAN PAGE ---------- */
  const urlParams = new URLSearchParams(window.location.search);
  const orderId = urlParams.get('order_id');
  
  if (window.location.pathname.includes('/pembayaran') && orderId) {
    const payMethodVal = document.getElementById('payMethodVal');
    const checkoutTotal = document.getElementById('checkoutTotal');
    const payOrderIdEl = document.getElementById('payOrderId');
    const payDeadlineText = document.getElementById('payDeadlineText');
    const shopeeCountdown = document.getElementById('shopeeCountdown');

    try {
        let order = null;
        try {
            const orderRes = await window.apiFetch('/orders/' + orderId);
            order = orderRes.data || orderRes;
        } catch(err) {
            const res = await window.apiFetch('/my-orders');
            const orders = (res.data && res.data.data) ? res.data.data : (res.data || []);
            order = orders.find(o => o.id == orderId || o.order_code == orderId);
        }

        if(!order) {
            window.location.href = '/riwayat-pesanan';
            return;
        }

        const grandTotal = order.grand_total || order.total_price || order.total || 0;
        const orderCode = order.order_code || order.order_number || ('#' + order.id);
        const paymentMethod = order.payment_method || '';
        const paymentBank = order.payment_bank || '';

        if(checkoutTotal) checkoutTotal.textContent = formatRupiah(grandTotal);
        if(payOrderIdEl) payOrderIdEl.textContent = orderCode;
        if(payMethodVal) {
            payMethodVal.textContent = paymentBank ? `${paymentMethod} (${paymentBank})` : paymentMethod;
        }

        const rawStatus = (order.order_status || order.status || '').toLowerCase();
        const isCancelled = rawStatus.includes('batal') || rawStatus === 'cancelled';
        const isPaid = rawStatus.includes('dibayar') || rawStatus === 'paid' || order.payment_status === 'paid';
        const isCod = (order.payment_method || '').toLowerCase().includes('cod');

        function applyExpiredUI() {
            if (window.__payCountdownInterval) {
                clearInterval(window.__payCountdownInterval);
                window.__payCountdownInterval = null;
            }

            const deadlineCard = document.getElementById('shopeeDeadlineCard');
            const payDeadlineTitle = document.getElementById('payDeadlineTitle');
            const payDeadlineText = document.getElementById('payDeadlineText');
            const shopeeCountdown = document.getElementById('shopeeCountdown');
            const timerBox = document.getElementById('shopeeTimerBox');

            if (deadlineCard) {
                deadlineCard.style.background = '#fef2f2';
                deadlineCard.style.borderColor = '#fecaca';
            }
            if (payDeadlineTitle) {
                payDeadlineTitle.textContent = 'PESANAN DIBATALKAN';
                payDeadlineTitle.style.color = '#dc2626';
            }
            if (payDeadlineText) {
                payDeadlineText.textContent = 'Waktu pembayaran (2 jam) telah berakhir';
                payDeadlineText.style.color = '#991b1b';
            }
            if (shopeeCountdown) {
                shopeeCountdown.textContent = '00:00:00';
            }
            if (timerBox) {
                timerBox.style.background = '#fee2e2';
                timerBox.style.color = '#dc2626';
            }

            const expiredAlertBox = document.getElementById('expiredAlertBox');
            if (expiredAlertBox) expiredAlertBox.style.display = 'block';

            // Hide payment detail boxes
            const vaContainer = document.getElementById('vaContainer');
            const qrisContainer = document.getElementById('qrisContainer');
            const codContainer = document.getElementById('codContainer');
            const midtransContainer = document.getElementById('midtransContainer');
            const shopeeAccordion = document.getElementById('shopeeAccordion');
            const btnCopyAmount = document.getElementById('btnCopyAmount');

            if (vaContainer) vaContainer.style.display = 'none';
            if (qrisContainer) qrisContainer.style.display = 'none';
            if (codContainer) codContainer.style.display = 'none';
            if (midtransContainer) midtransContainer.style.display = 'none';
            if (shopeeAccordion) shopeeAccordion.style.display = 'none';
            if (btnCopyAmount) btnCopyAmount.style.display = 'none';

            // Switch action buttons
            const normalBtns = document.getElementById('normalActionButtons');
            const expiredBtns = document.getElementById('expiredActionButtons');
            if (normalBtns) normalBtns.style.display = 'none';
            if (expiredBtns) expiredBtns.style.display = 'flex';
        }

        let orderCreatedAt = order.created_at ? new Date(order.created_at).getTime() : Date.now();
        if (isNaN(orderCreatedAt)) orderCreatedAt = Date.now();

        const TWO_HOURS_MS = 2 * 60 * 60 * 1000;
        const deadlineTime = orderCreatedAt + TWO_HOURS_MS;
        const isTimeExpired = !isPaid && !isCod && (Date.now() >= deadlineTime || order.is_expired);

        if (isCancelled || isTimeExpired) {
            applyExpiredUI();
            if (!isCancelled && isTimeExpired) {
                window.apiFetch('/orders/' + (order.id || orderId) + '/cancel-expired', { method: 'POST' }).catch(() => {});
            }
            return;
        }

        // Timer 2 Jam Berjalan
        if (shopeeCountdown && !isCod) {
            const deadlineDate = new Date(deadlineTime);
            const hh = String(deadlineDate.getHours()).padStart(2, '0');
            const mm = String(deadlineDate.getMinutes()).padStart(2, '0');
            if (payDeadlineText) {
                payDeadlineText.textContent = `Bayar sebelum pukul ${hh}:${mm} WIB (2 Jam)`;
            }

            async function tickCountdown() {
                const now = Date.now();
                const remaining = deadlineTime - now;

                if (remaining <= 0) {
                    applyExpiredUI();
                    try {
                        await window.apiFetch('/orders/' + (order.id || orderId) + '/cancel-expired', { method: 'POST' });
                    } catch(e) {}
                    if (typeof window.showToast === 'function') {
                        window.showToast('Batas waktu pembayaran 2 jam telah berakhir. Pesanan otomatis dibatalkan.', 'error');
                    }
                    return;
                }

                const totalSec = Math.floor(remaining / 1000);
                const h = Math.floor(totalSec / 3600);
                const m = Math.floor((totalSec % 3600) / 60);
                const s = totalSec % 60;

                shopeeCountdown.textContent = 
                    `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
            }

            tickCountdown();
            if (window.__payCountdownInterval) clearInterval(window.__payCountdownInterval);
            window.__payCountdownInterval = setInterval(tickCountdown, 1000);
        } else if (isCod) {
            if (payDeadlineText) payDeadlineText.textContent = 'Bayar tunai ke kurir saat barang tiba';
            if (shopeeCountdown) shopeeCountdown.textContent = 'COD';
        }

        window.__currentOrder = order;
        window.__currentSnapToken = order.snap_token || null;

        // Kontainer Pembayaran
        const vaContainer = document.getElementById('vaContainer');
        const qrisContainer = document.getElementById('qrisContainer');
        const codContainer = document.getElementById('codContainer');
        const midtransContainer = document.getElementById('midtransContainer');
        const shopeeAccordion = document.getElementById('shopeeAccordion');
        const vaBankTag = document.getElementById('vaBankTag');
        const vaBankTitle = document.getElementById('vaBankTitle');
        const vaNumberDisplay = document.getElementById('vaNumberDisplay');

        // Sembunyikan semua terlebih dahulu
        [vaContainer, qrisContainer, codContainer, midtransContainer].forEach(function (el) {
           if (el) el.style.display = 'none';
        });
        if (shopeeAccordion) shopeeAccordion.style.display = 'none';

        const isBankTransfer = paymentMethod.toLowerCase().includes('bank') || 
                               paymentMethod.toLowerCase().includes('va') || 
                               paymentMethod.toLowerCase().includes('transfer');

        if (isCod) {
            if (codContainer) codContainer.style.display = 'block';
            if (midtransContainer) midtransContainer.style.display = 'none';
            const deadlineCard = document.getElementById('shopeeDeadlineCard');
            if (deadlineCard) deadlineCard.style.display = 'none';
            const btnCheckStatus = document.getElementById('btnCheckStatus');
            if (btnCheckStatus) btnCheckStatus.style.display = 'none';
            const normalBtns = document.getElementById('normalActionButtons');
            if (normalBtns) normalBtns.style.display = 'flex';
        } else {
            // Semua transaksi non-tunai (QRIS & Virtual Account) dipusatkan ke Midtrans Snap
            if (midtransContainer) midtransContainer.style.display = 'block';
            if (codContainer) codContainer.style.display = 'none';
            const deadlineCard = document.getElementById('shopeeDeadlineCard');
            if (deadlineCard) deadlineCard.style.display = 'flex';
            const btnCheckStatus = document.getElementById('btnCheckStatus');
            if (btnCheckStatus) btnCheckStatus.style.display = 'block';
            const normalBtns = document.getElementById('normalActionButtons');
            if (normalBtns) normalBtns.style.display = 'flex';
        }

        // Handle upload receipt
        const uploadForm = document.getElementById('formUploadResi');
        const fileInput = document.getElementById('uploadFile');
        const btnBayarTop = document.getElementById('btnBayarTop');
        
        if (uploadForm && fileInput) {
            uploadForm.onsubmit = null;
            uploadForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                if(!fileInput.files[0]) {
                    showToast('Pilih file bukti terlebih dahulu', 'error');
                    return;
                }
                const btnSubmit = uploadForm.querySelector('button[type="submit"]');
                const origText = btnSubmit.textContent;
                if(btnSubmit) {
                    btnSubmit.disabled = true;
                    btnSubmit.textContent = 'Mengunggah...';
                }

                const formData = new FormData();
                formData.append('receipt', fileInput.files[0]);

                try {
                    const uploadRes = await window.apiFetch(`/orders/${order.id}/receipt`, {
                        method: 'POST',
                        body: formData
                    });
                    
                    showToast('Bukti transfer berhasil diunggah!');
                    setTimeout(() => {
                        window.location.href = '/riwayat-pesanan';
                    }, 2000);
                } catch(uploadErr) {
                    showToast(uploadErr.message || 'Gagal mengunggah bukti', 'error');
                    if(btnSubmit) {
                        btnSubmit.disabled = false;
                        btnSubmit.textContent = origText;
                    }
                }
            });
        }
        
        if(btnBayarTop) {
            btnBayarTop.addEventListener('click', () => {
                document.getElementById('uploadContainer').scrollIntoView({ behavior: 'smooth' });
            });
        }

    } catch(e) {
        showToast('Gagal memuat detail pesanan', 'error');
    }
  } else if (window.location.pathname.includes('/pembayaran') && !orderId) {
      window.location.href = '/riwayat-pesanan';
  }

  // Handle Payment Method Selection UI
  const paymentRadios = document.querySelectorAll('input[name="payment"]');
  paymentRadios.forEach(radio => {
    radio.addEventListener('change', (e) => {
      // Remove selected class from all containers
      document.querySelectorAll('.payment-option, .payment-option-accordion').forEach(el => {
        el.classList.remove('selected');
      });
      // Add selected class to the parent container of the checked radio
      const container = e.target.closest('.payment-option, .payment-option-accordion');
      if(container) {
        container.classList.add('selected');
      }
    });
  });

  // Handle Bank Sub-option Selection UI
  const bankRadios = document.querySelectorAll('input[name="bank_sub"]');
  const selectedVaLabel = document.getElementById('selectedVaLabel');
  const transferBankRadio = document.querySelector('input[name="payment"][value="Transfer Bank"]');

  bankRadios.forEach(radio => {
    radio.addEventListener('change', (e) => {
      // Ensure the parent payment radio is checked and triggers its change event
      if(transferBankRadio && !transferBankRadio.checked) {
          transferBankRadio.checked = true;
          transferBankRadio.dispatchEvent(new Event('change'));
      }
      
      // Remove selected class from all sub options
      document.querySelectorAll('.sub-option-item').forEach(el => {
        el.classList.remove('selected');
      });
      // Add selected class to the parent label
      const label = e.target.closest('.sub-option-item');
      if(label) {
        label.classList.add('selected');
        // Update label text
        const bankNameText = label.querySelectorAll('span')[1].textContent;
        if(selectedVaLabel) {
           selectedVaLabel.textContent = bankNameText;
        }
      }
    });
  });

  // UI Interactivity (Accordion, Copy text)
  document.querySelectorAll('.accordion-header').forEach(header => {
    header.addEventListener('click', () => {
      const parent = header.parentElement;
      parent.classList.toggle('active');
    });
  });

  document.querySelectorAll('.copy-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const text = btn.previousElementSibling.textContent;
      navigator.clipboard.writeText(text);
      showToast('Berhasil disalin: ' + text);
    });
  });

});

// Global helpers for pembayaran page
window.toggleAccordion = function(el) {
  const item = el.closest('.shopee-accordion-item');
  if (item) {
    item.classList.toggle('active');
  }
};

window.copyText = function(elementId, label) {
  const el = document.getElementById(elementId);
  if (!el) return;
  const text = el.textContent.trim();
  navigator.clipboard.writeText(text).then(() => {
    if (typeof window.showToast === 'function') {
      window.showToast((label || 'Teks') + ' berhasil disalin!');
    }
  }).catch(() => {
    if (typeof window.showToast === 'function') {
      window.showToast('Gagal menyalin', 'error');
    }
  });
};

window.payWithMidtrans = async function() {
  const urlParams = new URLSearchParams(window.location.search);
  const orderId = urlParams.get('order_id') || (window.__currentOrder ? window.__currentOrder.id : null);
  if (!orderId) {
    if (typeof window.showToast === 'function') {
      window.showToast('ID Pesanan tidak valid', 'error');
    }
    return;
  }

  const btn = document.getElementById('btnPayWithMidtrans');
  const origText = btn ? btn.innerHTML : '';
  if (btn) {
    btn.disabled = true;
    btn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="spin"><circle cx="12" cy="12" r="10" stroke-opacity="0.25"></circle><path d="M12 2a10 10 0 0 1 10 10"></path></svg> Membuka Midtrans...';
  }

  try {
    let snapToken = window.__currentSnapToken;
    if (!snapToken) {
      const res = await window.apiFetch(`/orders/${orderId}/snap-token`);
      if (res.status === 'success' && res.data && res.data.snap_token) {
        snapToken = res.data.snap_token;
        window.__currentSnapToken = snapToken;
      } else {
        throw new Error((res && res.message) ? res.message : 'Gagal memperoleh Snap Token Midtrans.');
      }
    }

    if (typeof window.snap === 'undefined' || typeof window.snap.pay !== 'function') {
      throw new Error('Script Midtrans Snap belum berhasil dimuat. Pastikan Anda terkoneksi ke internet.');
    }

    window.snap.pay(snapToken, {
      onSuccess: async function(result) {
        if (typeof window.showToast === 'function') {
          window.showToast('Pembayaran berhasil! Memperbarui status...', 'success');
        }
        try {
          const midtransId = (result && result.order_id) ? result.order_id : '';
          await window.apiFetch(`/orders/${orderId}/check-payment-status?midtrans_order_id=${encodeURIComponent(midtransId)}`, { method: 'POST' });
        } catch(e) {}
        setTimeout(() => {
          window.location.href = '/riwayat-pesanan';
        }, 1500);
      },
      onPending: async function(result) {
        if (typeof window.showToast === 'function') {
          window.showToast('Menunggu Anda menyelesaikan pembayaran.', 'info');
        }
        try {
          const midtransId = (result && result.order_id) ? result.order_id : '';
          await window.apiFetch(`/orders/${orderId}/check-payment-status?midtrans_order_id=${encodeURIComponent(midtransId)}`, { method: 'POST' });
        } catch(e) {}
      },
      onError: function(result) {
        window.__currentSnapToken = null;
        if (typeof window.showToast === 'function') {
          window.showToast('Pembayaran gagal atau dibatalkan.', 'error');
        }
      },
      onClose: function() {
        if (typeof window.showToast === 'function') {
          window.showToast('Popup pembayaran ditutup sebelum transaksi selesai.', 'info');
        }
      }
    });
  } catch (err) {
    if (typeof window.showToast === 'function') {
      window.showToast(err.message || 'Gagal membuka pembayaran Midtrans', 'error');
    }
  } finally {
    if (btn) {
      btn.disabled = false;
      btn.innerHTML = origText;
    }
  }
};

window.handleShopeeCheckStatus = async function() {
  const urlParams = new URLSearchParams(window.location.search);
  const orderId = urlParams.get('order_id') || (window.__currentOrder ? window.__currentOrder.id : null);
  if (!orderId) {
    window.location.href = '/riwayat-pesanan';
    return;
  }

  const btn = document.getElementById('btnCheckStatus');
  const origText = btn ? btn.textContent : '';
  if (btn) {
    btn.disabled = true;
    btn.textContent = 'Memeriksa status pembayaran...';
  }

  try {
    const res = await window.apiFetch(`/orders/${orderId}/check-payment-status`, { method: 'POST' });
    const orderData = (res && res.data) ? res.data : {};
    const rawStatus = (orderData.order_status || orderData.status || '').toLowerCase();
    const isPaid = (orderData.payment_status === 'paid' || rawStatus.includes('dibayar'));

    if (isPaid) {
      if (typeof window.showToast === 'function') {
        window.showToast('Pembayaran Anda terverifikasi lunas!', 'success');
      }
      setTimeout(() => {
        window.location.href = '/riwayat-pesanan';
      }, 1200);
      return;
    }

    if (rawStatus.includes('batal')) {
      if (typeof window.showToast === 'function') {
        window.showToast('Pesanan ini telah dibatalkan.', 'error');
      }
      setTimeout(() => {
        window.location.reload();
      }, 1000);
      return;
    }

    if (typeof window.showToast === 'function') {
      window.showToast('Pembayaran belum terdeteksi. Silakan selesaikan pembayaran via Midtrans.', 'info');
    }
  } catch (e) {
    if (typeof window.showToast === 'function') {
      window.showToast('Gagal memeriksa status pembayaran: ' + (e.message || 'terjadi kendala'), 'error');
    }
  } finally {
    if (btn) {
      btn.disabled = false;
      btn.textContent = origText;
    }
  }
};

window.handleBayarNanti = function() {
  window.location.href = '/riwayat-pesanan';
};

window.openChangeMethodModal = function() {
  const modal = document.getElementById('modalChangeMethod');
  if (modal) {
    if (window.__currentOrder && window.__currentOrder.payment_method) {
      const isCod = window.__currentOrder.payment_method.toLowerCase().includes('cod');
      const radioCod = modal.querySelector('input[value="COD (Bayar di Tempat)"]');
      const radioOnline = modal.querySelector('input[value="Pembayaran Online (Midtrans)"]');
      if (isCod && radioCod) {
        radioCod.checked = true;
      } else if (!isCod && radioOnline) {
        radioOnline.checked = true;
      }
    }
    modal.style.display = 'flex';
  }
};

window.closeChangeMethodModal = function() {
  const modal = document.getElementById('modalChangeMethod');
  if (modal) {
    modal.style.display = 'none';
  }
};

window.submitChangePaymentMethod = async function() {
  const urlParams = new URLSearchParams(window.location.search);
  const orderId = urlParams.get('order_id') || (window.__currentOrder ? window.__currentOrder.id : null);
  if (!orderId) {
    if (typeof window.showToast === 'function') window.showToast('ID Pesanan tidak ditemukan', 'error');
    return;
  }

  const selected = document.querySelector('input[name="new_payment_method"]:checked');
  if (!selected) {
    if (typeof window.showToast === 'function') window.showToast('Pilih metode pembayaran terlebih dahulu', 'error');
    return;
  }

  const btn = document.getElementById('btnSubmitChangeMethod');
  const origText = btn ? btn.textContent : '';
  if (btn) {
    btn.disabled = true;
    btn.textContent = 'Menyimpan...';
  }

  try {
    const res = await window.apiFetch(`/orders/${orderId}/change-payment-method`, {
      method: 'POST',
      body: JSON.stringify({ payment_method: selected.value })
    });

    if (res.status === 'success') {
      if (typeof window.showToast === 'function') {
        window.showToast('Metode pembayaran berhasil diubah!', 'success');
      }
      closeChangeMethodModal();
      setTimeout(() => {
        window.location.reload();
      }, 700);
    } else {
      throw new Error(res.message || 'Gagal mengubah metode pembayaran');
    }
  } catch (err) {
    if (typeof window.showToast === 'function') {
      window.showToast(err.message || 'Gagal mengubah metode pembayaran', 'error');
    }
    if (btn) {
      btn.disabled = false;
      btn.textContent = origText;
    }
  }
};
