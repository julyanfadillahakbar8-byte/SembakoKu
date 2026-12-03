document.addEventListener('DOMContentLoaded', () => {
  const productGrid = document.getElementById('productGrid');
  if (!productGrid) return;
  
  const resultCount = document.querySelector('.result-count');
  const btnApplyFilter = document.getElementById('btnApplyFilter');
  const sortSelect = document.getElementById('sortSelect');
  const pillTabs = document.querySelectorAll('.pill-tab');

  const catSemua = document.getElementById('cat-semua');
  const catCheckboxes = document.querySelectorAll('.cat-checkbox');
  const priceRadios = document.querySelectorAll('.price-radio');
  const stockTersedia = document.getElementById('stock-tersedia');
  const stockMenipis = document.getElementById('stock-menipis');

  const urlParams = new URLSearchParams(window.location.search);
  let searchQuery = urlParams.get('q') || '';
  let currentPage = 1;

  // Formatting currency
  const formatRp = (num) => 'Rp' + Number(num).toLocaleString('id-ID');

  // Fetch and Render Products
  async function fetchProducts() {
    productGrid.innerHTML = '<p style="grid-column: 1/-1; text-align:center;">Memuat produk...</p>';
    
    // Build query params
    const params = new URLSearchParams();
    params.append('per_page', '8');
    params.append('page', currentPage);
    if(searchQuery) params.append('search', searchQuery);
    
    // Categories
    if (!catSemua || !catSemua.checked) {
      let activeCats = [];
      catCheckboxes.forEach(cb => {
        if (cb.checked) activeCats.push(cb.value);
      });
      if(activeCats.length > 0) {
          params.append('category', activeCats.join(','));
      }
    }

    // Price
    const activePrice = Array.from(priceRadios).find(r => r.checked);
    if (activePrice) {
      const val = activePrice.value;
      if (val.includes('Di bawah')) { params.append('max_price', 15000); }
      else if (val.includes('15.000 – Rp40.000')) { params.append('min_price', 15000); params.append('max_price', 40000); }
      else if (val.includes('40.000 – Rp100.000')) { params.append('min_price', 40000); params.append('max_price', 100000); }
      else if (val.includes('Di atas')) { params.append('min_price', 100000); }
    }

    // Stock
    if (stockTersedia && stockTersedia.checked) params.append('in_stock', 1);
    if (stockMenipis && stockMenipis.checked) params.append('low_stock', 1);

    // Sorting
    if (sortSelect) {
      const s = sortSelect.value;
      if(s === 'Harga Terendah') {
          params.append('sort_by', 'price_asc');
      } else if (s === 'Harga Tertinggi') {
          params.append('sort_by', 'price_desc');
      } else if (s === 'Terlaris') {
          // Asumsi ada best_seller
      }
    }

    try {
      const response = await window.apiFetch('/products?' + params.toString());
      renderProducts(response.data.data || response.data);
      if(response.data && response.data.current_page) {
          renderPagination(response.data);
      }
    } catch(err) {
      productGrid.innerHTML = '<p style="grid-column: 1/-1; text-align:center; color:red;">Gagal memuat produk.</p>';
    }
  }

  function renderProducts(products) {
    if(products.length === 0) {
      productGrid.innerHTML = '<p style="grid-column: 1/-1; text-align:center;">Tidak ada produk yang sesuai dengan filter.</p>';
      if (resultCount) resultCount.textContent = `Menampilkan 0 produk`;
      return;
    }

    productGrid.innerHTML = '';
    products.forEach(p => {
      const isOut = p.stock <= 0;
      const isLow = p.stock > 0 && p.stock <= 10;
      const stockBadge = isOut 
        ? `<span class="product-stock low" style="color:var(--danger);">Stok Habis</span>` 
        : `<span class="product-stock ${isLow ? 'low' : ''}">Stok: ${p.stock}</span>`;

      // TODO: Handle original price if promo exists
      let priceHtml = `<span class="product-price">${formatRp(p.price)}</span>`;

      const promoBadge = p.discount ? `<span class="badge badge--promo">Promo</span>` : '';

      const card = document.createElement('a');
      card.href = `/produk/${p.slug}`;
      card.className = 'product-card js-product-item';
      
      let imageUrl = p.image_url || 'https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';

      card.innerHTML = `
        <div class="product-thumb">
          <img src="${imageUrl}" alt="${p.name}" style="width:100%;aspect-ratio:1/1;object-fit:contain;" loading="lazy">
          <button class="wish-btn" data-product-id="${p.id}" aria-label="Favorit" title="Tambah ke Favorit" type="button">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
          </button>
          ${promoBadge}
        </div>
        <div class="product-body">
          <span class="product-category">${p.category ? p.category.name : '-'}</span>
          <h3 class="product-name">${p.name}</h3>
          ${stockBadge}
          <div class="product-price-row">
            ${priceHtml}
            <button class="add-cart-btn" data-id="${p.id}" ${isOut ? 'disabled style="background:#ccc;cursor:not-allowed;"' : ''}>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            </button>
          </div>
        </div>
      `;
      productGrid.appendChild(card);
    });

    if (resultCount) resultCount.textContent = `Menampilkan ${products.length} produk`;

    if (window.initWishlistButtons) {
      window.initWishlistButtons();
    }

    // Attach Add to Cart event
    document.querySelectorAll('.add-cart-btn').forEach(btn => {
      btn.addEventListener('click', async (e) => {
        e.preventDefault();
        e.stopPropagation();
        const id = btn.getAttribute('data-id');
        // Call Add To Cart API
        try {
           const res = await window.apiFetch('/cart/add', {
               method: 'POST',
               body: JSON.stringify({ product_id: id, qty: 1 })
           });
           showToast(res.message || 'Berhasil ditambahkan ke keranjang!');
           // Refresh cart count global (akan diimplementasi di global.js)
           if(window.updateCartBadge) window.updateCartBadge();
        } catch(err) {
           showToast(err.message || 'Gagal menambahkan ke keranjang', 'error');
           if(err.status === 401) {
              window.location.href = '/login';
           }
        }
      });
    });
  }

  function renderPagination(meta) {
    const container = document.getElementById('paginationContainer');
    if(!container) return;
    
    if(meta.last_page <= 1) {
       container.innerHTML = '';
       return;
    }
    
    let html = '';
    
    // Prev button
    const prevDisabled = meta.current_page === 1 ? 'disabled' : '';
    html += `<button aria-label="Sebelumnya" data-page="${meta.current_page - 1}" ${prevDisabled}>&lsaquo;</button>`;
    
    for(let i = 1; i <= meta.last_page; i++) {
       const activeClass = i === meta.current_page ? 'class="active"' : '';
       html += `<button ${activeClass} data-page="${i}">${i}</button>`;
    }
    
    // Next button
    const nextDisabled = meta.current_page === meta.last_page ? 'disabled' : '';
    html += `<button aria-label="Selanjutnya" data-page="${meta.current_page + 1}" ${nextDisabled}>&rsaquo;</button>`;
    
    container.innerHTML = html;
    
    // Attach click events
    container.querySelectorAll('button').forEach(btn => {
       btn.addEventListener('click', (e) => {
          if(btn.hasAttribute('disabled') || btn.classList.contains('active')) return;
          currentPage = parseInt(btn.getAttribute('data-page'));
          fetchProducts();
          window.scrollTo({ top: 0, behavior: 'smooth' });
       });
    });
  }

  // Event Listeners for Filters
  pillTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      pillTabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      const cat = tab.textContent.trim();
      if (cat === 'Semua') {
        if(catSemua) catSemua.checked = true;
        catCheckboxes.forEach(cb => cb.checked = false);
      } else {
        if(catSemua) catSemua.checked = false;
        catCheckboxes.forEach(cb => { cb.checked = (cb.value === cat); });
      }
      currentPage = 1;
      fetchProducts();
    });
  });

  if(catSemua) {
    catSemua.addEventListener('change', (e) => {
      if (e.target.checked) catCheckboxes.forEach(cb => cb.checked = false);
    });
  }
  catCheckboxes.forEach(cb => {
    cb.addEventListener('change', () => {
      const anyChecked = Array.from(catCheckboxes).some(c => c.checked);
      if (anyChecked && catSemua) catSemua.checked = false;
      if (!anyChecked && catSemua) catSemua.checked = true;
    });
  });
  
  if(btnApplyFilter) btnApplyFilter.addEventListener('click', () => { currentPage = 1; fetchProducts(); });
  if(sortSelect) sortSelect.addEventListener('change', () => { currentPage = 1; fetchProducts(); });

  // Load initial categories
  async function fetchCategories() {
    try {
      const res = await window.apiFetch('/categories');
      // Sidebar categories are currently hardcoded, but we can dynamically update or let it be for now since UI is fixed.
      // For perfection, we should render them dynamically, but instruction says "Jangan mengubah desain".
      // Let's just fetchProducts
    } catch (e) {}
  }

  // Initial Load
  fetchProducts();
});