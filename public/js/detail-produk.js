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
        let imageUrl = product.image_url || 'https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';

        detailContainer.innerHTML = `
            <div class="detail-layout">
                <div>
                    <div class="detail-gallery-main">
                        <img src="${imageUrl}" alt="${product.name}" style="width:100%;aspect-ratio:1/1;object-fit:contain;" loading="eager">
                    </div>
                </div>
                <div class="detail-info">
                    <span class="product-category">${product.category ? product.category.name : '-'}</span>
                    <h1>${product.name}</h1>
                    <div class="detail-price-box">
                        <span class="detail-price">${formatRp(product.price)}</span>
                    </div>
                    <span class="detail-stock"> Stok tersedia: ${product.stock}</span>
                    <p class="detail-desc">${product.description || 'Tidak ada deskripsi.'}</p>

                    <div class="qty-selector">
                        <button class="qty-minus" type="button" id="btnMinus" ${isOut ? 'disabled' : ''}>-</button>
                        <input type="number" id="qtyInput" value="${isOut ? 0 : 1}" min="${isOut ? 0 : 1}" max="${product.stock}" ${isOut ? 'disabled' : ''}>
                        <button class="qty-plus" type="button" id="btnPlus" ${isOut ? 'disabled' : ''}>+</button>
                    </div>

                    <div class="detail-actions">
                        <button id="btnAddToCart" class="btn btn--outline" ${isOut ? 'disabled' : ''}>Tambah ke Keranjang</button>
                        <button id="btnBuyNow" class="btn btn--primary" ${isOut ? 'disabled' : ''}>Beli Sekarang</button>
                    </div>

                    <ul class="detail-meta-list">
                        <li><span>Kategori</span><strong>${product.category ? product.category.name : '-'}</strong></li>
                        <li><span>Berat</span><strong>${product.weight || 1000} gram</strong></li>
                    </ul>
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
                const isOut = p.stock <= 0;
                let imgUrl = p.image_url || 'https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';
                
                relatedGrid.innerHTML += `
                    <a href="/produk/${p.slug || p.id}" class="product-card">
                        <div class="product-thumb">
                            <img src="${imgUrl}" style="width:100%;aspect-ratio:1/1;object-fit:contain;" loading="lazy">
                        </div>
                        <div class="product-body">
                            <span class="product-category">${p.category ? p.category.name : '-'}</span>
                            <h3 class="product-name">${p.name}</h3>
                            <span class="product-stock">Stok: ${p.stock}</span>
                            <div class="product-price-row">
                                <span class="product-price">${formatRp(p.price)}</span>
                                <button class="add-cart-btn" onclick="event.preventDefault(); window.location.href='/produk/${p.slug || p.id}'">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                </button>
                            </div>
                        </div>
                    </a>
                `;
            });
        }

    } catch(e) {
        detailContainer.innerHTML = '<p style="color:red;">Gagal memuat produk.</p>';
    }
});
