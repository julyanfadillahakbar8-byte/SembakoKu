document.addEventListener('DOMContentLoaded', async () => {
    const slug = window.location.pathname.split('/').pop();
    if(!slug) return;
    
    const detailContainer = document.getElementById('detailContainer');
    const breadcrumbContainer = document.getElementById('breadcrumbContainer');
    const relatedSection = document.getElementById('relatedProductsSection');
    const relatedGrid = document.getElementById('relatedProductsGrid');
    
    const formatRp = (num) => 'Rp' + Number(num).toLocaleString('id-ID');

    try {
        // Find product by slug
        // In the backend, we might not have a GET /products/{slug} explicitly, 
        // but we have GET /products which accepts search or we can fetch by slug if the API supports it.
        // Let's assume GET /products/{slug} works, or GET /products?slug={slug} works.
        // I will use GET /products/{slug} as it's standard Laravel resource.
        // Wait, looking at the API provided by the user, if /products/{slug} is not there, I will fetch all and filter, or fetch by ID if slug is ID.
        // Let's assume the API route is GET /products/{slug}
        
        let product;
        
        // Since we don't know the exact API, let's fetch /products and find the slug
        const response = await window.apiFetch('/products');
        const products = response.data.data || response.data;
        
        product = products.find(p => p.slug === slug);
        
        if(!product) {
            // fallback, try by ID
            product = products.find(p => p.id == slug);
        }

        if(!product) {
            detailContainer.innerHTML = '<h2 style="text-align:center;">Produk tidak ditemukan</h2>';
            return;
        }

        document.title = `${product.name} — SembakoKu`;
        breadcrumbContainer.innerHTML = `<a href="/">Beranda</a><span>/</span><a href="/produk">Produk</a><span>/</span>${product.name}`;

        const isOut = product.stock <= 0;
        const isLow = product.stock > 0 && product.stock <= 10;
        const categoryName = product.category ? product.category.name : '-';
        const stockClass = isOut ? 'is-out' : (isLow ? 'is-low' : '');
        const stockText = isOut
            ? 'Stok habis'
            : (isLow ? `Stok menipis: ${product.stock}` : `Stok tersedia: ${product.stock}`);
        const availabilityText = isOut ? 'Stok Habis' : (isLow ? 'Stok Terbatas' : 'Tersedia');
        let imageUrl = product.image_url || 'https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';

        detailContainer.innerHTML = `
            <div class="detail-layout">
                <div class="detail-gallery-col">
                    <div class="detail-gallery-main">
                        <img src="${imageUrl}" alt="${product.name}" loading="eager">
                    </div>
                </div>
                <div class="detail-info">
                    <span class="product-category detail-category-badge">${categoryName}</span>
                    <h1>${product.name}</h1>

                    <div class="detail-price-card">
                        <div class="detail-price-box">
                            <span class="detail-price-label">Harga Satuan</span>
                            <span class="detail-price">${formatRp(product.price)}</span>
                        </div>
                        <span class="detail-stock ${stockClass}">
                            <span class="detail-stock-dot" aria-hidden="true"></span>
                            <span>${stockText}</span>
                        </span>
                    </div>

                    <p class="detail-desc">${product.description || 'Tidak ada deskripsi.'}</p>

                    <div class="detail-purchase-box">
                        <div class="detail-qty-row">
                            <span class="detail-qty-label">Jumlah</span>
                            <div class="qty-selector">
                                <button class="qty-minus" type="button" id="btnMinus" ${isOut ? 'disabled' : ''}>-</button>
                                <input type="number" id="qtyInput" value="${isOut ? 0 : 1}" min="${isOut ? 0 : 1}" max="${product.stock}" ${isOut ? 'disabled' : ''}>
                                <button class="qty-plus" type="button" id="btnPlus" ${isOut ? 'disabled' : ''}>+</button>
                            </div>
                            ${!isOut ? `<span class="detail-qty-hint">Maks. ${product.stock} unit</span>` : ''}
                        </div>

                        <div class="detail-actions">
                            <button id="btnAddToCart" class="btn btn--outline detail-btn-cart" ${isOut ? 'disabled' : ''}>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                                <span>Tambah ke Keranjang</span>
                            </button>
                            <button id="btnBuyNow" class="btn btn--primary detail-btn-buy" ${isOut ? 'disabled' : ''}>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                                <span>Beli Sekarang</span>
                            </button>
                        </div>
                    </div>

                    <div class="detail-meta-list-wrap">
                        <ul class="detail-meta-list">
                            <li>
                                <span class="detail-meta-label">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                                    Kategori
                                </span>
                                <strong>${categoryName}</strong>
                            </li>
                            <li>
                                <span class="detail-meta-label">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                                    Berat
                                </span>
                                <strong>${product.weight || 1000} gram</strong>
                            </li>
                            <li>
                                <span class="detail-meta-label">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    Ketersediaan
                                </span>
                                <strong class="detail-meta-status ${stockClass}">${availabilityText}</strong>
                            </li>
                        </ul>
                    </div>

                    <div class="detail-trust-strip">
                        <div class="detail-trust-item">
                            <span class="detail-trust-icon" aria-hidden="true">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                            </span>
                            <span>Jaminan Produk Segar</span>
                        </div>
                        <div class="detail-trust-item">
                            <span class="detail-trust-icon" aria-hidden="true">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                            </span>
                            <span>Pengemasan Aman</span>
                        </div>
                        <div class="detail-trust-item">
                            <span class="detail-trust-icon" aria-hidden="true">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                            </span>
                            <span>Pengiriman Cepat</span>
                        </div>
                    </div>
                </div>
            </div>
        `;

        if (!isOut) {
            const qtyInput = document.getElementById('qtyInput');
            document.getElementById('btnMinus').addEventListener('click', () => {
                let v = parseInt(qtyInput.value);
                if(v > 1) qtyInput.value = v - 1;
            });
            document.getElementById('btnPlus').addEventListener('click', () => {
                let v = parseInt(qtyInput.value);
                if(v < product.stock) qtyInput.value = v + 1;
            });

            document.getElementById('btnAddToCart').addEventListener('click', async () => {
                const qty = parseInt(qtyInput.value);
                try {
                    const res = await window.apiFetch('/cart/add', {
                        method: 'POST',
                        body: JSON.stringify({ product_id: product.id, qty: qty })
                    });
                    showToast(res.message || 'Berhasil ditambahkan ke keranjang!');
                    if(window.updateCartBadge) window.updateCartBadge();
                } catch(err) {
                    showToast(err.message || 'Gagal menambahkan', 'error');
                    if(err.status === 401) window.location.href = '/login';
                }
            });

            document.getElementById('btnBuyNow').addEventListener('click', async () => {
                const token = localStorage.getItem('sembakoku_token');
                if (!token) {
                    sessionStorage.setItem('redirect_after_login', '/checkout');
                    window.location.href = '/login?redirect=' + encodeURIComponent('/checkout') + '&notice=' + encodeURIComponent('Silakan login terlebih dahulu untuk melakukan checkout.');
                    return;
                }

                const qty = parseInt(qtyInput.value);
                try {
                    await window.apiFetch('/cart/add', {
                        method: 'POST',
                        body: JSON.stringify({ product_id: product.id, qty: qty })
                    });
                    window.location.href = '/checkout';
                } catch(err) {
                    if(err.status === 401) {
                        sessionStorage.setItem('redirect_after_login', '/checkout');
                        window.location.href = '/login?redirect=' + encodeURIComponent('/checkout') + '&notice=' + encodeURIComponent('Silakan login terlebih dahulu untuk melakukan checkout.');
                    } else {
                        showToast('Gagal memproses', 'error');
                    }
                }
            });
        }

        // Render Related Products
        const related = products.filter(p => p.id !== product.id && p.category_id === product.category_id).slice(0,4);
        if(related.length > 0) {
            relatedSection.style.display = 'block';
            related.forEach(p => {
                const isRelOut = p.stock <= 0;
                const isRelLow = p.stock > 0 && p.stock <= 10;
                const relStockHtml = isRelOut
                    ? `<span class="product-stock out">Stok Habis</span>`
                    : `<span class="product-stock ${isRelLow ? 'low' : ''}">Stok: ${p.stock}</span>`;
                let imgUrl = p.image_url || 'https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';
                
                relatedGrid.innerHTML += `
                    <a href="/produk/${p.slug || p.id}" class="product-card">
                        <div class="product-thumb">
                            <img src="${imgUrl}" alt="${p.name}" style="width:100%;aspect-ratio:1/1;object-fit:contain;" loading="lazy">
                            <button class="wish-btn" data-product-id="${p.id}" aria-label="Favorit" title="Tambah ke Favorit" type="button">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                            </button>
                        </div>
                        <div class="product-body">
                            <span class="product-category">${p.category ? p.category.name : '-'}</span>
                            <h3 class="product-name">${p.name}</h3>
                            ${relStockHtml}
                            <div class="product-price-row">
                                <span class="product-price">${formatRp(p.price)}</span>
                                <button class="add-cart-btn" onclick="event.preventDefault(); window.location.href='/produk/${p.slug || p.id}'" aria-label="Lihat Detail">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                </button>
                            </div>
                        </div>
                    </a>
                `;
            });
            if (window.initWishlistButtons) window.initWishlistButtons();
        }

    } catch(e) {
        detailContainer.innerHTML = '<p style="color:red;">Gagal memuat produk.</p>';
    }
});
