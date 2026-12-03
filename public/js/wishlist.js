document.addEventListener('DOMContentLoaded', async function () {
  function formatRp(num) {
    return 'Rp' + Number(num).toLocaleString('id-ID');
  }

  const wishlistGrid = document.getElementById('wishlistGrid');
  const wishlistLoading = document.getElementById('wishlistLoading');
  const wishlistEmpty = document.getElementById('wishlistEmpty');
  const wishlistCountTag = document.getElementById('wishlistCountTag');
  const wishlistPagination = document.getElementById('wishlistPagination');

  const token = localStorage.getItem('sembakoku_token');
  if (!token) {
    sessionStorage.setItem('redirect_after_login', '/wishlist');
    window.location.href = '/login?redirect=' + encodeURIComponent('/wishlist') + '&notice=' + encodeURIComponent('Silakan login terlebih dahulu untuk melihat produk favorit Anda.');
    return;
  }

  let currentPage = 1;

  async function loadWishlist(page = 1) {
    currentPage = page;
    if (wishlistLoading) wishlistLoading.style.display = 'block';
    if (wishlistGrid) wishlistGrid.style.display = 'none';
    if (wishlistEmpty) wishlistEmpty.style.display = 'none';
    if (wishlistPagination) wishlistPagination.style.display = 'none';

    try {
      const res = await window.apiFetch('/wishlist?page=' + page);
      const paginatedData = res.data || {};
      const items = paginatedData.data || [];
      const total = paginatedData.total !== undefined ? paginatedData.total : items.length;

      if (wishlistLoading) wishlistLoading.style.display = 'none';

      if (items.length === 0) {
        if (wishlistEmpty) wishlistEmpty.style.display = 'flex';
        if (wishlistCountTag) wishlistCountTag.textContent = '0 Produk';
        return;
      }

      if (wishlistCountTag) {
        wishlistCountTag.textContent = total + ' Produk';
      }

      renderWishlistItems(items);
      if (wishlistGrid) wishlistGrid.style.display = 'grid';

      if (paginatedData.last_page > 1) {
        renderPagination(paginatedData);
        if (wishlistPagination) wishlistPagination.style.display = 'flex';
      }
    } catch (err) {
      if (wishlistLoading) wishlistLoading.style.display = 'none';
      if (err.status === 401) {
        window.location.href = '/login';
        return;
      }
      if (wishlistEmpty) {
        wishlistEmpty.style.display = 'flex';
        wishlistEmpty.innerHTML = `
          <div style="color:var(--danger); margin-bottom:14px;">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
          </div>
          <h3 style="color:var(--danger) !important; font-size:1.25rem !important; display:block !important; text-align:center !important; width:100% !important; margin:0 0 10px;">Gagal Memuat Wishlist</h3>
          <p style="color:var(--text-gray) !important; font-size:0.95rem !important; margin:0 auto 20px !important; text-align:center !important; max-width:480px !important;">Terjadi kesalahan saat memuat daftar favorit Anda. Silakan coba beberapa saat lagi.</p>
          <button type="button" class="btn btn--primary" style="padding:10px 24px; margin:0 auto;" onclick="location.reload()">Muat Ulang</button>
        `;
      }
    }
  }

  function renderWishlistItems(items) {
    if (!wishlistGrid) return;
    wishlistGrid.innerHTML = '';

    items.forEach(function (wish) {
      const p = wish.product;
      if (!p) return;

      const isOut = p.stock <= 0;
      const imgUrl = p.image_url || 'https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';
      const promoBadge = p.discount ? '<span class="badge badge--promo" style="position:absolute; bottom:8px; left:8px;">Promo</span>' : '';
      const categoryName = p.category ? (p.category.name || p.category) : '-';

      const card = document.createElement('div');
      card.className = 'product-card js-wishlist-card';
      card.id = 'wishlist-card-' + p.id;
      if (isOut) card.style.opacity = '0.75';

      card.innerHTML = `
        <div class="product-thumb wishlist-card-thumb">
          <a href="/produk/${p.slug || p.id}" style="display:block; width:100%; height:100%;">
            <img src="${imgUrl}" alt="${p.name}" loading="lazy">
          </a>
          <button class="btn-remove-wishlist" data-product-id="${p.id}" aria-label="Hapus dari Favorit" title="Hapus dari Favorit" type="button">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <line x1="18" y1="6" x2="6" y2="18"></line>
              <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
          </button>
          ${promoBadge}
        </div>
        <div class="product-body">
          <span class="product-category">${categoryName}</span>
          <h3 class="product-name">
            <a href="/produk/${p.slug || p.id}" style="color:inherit; text-decoration:none;">${p.name}</a>
          </h3>
          <span class="product-stock ${isOut ? 'low' : ''}" style="${isOut ? 'color:var(--danger)' : ''}">
            ${isOut ? 'Stok Habis' : 'Stok: ' + p.stock}
          </span>
          <div class="product-price-row">
            <span class="product-price">${formatRp(p.price)}</span>
            <button class="add-cart-btn btn-add-cart" data-id="${p.id}" ${isOut ? 'disabled style="background:#ccc;cursor:not-allowed;"' : ''} aria-label="Tambah ke keranjang" title="Tambah ke Keranjang" type="button">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
              </svg>
            </button>
          </div>
        </div>
      `;

      // Event: Remove from Wishlist
      const removeBtn = card.querySelector('.btn-remove-wishlist');
      if (removeBtn) {
        removeBtn.addEventListener('click', async function (e) {
          e.preventDefault();
          e.stopPropagation();
          const pId = removeBtn.getAttribute('data-product-id');
          removeBtn.disabled = true;

          try {
            const res = await window.apiFetch('/wishlist/toggle', {
              method: 'POST',
              body: JSON.stringify({ product_id: pId })
            });

            if (window.showToast) window.showToast(res.message || 'Produk dihapus dari wishlist');

            card.classList.add('fade-out-item');
            setTimeout(function () {
              card.remove();
              // Update count display
              const remainingCards = wishlistGrid.querySelectorAll('.js-wishlist-card');
              if (wishlistCountTag) {
                wishlistCountTag.textContent = remainingCards.length + ' Produk';
              }
              if (remainingCards.length === 0) {
                loadWishlist(currentPage);
              }
            }, 300);

            if (window.updateWishlistBadge) window.updateWishlistBadge();
          } catch (err) {
            if (window.showToast) window.showToast(err.message || 'Gagal menghapus produk', 'error');
            removeBtn.disabled = false;
          }
        });
      }

      // Event: Add to Cart
      const cartBtn = card.querySelector('.btn-add-cart');
      if (cartBtn && !isOut) {
        cartBtn.addEventListener('click', async function (e) {
          e.preventDefault();
          e.stopPropagation();
          const pId = cartBtn.getAttribute('data-id');

          try {
            const res = await window.apiFetch('/cart/add', {
              method: 'POST',
              body: JSON.stringify({ product_id: pId, qty: 1 })
            });

            if (window.showToast) window.showToast(res.message || 'Berhasil ditambahkan ke keranjang!');
            if (window.updateCartBadge) window.updateCartBadge();
          } catch (err) {
            if (window.showToast) window.showToast(err.message || 'Gagal menambahkan ke keranjang', 'error');
            if (err.status === 401) window.location.href = '/login';
          }
        });
      }

      wishlistGrid.appendChild(card);
    });
  }

  function renderPagination(meta) {
    if (!wishlistPagination) return;
    wishlistPagination.innerHTML = '';

    for (let i = 1; i <= meta.last_page; i++) {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.textContent = i;
      btn.style.cssText = `
        padding: 6px 14px;
        border-radius: 8px;
        border: 1px solid ${i === meta.current_page ? 'var(--primary-green)' : 'var(--border-color, #e2e8f0)'};
        background: ${i === meta.current_page ? 'var(--primary-green)' : '#ffffff'};
        color: ${i === meta.current_page ? '#ffffff' : '#334155'};
        font-weight: 700;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.2s;
      `;
      btn.addEventListener('click', function () {
        loadWishlist(i);
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
      wishlistPagination.appendChild(btn);
    }
  }

  loadWishlist(1);
});
