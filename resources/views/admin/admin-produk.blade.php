@extends('layouts.app')

@section('title', 'Kelola Produk — Admin SembakoKu')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
  <link rel="stylesheet" href="{{ asset('css/produk.css') }}">
@endsection

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Produk — Admin SembakoKu</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/global.css">
<link rel="stylesheet" href="css/admin.css">
<link rel="stylesheet" href="css/produk.css">
</head>
<body class="admin-body">

<div class="admin-shell">
  <aside class="admin-sidebar">
    <a href="{{ url('/admin-dashboard') }}" class="logo"><img src="{{ asset('images/logo-white.png') }}" alt="SembakoKu" class="logo-img" style="height:36px;"></a>
    <nav class="admin-nav">
      <a href="{{ url('/admin-dashboard') }}"> Dashboard</a>
      <a href="{{ url('/admin-produk') }}" class="active"> Produk</a>
      <a href="{{ url('/admin-ulasan') }}"> Kelola Ulasan</a>
      <a href="{{ url('/admin-stok') }}"> Stok</a>
      <a href="{{ url('/admin-pesanan') }}"> Pesanan</a>
      <a href="{{ url('/admin-pelanggan') }}"> Pelanggan</a>
      <a href="{{ url('/admin-laporan') }}"> Laporan Penjualan</a>
      <a href="{{ url('/login') }}" class="logout"> Logout</a>
    </nav>
  </aside>

  <main class="admin-main">
    <div class="admin-topbar">
      <div><h1>Kelola Produk</h1><p>Kelola seluruh data produk sembako di toko Anda.</p></div>
      <div class="admin-profile-chip"><div class="avatar">AD</div><div><div class="name">Admin Toko</div><div class="role">Administrator</div></div></div>
    </div>

    <div class="form-toolbar">
      <div class="search-box">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" id="adminSearchProduct" placeholder="Cari produk...">
      </div>
      <button class="btn btn--primary" id="btnTambahProduk" data-open-modal="modalTambahProduk">+ Tambah Produk</button>
    </div>

    <div class="data-table-wrap">
      <table class="data-table" data-custom-engine="true">
        <thead><tr><th>Gambar</th><th>Nama Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody id="adminProductTable">
            <tr><td colspan="7" style="text-align:center;">Memuat data...</td></tr>
        </tbody>
      </table>
    </div>

    <div class="pagination" id="adminProductPagination"></div>
  </main>
</div>

