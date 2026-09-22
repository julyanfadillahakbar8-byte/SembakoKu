document.addEventListener('DOMContentLoaded', async () => {
  const pillTabs = document.querySelectorAll('.pill-tab');
  const modal = document.getElementById('modalDetailPesanan');
  const emptyMsg = document.getElementById('emptyOrders');
  const listContainer = document.getElementById('ordersListContainer');

  function formatRupiah(num) {
    return 'Rp' + Number(num || 0).toLocaleString('id-ID');
  }

  // State to hold fetched orders
  let ordersList = [];

  // ---------- FETCH ORDERS ----------
  try {
    if (emptyMsg) {
       emptyMsg.style.display = 'block';
       emptyMsg.innerHTML = 'Memuat pesanan...';
    }
    
    // Check if there are recent guest orders stored locally
    let guestIds = [];
    try {
      const stored = localStorage.getItem('sembakoku_recent_orders');
      if (stored) guestIds = JSON.parse(stored);
    } catch(e) {}

    const queryParams = guestIds.length > 0 ? '?guest_ids=' + encodeURIComponent(guestIds.join(',')) : '';
    const res = await window.apiFetch('/my-orders' + queryParams);
    
    let extracted = [];
    if (res && res.data) {
        if (Array.isArray(res.data)) {
            extracted = res.data;
        } else if (Array.isArray(res.data.data)) {
            extracted = res.data.data;
        }
    }
    ordersList = extracted;
    renderOrders(ordersList);
  } catch(e) {
    console.error('Error fetching orders:', e);
    if(e.status === 401) {
        window.location.href = '/login';
        return;
    }
    if (emptyMsg) {
      emptyMsg.innerHTML = '<p style="color:red;">Gagal memuat pesanan.</p>';
      emptyMsg.style.display = 'block';
    }
  }

  function renderOrders(orders) {
    if (!listContainer) return;
    listContainer.innerHTML = '';

    const isEn = (localStorage.getItem('sembakoku_lang') === 'en');

    if (!orders || orders.length === 0) {
      if (emptyMsg) {
        emptyMsg.style.display = 'block';
        emptyMsg.innerHTML = `
          <div style="font-size: 3rem; margin-bottom: 12px; color: var(--border);"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align:middle;"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg></div>
          <h3 style="color: var(--dark-green); margin-bottom: 8px;">Belum ada pesanan</h3>
          <p style="font-size: 0.9rem;">Anda belum pernah melakukan pemesanan. Yuk, mulai belanja sekarang!</p>
          <a href="/" class="btn btn--primary" style="margin-top: 16px;">Mulai Belanja</a>
        `;
      }
      return;
    }
    if (emptyMsg) emptyMsg.style.display = 'none';

    const cardsHtml = orders.map(o => {
      let thumbsHtml = '';
      const items = o.items || [];
      const maxThumbs = Math.min(items.length, 3);
      for (let i = 0; i < maxThumbs; i++) {
        let productImg = '/placeholder.svg';
        if (items[i]) {
            if (items[i].image_url || items[i].image || items[i].gambar) {
                productImg = items[i].image_url || items[i].image || items[i].gambar;
            } else if (items[i].product) {
                productImg = items[i].product.image_url || items[i].product.image || items[i].product.gambar || '/placeholder.svg';
            }
        }
        if (productImg && !productImg.startsWith('http') && !productImg.startsWith('/')) {
            productImg = '/' + productImg;
        }
        const imgHtml = `<img src="${productImg}" style="width:100%;height:100%;object-fit:contain;border-radius:6px;" alt="${items[i].product_name || 'Produk'}" onerror="this.onerror=null;this.src='/placeholder.svg';">`;
        thumbsHtml += `<div class="order-product-thumb">${imgHtml}</div>`;
      }

      // Safe status detection
      const rawStatus = (o.order_status || o.status || 'Menunggu Pembayaran').toString();
      const statusLower = rawStatus.toLowerCase();
      
      let statusClass = o.status_class || 'status-menunggu';
      let statusDisplay = rawStatus;
      let actionHtml = '';

      const isExpired = o.is_expired || (!statusLower.includes('batal') && !statusLower.includes('dibayar') && statusLower.includes('menunggu') && (Date.now() - new Date(o.created_at).getTime() >= 2 * 3600 * 1000));

      const isEn = (localStorage.getItem('sembakoku_lang') === 'en');

      if (isExpired || statusLower.includes('batal') || statusLower === 'cancelled') {
          statusClass = 'status-dibatalkan';
          statusDisplay = isEn ? 'Cancelled' : 'Dibatalkan';
          actionHtml = `<a href="/produk" class="btn btn--outline btn--sm">${isEn ? 'Order Again' : 'Pesan Lagi'}</a>`;
      } else if (statusLower.includes('menunggu') || statusLower === 'pending' || statusLower === 'unpaid') {
          statusClass = 'status-menunggu';
          statusDisplay = isEn ? 'Waiting for Payment' : 'Menunggu Pembayaran';
          actionHtml = `<a href="/pembayaran?order_id=${o.id}" class="btn btn--primary btn--sm">${isEn ? 'Pay Now' : 'Bayar Sekarang'}</a>`;
      } else if (statusLower.includes('dibayar') || statusLower === 'paid') {
          statusClass = 'status-dibayar';
          statusDisplay = isEn ? 'Paid' : 'Dibayar';
      } else if (statusLower.includes('proses') || statusLower === 'processing') {
          statusClass = 'status-diproses';
          statusDisplay = isEn ? 'In Process' : 'Diproses';
      } else if (statusLower.includes('kirim') || statusLower === 'shipped') {
          statusClass = 'status-diproses';
          statusDisplay = isEn ? 'Shipped' : 'Dikirim';
      } else if (statusLower.includes('selesai') || statusLower === 'completed') {
          statusClass = 'status-selesai';
          statusDisplay = isEn ? 'Completed' : 'Selesai';
      }

      o.statusDisplay = statusDisplay;
      o.statusClass = statusClass;

      const orderCode = o.order_code || o.order_number || o.orderId || ('#' + o.id);
      const displayCode = orderCode.startsWith('#') ? orderCode : '#' + orderCode;
      const grandTotal = parseFloat(o.grand_total || o.total_price || o.total || 0);

      const isUnpaidOrCancelled = statusLower.includes('menunggu') || statusLower.includes('batal');

      return `
        <div class="order-card" data-order-id="${o.id}" data-status="${statusDisplay.toLowerCase()}">
          <div class="order-card-top">
            <div>
              <div class="order-id">${displayCode}</div>
              <div class="order-date">${new Date(o.created_at).toLocaleString('id-ID')}</div>
            </div>
            <span class="status-tag ${statusClass}">${statusDisplay}</span>
          </div>
          <div class="order-products">
            ${thumbsHtml}
            <span style="font-size:0.85rem;color:var(--text-gray);">${items.length} produk</span>
          </div>
          <div class="order-footer">
            <span class="order-total">Total: ${formatRupiah(grandTotal)}</span>
            <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
              ${actionHtml}
              ${!isUnpaidOrCancelled ? `
                <button type="button" class="btn-lacak-pesanan" onclick="window.location.href='/lacak-pesanan?order=${encodeURIComponent(o.tracking_number || orderCode)}'">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                  ${isEn ? 'Track' : 'Lacak'}
                </button>
              ` : ''}
              ${!isUnpaidOrCancelled ? (
                (o.has_review || o.review) ?
                `<span style="display:inline-flex;align-items:center;gap:4px;font-size:0.8rem;color:#16a34a;background:#f0fdf4;border:1px solid #bbf7d0;padding:4px 10px;border-radius:6px;font-weight:700;"><svg width="13" height="13" viewBox="0 0 24 24" fill="#16a34a"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg> ${isEn ? 'Reviewed' : 'Sudah Diulas'}</span>` :
                `<button type="button" class="btn btn--outline btn--sm btn-ulasan" data-review-order-id="${o.id}">${isEn ? 'Leave a Review' : 'Beri Ulasan'}</button>`
              ) : ''}
              <button class="btn btn--ghost btn--sm btn-card-detail" data-id="${o.id}">${isEn ? 'Details' : 'Detail'}</button>
            </div>
          </div>
        </div>
      `;
    }).join('');

    listContainer.innerHTML = cardsHtml;

    // Bind Detail Buttons
    document.querySelectorAll('.btn-card-detail').forEach(btn => {
        btn.addEventListener('click', () => {
            openOrderDetail(btn.getAttribute('data-id'));
        });
    });

    // Bind Review Buttons
    document.querySelectorAll('[data-review-order-id]').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.getAttribute('data-review-order-id');
            openModalUlasan(id);
        });
    });
  }

  // ---------- TAB FILTERING ----------
  if (pillTabs.length) {
    pillTabs.forEach(tab => {
      tab.addEventListener('click', () => {
        pillTabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');

        const filterStatus = tab.textContent.trim().toLowerCase();
        const currentOrderCards = document.querySelectorAll('.order-card');
        
        currentOrderCards.forEach(card => {
          const cardStatus = (card.getAttribute('data-status') || '').toLowerCase();
          if (filterStatus === 'semua' || filterStatus === 'all' || cardStatus.includes(filterStatus)) {
            card.style.display = '';
          } else {
            card.style.display = 'none';
          }
        });
      });
    });
  }

  // ---------- ORDER DETAILS MODAL ----------
  function openOrderDetail(id) {
    if (!modal) return;
    const data = ordersList.find(o => o.id == id);
    if (!data) return;

    const orderCode = data.order_code || data.order_number || data.orderId || ('#' + data.id);
    const displayCode = orderCode.startsWith('#') ? orderCode : '#' + orderCode;

    const grandTotal = parseFloat(data.grand_total || data.total_price || data.total || 0);
    const shippingFee = parseFloat(data.shipping_fee || 10000);
    const subtotal = parseFloat(data.subtotal || (grandTotal - shippingFee));

    const statusTag = document.getElementById('detailStatus');
    if (statusTag) {
        statusTag.textContent = data.statusDisplay || data.order_status || 'Diproses';
        statusTag.className = 'status-tag ' + (data.statusClass || 'status-menunggu');
    }

    const orderIdEl = document.getElementById('detailOrderId');
    if (orderIdEl) orderIdEl.textContent = displayCode;

    const resiEl = document.getElementById('detailResi');
    if (resiEl) resiEl.textContent = data.tracking_number || data.resi || '-';

    const copyResiBtn = document.getElementById('btnDetailCopyResi');
    if (copyResiBtn) {
        copyResiBtn.onclick = () => {
            if (data.tracking_number) {
                navigator.clipboard.writeText(data.tracking_number);
                showToast('Nomor resi berhasil disalin!');
            }
        };
    }

    const dateEl = document.getElementById('detailDate');
    if (dateEl) dateEl.textContent = new Date(data.created_at).toLocaleString('id-ID');

    const paymentEl = document.getElementById('detailPayment');
    if (paymentEl) {
        paymentEl.textContent = data.payment_bank ? `${data.payment_method} (${data.payment_bank})` : data.payment_method;
    }

    const courierEl = document.getElementById('detailCourier');
    if (courierEl) courierEl.textContent = data.courier_service || 'SembakoExpress Instant';

    const addressEl = document.getElementById('detailAddress');
    if (addressEl) {
        addressEl.innerHTML = `
            <strong>${data.shipping_address || '-'}</strong><br>
            <span style="font-size:13px; color:#666;">Penerima: ${data.customer_name || '-'} (${data.customer_phone || '-'})</span><br>
            <span style="font-size:13px; color:#666;">Catatan: ${data.notes || '-'}</span>
        `;
    }

    // Items
    const itemsHtml = (data.items || []).map(item => {
        const itemPrice = parseFloat(item.price || item.harga || 0);
        const itemQty = parseInt(item.qty || item.quantity || 1, 10);
        const itemSubtotal = parseFloat(item.subtotal || (itemPrice * itemQty));
        let itemImg = item.image_url || item.image || item.gambar || (item.product && (item.product.image_url || item.product.image || item.product.gambar)) || '/placeholder.svg';
        if (itemImg && !itemImg.startsWith('http') && !itemImg.startsWith('/')) {
            itemImg = '/' + itemImg;
        }

        return `
            <div class="detail-item-row" style="display:flex; align-items:center; gap:12px; margin-bottom:10px; padding-bottom:8px; border-bottom:1px solid #f1f5f9;">
                <div style="width:44px; height:44px; border-radius:6px; background:#f8fafc; border:1px solid #e2e8f0; display:flex; align-items:center; justify-content:center; overflow:hidden; flex-shrink:0;">
                    <img src="${itemImg}" alt="${item.product_name || item.name || 'Produk'}" style="width:100%; height:100%; object-fit:contain;" onerror="this.onerror=null; this.src='/placeholder.svg';">
                </div>
                <div style="flex:1;">
                    <div style="font-weight:600; font-size:0.9rem; color:#1e293b;">${item.product_name || item.name || 'Produk'}</div>
                    <div style="font-size:0.82rem; color:#64748b;">${itemQty} x ${formatRupiah(itemPrice)}</div>
                </div>
                <div style="font-weight:700; font-size:0.95rem; color:#1e293b;">${formatRupiah(itemSubtotal)}</div>
            </div>
        `;
    }).join('');
    
    const detailItemsEl = document.getElementById('detailItems');
    if (detailItemsEl) detailItemsEl.innerHTML = itemsHtml;

    const subtotalEl = document.getElementById('detailSubtotal');
    if (subtotalEl) subtotalEl.textContent = formatRupiah(subtotal);

    const shippingEl = document.getElementById('detailShipping');
    if (shippingEl) shippingEl.textContent = formatRupiah(shippingFee);

    const totalEl = document.getElementById('detailTotal');
    if (totalEl) totalEl.textContent = formatRupiah(grandTotal);

    // Detail Action Slot (Beri Ulasan if paid/active)
    const actionSlot = document.getElementById('detailActionSlot');
    if (actionSlot) {
      const isUnpaidOrCancelled = (data.statusDisplay || data.order_status || '').toLowerCase().includes('menunggu') || (data.statusDisplay || data.order_status || '').toLowerCase().includes('batal');
      if (!isUnpaidOrCancelled) {
        if (data.has_review || data.review) {
          actionSlot.innerHTML = `<span style="display:inline-flex;align-items:center;gap:4px;font-size:0.8rem;color:#16a34a;background:#f0fdf4;border:1px solid #bbf7d0;padding:5px 12px;border-radius:6px;font-weight:700;"><svg width="13" height="13" viewBox="0 0 24 24" fill="#16a34a"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg> Sudah Diulas</span>`;
        } else {
          actionSlot.innerHTML = `<button type="button" class="btn btn--primary btn--sm" id="btnDetailReview" style="padding:6px 14px;font-size:0.84rem;font-weight:700;">Beri Ulasan</button>`;
          const btnDetailReview = document.getElementById('btnDetailReview');
          if (btnDetailReview) {
            btnDetailReview.addEventListener('click', () => {
              closeModal();
              openModalUlasan(data.id);
            });
          }
        }
      } else {
        actionSlot.innerHTML = '';
      }
    }

    modal.classList.add('is-open');
    modal.style.display = 'flex';
  }

  function closeModal() {
    if (modal) {
      modal.classList.remove('is-open');
      modal.style.display = 'none';
    }
  }

  // Modal close events
  if (modal) {
    const closeBtns = modal.querySelectorAll('[data-close-modal]');
    closeBtns.forEach(btn => {
      btn.addEventListener('click', closeModal);
    });
    modal.addEventListener('click', (e) => {
      if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && modal.classList.contains('is-open')) {
        closeModal();
      }
    });
  }

  /* =========================================================================
   * 4. MODAL BERI ULASAN (REVIEWS & RATINGS)
   * ========================================================================= */
  const modalUlasan = document.getElementById('modalUlasan');
  let currentReviewOrderId = null;
  let selectedRating = 5;
  let selectedTags = [];
  let selectedPhotoFile = null;
  let selectedVideoFile = null;

  const ratingDescriptions = {
    1: 'Sangat Kecewa',
    2: 'Kurang Puas',
    3: 'Cukup Baik',
    4: 'Puas & Sesuai',
    5: 'Sangat Puas!'
  };

  function updateStarUI(val) {
    selectedRating = val;
    const ratingInput = document.getElementById('ulasanRating');
    if (ratingInput) ratingInput.value = val;

    // Update stars color in selector
    const stars = document.querySelectorAll('#ulasanStars .star');
    stars.forEach(s => {
      const sVal = parseInt(s.getAttribute('data-value'), 10);
      if (sVal <= val) {
        s.style.color = '#f59e0b';
      } else {
        s.style.color = '#cbd5e1';
      }
    });

    // Update badge stars and text
    const badgeText = document.getElementById('ulasanRatingBadgeText');
    if (badgeText) badgeText.textContent = ratingDescriptions[val] || 'Sangat Puas!';

    const badgeStars = document.getElementById('ulasanRatingBadgeStars');
    if (badgeStars) {
      let starSvg = '';
      for (let i = 1; i <= 5; i++) {
        const fill = i <= val ? '#f59e0b' : '#cbd5e1';
        starSvg += `<svg width="14" height="14" viewBox="0 0 24 24" fill="${fill}" style="color:${fill}"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>`;
      }
      badgeStars.innerHTML = starSvg;
    }
  }

  function openModalUlasan(orderId) {
    if (!modalUlasan) return;
    const order = ordersList.find(o => o.id == orderId);
    if (!order) return;

    currentReviewOrderId = order.id;
    const code = order.order_code || order.order_number || ('#' + order.id);
    const badgeEl = document.getElementById('ulasanOrderBadge');
    if (badgeEl) {
      badgeEl.textContent = 'Pesanan ' + (code.startsWith('#') ? code : '#' + code);
    }

    // Reset form state
    updateStarUI(5);
    selectedTags = [];
    selectedPhotoFile = null;
    selectedVideoFile = null;

    document.querySelectorAll('.ulasan-tag-btn').forEach(btn => btn.classList.remove('active'));

    const textarea = document.getElementById('ulasanText');
    if (textarea) textarea.value = '';
    const charCount = document.getElementById('ulasanCharCount');
    if (charCount) {
      charCount.textContent = '0 / 500';
      charCount.style.color = '#64748b';
    }

    // Reset media
    const photoInput = document.getElementById('ulasanPhoto');
    if (photoInput) photoInput.value = '';
    const photoPlaceholder = document.getElementById('uploadPlaceholder');
    const photoPreviewWrap = document.getElementById('previewContainer');
    const photoPreview = document.getElementById('photoPreview');
    if (photoPlaceholder) photoPlaceholder.style.display = 'flex';
    if (photoPreviewWrap) photoPreviewWrap.style.display = 'none';
    if (photoPreview) photoPreview.src = '';

    const videoInput = document.getElementById('ulasanVideo');
    if (videoInput) videoInput.value = '';
    const videoPlaceholder = document.getElementById('uploadVideoPlaceholder');
    const videoPreviewWrap = document.getElementById('videoPreviewContainer');
    const videoPreview = document.getElementById('videoPreview');
    if (videoPlaceholder) videoPlaceholder.style.display = 'flex';
    if (videoPreviewWrap) videoPreviewWrap.style.display = 'none';
    if (videoPreview) { videoPreview.pause(); videoPreview.removeAttribute('src'); }

    modalUlasan.classList.add('is-open');
    modalUlasan.style.display = 'flex';
  }

  function closeModalUlasan() {
    if (modalUlasan) {
      modalUlasan.classList.remove('is-open');
      modalUlasan.style.display = 'none';
    }
    const videoPreview = document.getElementById('videoPreview');
    if (videoPreview) { videoPreview.pause(); }
  }

  // Star click & hover
  const starEls = document.querySelectorAll('#ulasanStars .star');
  starEls.forEach(star => {
    star.addEventListener('click', () => {
      const val = parseInt(star.getAttribute('data-value'), 10);
      updateStarUI(val);
    });
    star.addEventListener('mouseenter', () => {
      const val = parseInt(star.getAttribute('data-value'), 10);
      starEls.forEach(s => {
        const sVal = parseInt(s.getAttribute('data-value'), 10);
        s.style.color = sVal <= val ? '#f59e0b' : '#cbd5e1';
      });
    });
  });
  const starsWrap = document.getElementById('ulasanStars');
  if (starsWrap) {
    starsWrap.addEventListener('mouseleave', () => {
      updateStarUI(selectedRating);
    });
  }

  // Tags toggle
  document.querySelectorAll('.ulasan-tag-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      btn.classList.toggle('active');
      const tagText = btn.getAttribute('data-tag') || btn.textContent.trim();
      if (btn.classList.contains('active')) {
        if (!selectedTags.includes(tagText)) selectedTags.push(tagText);
      } else {
        selectedTags = selectedTags.filter(t => t !== tagText);
      }
    });
  });

  // Textarea char count
  const ulasanTextarea = document.getElementById('ulasanText');
  const ulasanCharCount = document.getElementById('ulasanCharCount');
  if (ulasanTextarea && ulasanCharCount) {
    ulasanTextarea.addEventListener('input', () => {
      const len = ulasanTextarea.value.length;
      ulasanCharCount.textContent = `${len} / 500`;
      if (len < 5) {
        ulasanCharCount.style.color = '#ef4444';
      } else {
        ulasanCharCount.style.color = '#64748b';
      }
    });
  }

  // Photo upload handling
  const photoInput = document.getElementById('ulasanPhoto');
  const photoPlaceholder = document.getElementById('uploadPlaceholder');
  const photoPreviewWrap = document.getElementById('previewContainer');
  const photoPreview = document.getElementById('photoPreview');
  const btnRemovePhoto = document.getElementById('btnRemovePhoto');

  if (photoInput) {
    photoInput.addEventListener('change', (e) => {
      const file = e.target.files[0];
      if (!file) return;
      if (file.size > 5 * 1024 * 1024) {
        showToast('Ukuran foto maksimal 5MB', 'error');
        photoInput.value = '';
        return;
      }
      selectedPhotoFile = file;
      const reader = new FileReader();
      reader.onload = (re) => {
        if (photoPreview) photoPreview.src = re.target.result;
        if (photoPlaceholder) photoPlaceholder.style.display = 'none';
        if (photoPreviewWrap) photoPreviewWrap.style.display = 'block';
      };
      reader.readAsDataURL(file);
    });
  }

  if (btnRemovePhoto) {
    btnRemovePhoto.addEventListener('click', (e) => {
      e.stopPropagation();
      selectedPhotoFile = null;
      if (photoInput) photoInput.value = '';
      if (photoPreview) photoPreview.src = '';
      if (photoPlaceholder) photoPlaceholder.style.display = 'flex';
      if (photoPreviewWrap) photoPreviewWrap.style.display = 'none';
    });
  }

  // Video upload handling
  const videoInput = document.getElementById('ulasanVideo');
  const videoPlaceholder = document.getElementById('uploadVideoPlaceholder');
  const videoPreviewWrap = document.getElementById('videoPreviewContainer');
  const videoPreview = document.getElementById('videoPreview');
  const btnRemoveVideo = document.getElementById('btnRemoveVideo');

  if (videoInput) {
    videoInput.addEventListener('change', (e) => {
      const file = e.target.files[0];
      if (!file) return;
      if (file.size > 30 * 1024 * 1024) {
        showToast('Ukuran video maksimal 30MB', 'error');
        videoInput.value = '';
        return;
      }
      selectedVideoFile = file;
      const url = URL.createObjectURL(file);
      if (videoPreview) {
        videoPreview.src = url;
      }
      if (videoPlaceholder) videoPlaceholder.style.display = 'none';
      if (videoPreviewWrap) videoPreviewWrap.style.display = 'block';
    });
  }

  if (btnRemoveVideo) {
    btnRemoveVideo.addEventListener('click', (e) => {
      e.stopPropagation();
      selectedVideoFile = null;
      if (videoInput) videoInput.value = '';
      if (videoPreview) {
        videoPreview.pause();
        videoPreview.removeAttribute('src');
      }
      if (videoPlaceholder) videoPlaceholder.style.display = 'flex';
      if (videoPreviewWrap) videoPreviewWrap.style.display = 'none';
    });
  }

  // Close modal ulasan listeners
  document.querySelectorAll('[data-close-ulasan]').forEach(btn => {
    btn.addEventListener('click', closeModalUlasan);
  });
  if (modalUlasan) {
    modalUlasan.addEventListener('click', (e) => {
      if (e.target === modalUlasan) closeModalUlasan();
    });
  }

  // Submit Ulasan
  const btnSubmitUlasan = document.getElementById('btnSubmitUlasan');
  if (btnSubmitUlasan) {
    btnSubmitUlasan.addEventListener('click', async () => {
      if (!currentReviewOrderId) {
        showToast('Pesanan tidak ditemukan', 'error');
        return;
      }

      const commentVal = ulasanTextarea ? ulasanTextarea.value.trim() : '';
      if (!commentVal || commentVal.length < 5) {
        showToast('Tuliskan ulasan Anda minimal 5 karakter', 'error');
        if (ulasanTextarea) ulasanTextarea.focus();
        return;
      }

      const origText = btnSubmitUlasan.innerHTML;
      btnSubmitUlasan.disabled = true;
      btnSubmitUlasan.innerHTML = 'Mengirim Ulasan...';

      try {
        const formData = new FormData();
        formData.append('order_id', currentReviewOrderId);
        formData.append('rating', selectedRating);
        formData.append('comment', commentVal);

        if (selectedTags.length > 0) {
          formData.append('tags', JSON.stringify(selectedTags));
        }
        if (selectedPhotoFile) {
          formData.append('photo', selectedPhotoFile);
        }
        if (selectedVideoFile) {
          formData.append('video', selectedVideoFile);
        }

        const res = await window.apiFetch('/reviews', {
          method: 'POST',
          body: formData
        });

        if (res.status === 'success') {
          showToast('Ulasan berhasil dikirim! Terima kasih atas feedback Anda.', 'success');
          closeModalUlasan();

          // Update local state and re-render
          const target = ordersList.find(o => o.id == currentReviewOrderId);
          if (target) {
            target.has_review = true;
            target.review = res.data;
          }
          renderOrders(ordersList);
        } else {
          throw new Error(res.message || 'Gagal mengirim ulasan');
        }
      } catch (err) {
        showToast(err.message || 'Gagal mengirim ulasan', 'error');
      } finally {
        btnSubmitUlasan.disabled = false;
        btnSubmitUlasan.innerHTML = origText;
      }
    });
  }
});