<!-- MODAL TAMBAH / EDIT PRODUK -->
<div class="modal-overlay" id="modalTambahProduk">
  <div class="modal-box">
    <h3 id="modalProdukTitle">Tambah Produk Baru</h3>
    <form id="formProduk" enctype="multipart/form-data">
      <input type="hidden" id="prodId" name="id">
      <div class="form-group">
        <label for="prodName">Nama Produk <span style="color:var(--danger,#ef4444)">*</span></label>
        <input type="text" id="prodName" name="name" placeholder="Contoh: Beras Premium 5 Kg" required>
      </div>
      <div class="form-group">
        <label for="prodCategory">Kategori <span style="color:var(--danger,#ef4444)">*</span></label>
        <select id="prodCategory" name="category_id" required>
          <option value="">Memuat kategori...</option>
        </select>
      </div>
      <div class="form-grid">
        <div class="form-group">
          <label for="prodPrice">Harga (Rp) <span style="color:var(--danger,#ef4444)">*</span></label>
          <input type="number" id="prodPrice" name="price" placeholder="0" min="0" required>
        </div>
        <div class="form-group">
          <label for="prodStock">Stok Awal <span style="color:var(--danger,#ef4444)">*</span></label>
          <input type="number" id="prodStock" name="stock" placeholder="0" min="0" required>
        </div>
      </div>
      <div class="form-group">
        <label for="prodDesc">Deskripsi</label>
        <textarea id="prodDesc" name="description" rows="3" placeholder="Deskripsi singkat produk"></textarea>
      </div>
      <div class="form-group">
        <label for="prodImage">Gambar Produk</label>
        <input type="file" id="prodImage" name="image" accept="image/*">
        <div id="imagePreviewContainer" style="display:none;margin-top:10px;align-items:center;gap:12px;">
          <img id="imagePreview" src="" alt="Preview" style="width:48px;height:48px;object-fit:cover;border-radius:6px;border:1px solid #e2e8f0;">
          <span style="font-size:0.8rem;color:#64748b;" id="imagePreviewName"></span>
        </div>
      </div>
      <div class="modal-close-row">
        <button type="button" class="btn btn--ghost btn--sm" id="btnBatalProduk" data-close-modal>Batal</button>
        <button type="submit" id="btnSubmitProduk" class="btn btn--primary btn--sm">Simpan Produk</button>
      </div>
    </form>
  </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {
    const table = document.getElementById('adminProductTable');
    const searchInput = document.getElementById('adminSearchProduct');
    const paginationContainer = document.getElementById('adminProductPagination');
    const modal = document.getElementById('modalTambahProduk');
    const form = document.getElementById('formProduk');
    const btnAdd = document.getElementById('btnTambahProduk');
    const btnCancel = document.getElementById('btnBatalProduk');
    const prodImageInput = document.getElementById('prodImage');
    const previewContainer = document.getElementById('imagePreviewContainer');
    const previewImg = document.getElementById('imagePreview');
    const previewName = document.getElementById('imagePreviewName');

    let allProducts = [];
    let filteredProducts = [];
    let categories = [];
    let currentPage = 1;
    const itemsPerPage = 8;

    function formatRupiah(num) {
        return 'Rp' + Number(num || 0).toLocaleString('id-ID');
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function notify(message, type = 'success') {
        if (typeof window.showToast === 'function') {
            window.showToast(message, type);
        } else {
            alert(message);
        }
    }

    // Modal Controls
    function openAddModal() {
        document.getElementById('modalProdukTitle').textContent = 'Tambah Produk Baru';
        document.getElementById('btnSubmitProduk').textContent = 'Simpan Produk';
        form.reset();
        document.getElementById('prodId').value = '';
        previewContainer.style.display = 'none';
        previewImg.src = '';
        previewName.textContent = '';
        modal.classList.add('is-open');
    }

    function openEditModal(p) {
        document.getElementById('modalProdukTitle').textContent = 'Edit Produk';
        document.getElementById('btnSubmitProduk').textContent = 'Simpan Perubahan';
        document.getElementById('prodId').value = p.id;
        document.getElementById('prodName').value = p.name || '';
        document.getElementById('prodCategory').value = p.category_id || '';
        document.getElementById('prodPrice').value = p.price || 0;
        document.getElementById('prodStock').value = p.stock || 0;
        document.getElementById('prodDesc').value = p.description || '';
        prodImageInput.value = '';

        if (p.image_url) {
            previewImg.src = p.image_url;
            previewName.textContent = 'Gambar saat ini';
            previewContainer.style.display = 'flex';
        } else {
            previewContainer.style.display = 'none';
            previewImg.src = '';
            previewName.textContent = '';
        }
        modal.classList.add('is-open');
    }

    function closeModal() {
        modal.classList.remove('is-open');
    }

    if (btnAdd) {
        btnAdd.addEventListener('click', openAddModal);
    }
    if (btnCancel) {
        btnCancel.addEventListener('click', closeModal);
    }
    modal.querySelectorAll('[data-close-modal]').forEach(btn => {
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

    // Image preview on file selection
    if (prodImageInput) {
        prodImageInput.addEventListener('change', () => {
            const file = prodImageInput.files && prodImageInput.files[0];
            if (file) {
                previewImg.src = URL.createObjectURL(file);
                previewName.textContent = file.name;
                previewContainer.style.display = 'flex';
            } else {
                const prodId = document.getElementById('prodId').value;
                const p = prodId ? allProducts.find(item => item.id == prodId) : null;
                if (p && p.image_url) {
                    previewImg.src = p.image_url;
                    previewName.textContent = 'Gambar saat ini';
                    previewContainer.style.display = 'flex';
                } else {
                    previewContainer.style.display = 'none';
                    previewImg.src = '';
                }
            }
        });
    }

    async function loadCategories() {
        try {
            const res = await window.apiFetch('/categories');
            categories = res.data || [];
            const select = document.getElementById('prodCategory');
            select.innerHTML = '<option value="">Pilih Kategori</option>' + 
                categories.map(c => `<option value="${c.id}">${escapeHtml(c.name)}</option>`).join('');
        } catch(e) {
            console.error('Gagal memuat kategori', e);
        }
    }

    async function loadProducts() {
        try {
            table.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:24px;">Memuat data produk...</td></tr>';
            const res = await window.apiFetch('/products?all=1');
            allProducts = res.data || [];
            if (!Array.isArray(allProducts) && res.data && Array.isArray(res.data.data)) {
                allProducts = res.data.data;
            }
            filterProducts();
        } catch(e) {
            table.innerHTML = '<tr><td colspan="7" style="color:red; text-align:center;padding:24px;">Gagal memuat produk</td></tr>';
        }
    }

    function filterProducts() {
        const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
        if (!query) {
            filteredProducts = [...allProducts];
        } else {
            filteredProducts = allProducts.filter(p => {
                const name = (p.name || '').toLowerCase();
                const cat = (p.category?.name || '').toLowerCase();
                const price = String(p.price || '');
                const stock = String(p.stock || '');
                return name.includes(query) || cat.includes(query) || price.includes(query) || stock.includes(query);
            });
        }
        currentPage = 1;
        renderTable();
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterProducts);
    }

    function renderTable() {
        const query = searchInput ? searchInput.value.trim() : '';

        if (filteredProducts.length === 0) {
            table.innerHTML = `
                <tr>
                    <td colspan="7" style="text-align:center; padding:36px; color:#64748b;">
                        ${query 
                            ? `Tidak ada produk yang cocok dengan pencarian "<strong>${escapeHtml(query)}</strong>"` 
                            : 'Belum ada data produk sembako. Klik tombol <strong>+ Tambah Produk</strong> di atas.'}
                    </td>
                </tr>
            `;
            renderPagination(0);
            return;
        }

        const totalPages = Math.ceil(filteredProducts.length / itemsPerPage);
        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        const startIdx = (currentPage - 1) * itemsPerPage;
        const pageItems = filteredProducts.slice(startIdx, startIdx + itemsPerPage);

        table.innerHTML = pageItems.map(p => {
            const sClass = p.stock > 10 ? 'stock-aman' : (p.stock > 0 ? 'stock-menipis' : 'stock-habis');
            const sText = p.stock > 10 ? 'Aktif' : (p.stock > 0 ? 'Menipis' : 'Habis');
            const cat = p.category ? p.category.name : '-';
            const img = p.image_url 
                ? `<img src="${p.image_url}" alt="${escapeHtml(p.name)}" style="width:100%;height:100%;object-fit:cover;border-radius:4px;" onerror="this.onerror=null;this.parentElement.innerHTML='<span style=\\'font-size:1.3rem;\\'>📦</span>';">` 
                : '<span style="font-size:1.3rem;">📦</span>';

            return `
                <tr>
                    <td><div class="table-thumb">${img}</div></td>
                    <td><strong>${escapeHtml(p.name)}</strong></td>
                    <td>${escapeHtml(cat)}</td>
                    <td>${formatRupiah(p.price)}</td>
                    <td>${p.stock}</td>
                    <td><span class="stock-badge ${sClass}">${sText}</span></td>
                    <td>
                        <div class="table-actions">
                            <button type="button" class="btn-edit" data-id="${p.id}" title="Edit Produk" style="color:var(--primary-green,#15803d); border:1px solid var(--primary-green,#15803d); padding:4px 8px; border-radius:4px; margin-right:4px; background:transparent; cursor:pointer;">
                               <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                            </button>
                            <button type="button" class="btn-delete" data-id="${p.id}" title="Hapus Produk" style="color:var(--danger,#ef4444); border:1px solid var(--danger,#ef4444); padding:4px 8px; border-radius:4px; background:transparent; cursor:pointer;">
                               <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');

        renderPagination(totalPages);

        // Edit handlers
        table.querySelectorAll('.btn-edit').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = parseInt(btn.getAttribute('data-id'), 10);
                const p = allProducts.find(item => item.id === id);
                if (p) openEditModal(p);
            });
        });

        // Delete handlers
        table.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', async () => {
                const id = btn.getAttribute('data-id');
                const p = allProducts.find(item => item.id == id);
                const prodName = p ? p.name : 'produk ini';

                if (confirm(`Apakah Anda yakin ingin menghapus "${prodName}"?`)) {
                    btn.disabled = true;
                    btn.style.opacity = '0.5';

                    try {
                        await window.apiFetch(`/admin/products/${id}`, { method: 'DELETE' });
                        notify('Produk berhasil dihapus');
                        await loadProducts();
                    } catch(err) {
                        notify(err.message || 'Gagal menghapus produk', 'error');
                        btn.disabled = false;
                        btn.style.opacity = '1';
                    }
                }
            });
        });
    }

    function renderPagination(totalPages) {
        if (!paginationContainer) return;

        if (totalPages <= 1) {
            paginationContainer.innerHTML = '';
            paginationContainer.style.display = 'none';
            return;
        }

        paginationContainer.style.display = 'flex';
        let html = '';
        html += `<button type="button" id="btnPrevProduct" aria-label="Sebelumnya" ${currentPage === 1 ? 'disabled style="opacity:0.4;cursor:default;"' : ''}>‹</button>`;
        
        for (let i = 1; i <= totalPages; i++) {
            html += `<button type="button" class="${i === currentPage ? 'active' : ''}" data-page="${i}">${i}</button>`;
        }

        html += `<button type="button" id="btnNextProduct" aria-label="Selanjutnya" ${currentPage === totalPages ? 'disabled style="opacity:0.4;cursor:default;"' : ''}>›</button>`;
        paginationContainer.innerHTML = html;

        const prevBtn = document.getElementById('btnPrevProduct');
        if (prevBtn && currentPage > 1) {
            prevBtn.onclick = () => { currentPage--; renderTable(); };
        }

        const nextBtn = document.getElementById('btnNextProduct');
        if (nextBtn && currentPage < totalPages) {
            nextBtn.onclick = () => { currentPage++; renderTable(); };
        }

        paginationContainer.querySelectorAll('button[data-page]').forEach(b => {
            b.onclick = () => {
                currentPage = parseInt(b.getAttribute('data-page'), 10);
                renderTable();
            };
        });
    }

    // Form Submit
    if (form) {
        form.onsubmit = async (e) => {
            e.preventDefault();
            const btnSubmit = document.getElementById('btnSubmitProduk');
            const origText = btnSubmit.textContent;
            btnSubmit.textContent = 'Menyimpan...';
            btnSubmit.disabled = true;

            try {
                const formData = new FormData(form);
                const id = document.getElementById('prodId').value;
                let url = '/admin/products';

                if (!id) {
                    formData.delete('id');
                }

                // If no file chosen, delete image field to prevent Laravel 422 on empty file input
                if (!prodImageInput.files || prodImageInput.files.length === 0) {
                    formData.delete('image');
                }

                if (id) {
                    url = `/admin/products/${id}`;
                    formData.append('_method', 'PUT');
                }

                await window.apiFetch(url, {
                    method: 'POST',
                    body: formData
                });

                notify(id ? 'Produk berhasil diperbarui!' : 'Produk berhasil ditambahkan!');
                closeModal();
                form.reset();
                await loadProducts();

            } catch (err) {
                let msg = 'Terjadi kesalahan sistem';
                if (err.errors) {
                    msg = Object.values(err.errors)[0][0];
                } else if (err.message) {
                    msg = err.message;
                }
                notify(msg, 'error');
            } finally {
                btnSubmit.textContent = origText;
                btnSubmit.disabled = false;
            }
        };
    }

    await loadCategories();
    await loadProducts();
});
</script>
<script src="{{ asset('js/admin.js') }}"></script>
@endsection
