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
        <input type="text" placeholder="Cari produk...">
      </div>
      <button class="btn btn--primary" data-open-modal="modalTambahProduk">+ Tambah Produk</button>
    </div>

    <div class="data-table-wrap">
      <table class="data-table">
        <thead><tr><th>Gambar</th><th>Nama Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody id="adminProductTable">
            <tr><td colspan="7" style="text-align:center;">Memuat data...</td></tr>
        </tbody>
      </table>
    </div>

    <div class="pagination">
      <button aria-label="Sebelumnya">‹</button>
      <button class="active">1</button>
      <button>2</button>
      <button>3</button>
      <button aria-label="Selanjutnya">›</button>
    </div>
  </main>
</div>

<!-- MODAL TAMBAH / EDIT PRODUK -->
<div class="modal-overlay" id="modalTambahProduk">
  <div class="modal-box">
    <h3 id="modalProdukTitle">Tambah Produk Baru</h3>
    <form id="formProduk">
      <input type="hidden" id="prodId" name="id">
      <div class="form-group"><label>Nama Produk</label><input type="text" id="prodName" name="name" placeholder="Contoh: Beras Premium 5 Kg" required></div>
      <div class="form-group">
        <label>Kategori</label>
        <select id="prodCategory" name="category_id" required>
          <option value="">Memuat kategori...</option>
        </select>
      </div>
      <div class="form-grid">
        <div class="form-group"><label>Harga (Rp)</label><input type="number" id="prodPrice" name="price" placeholder="0" required></div>
        <div class="form-group"><label>Stok Awal</label><input type="number" id="prodStock" name="stock" placeholder="0" required></div>
      </div>
      <div class="form-group"><label>Deskripsi</label><textarea id="prodDesc" name="description" rows="3" placeholder="Deskripsi singkat produk"></textarea></div>
      <div class="form-group"><label>Gambar Produk</label><input type="file" id="prodImage" name="image" accept="image/*"></div>
      <div class="modal-close-row">
        <button type="button" class="btn btn--ghost btn--sm" data-close-modal>Batal</button>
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
    let products = [];
    let categories = [];
    
    function formatRupiah(num) { return 'Rp' + Number(num).toLocaleString('id-ID'); }

    async function loadCategories() {
        try {
            const res = await window.apiFetch('/categories');
            categories = res.data || [];
            const select = document.getElementById('prodCategory');
            select.innerHTML = '<option value="">Pilih Kategori</option>' + categories.map(c => `<option value="${c.id}">${c.name}</option>`).join('');
        } catch(e) {
            console.error('Gagal memuat kategori', e);
        }
    }

    async function loadProducts() {
        try {
            const res = await window.apiFetch('/products?limit=100');
            products = res.data.data || res.data || [];
            
            table.innerHTML = products.map(p => {
                const sClass = p.stock > 10 ? 'stock-aman' : (p.stock > 0 ? 'stock-menipis' : 'stock-habis');
                const sText = p.stock > 10 ? 'Aktif' : (p.stock > 0 ? 'Menipis' : 'Habis');
                const cat = p.category ? p.category.name : '-';
                const img = p.image_url ? `<img src="${p.image_url}" style="width:100%;height:100%;object-fit:cover;">` : '<span style="font-size:1.3rem;"></span>';
                
                return `
                    <tr>
                        <td><div class="table-thumb">${img}</div></td>
                        <td>${p.name}</td>
                        <td>${cat}</td>
                        <td>${formatRupiah(p.price)}</td>
                        <td>${p.stock}</td>
                        <td><span class="stock-badge ${sClass}">${sText}</span></td>
                        <td>
                            <div class="table-actions">
                                <button class="btn-edit" data-product='${JSON.stringify(p).replace(/'/g, "&apos;")}' style="color:var(--primary-green); border:1px solid var(--primary-green); padding:4px 8px; border-radius:4px; margin-right:4px;">
                                   <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                </button>
                                <button class="btn-delete" data-id="${p.id}" style="color:var(--danger); border:1px solid var(--danger); padding:4px 8px; border-radius:4px;">
                                   <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
            
            // Delete listener
            document.querySelectorAll('.btn-delete').forEach(btn => {
                btn.addEventListener('click', async (e) => {
                    if(confirm('Hapus produk ini?')) {
                        const id = btn.getAttribute('data-id');
                        try {
                            const submitBtn = btn;
                            const origHtml = submitBtn.innerHTML;
                            submitBtn.innerHTML = '...';
                            submitBtn.disabled = true;
                            await window.apiFetch(`/admin/products/${id}`, { method: 'DELETE' });
                            showToast('Produk dihapus');
                            loadProducts();
                        } catch(err) {
                            showToast(err.message || 'Gagal menghapus produk', 'error');
                            btn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>';
                            btn.disabled = false;
                        }
                    }
                });
            });

            // Edit listener
            document.querySelectorAll('.btn-edit').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const p = JSON.parse(btn.getAttribute('data-product'));
                    document.getElementById('modalProdukTitle').textContent = 'Edit Produk';
                    document.getElementById('prodId').value = p.id;
                    document.getElementById('prodName').value = p.name;
                    document.getElementById('prodCategory').value = p.category_id || '';
                    document.getElementById('prodPrice').value = p.price;
                    document.getElementById('prodStock').value = p.stock;
                    document.getElementById('prodDesc').value = p.description || '';
                    document.getElementById('prodImage').value = ''; // Reset file input
                    document.getElementById('modalTambahProduk').classList.add('is-open');
                });
            });
            
        } catch(e) {
            table.innerHTML = '<tr><td colspan="7" style="color:red; text-align:center;">Gagal memuat produk</td></tr>';
        }
    }
    
    await loadCategories();
    loadProducts();
    
    // Add new product modal reset
    const btnAdd = document.querySelector('[data-open-modal="modalTambahProduk"]');
    if (btnAdd) {
        btnAdd.addEventListener('click', () => {
            document.getElementById('modalProdukTitle').textContent = 'Tambah Produk Baru';
            document.getElementById('formProduk').reset();
            document.getElementById('prodId').value = '';
        });
    }

    // Form Submit
    const form = document.getElementById('formProduk');
    if(form) {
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
                
                // Fetch with manual Authorization header since we use FormData which needs special handling in apiFetch?
                // Wait, apiFetch can handle FormData. Let's use it.
                // Wait! apiFetch defaults to JSON if we just pass body. We must NOT JSON.stringify it.
                // Our api.js probably looks at if body is FormData and doesn't stringify, but wait, let's verify.
                // If it's a PUT request with FormData, Laravel requires _method=PUT inside a POST request.
                if (id) {
                    url = `/admin/products/${id}`;
                    formData.append('_method', 'PUT');
                }

                const token = localStorage.getItem('sembakoku_token');
                const res = await fetch('/api' + url, {
                    method: 'POST', // always POST when sending FormData, override with _method if PUT
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': 'Bearer ' + token
                    },
                    body: formData
                });

                const data = await res.json();
                if (!res.ok) {
                    // Check for 422
                    if (res.status === 422 && data.errors) {
                        const firstError = Object.values(data.errors)[0][0];
                        throw new Error(firstError);
                    }
                    throw new Error(data.message || 'Gagal menyimpan produk');
                }

                showToast(id ? 'Produk berhasil diperbarui' : 'Produk berhasil ditambahkan');
                document.getElementById('modalTambahProduk').classList.remove('is-open');
                form.reset();
                loadProducts();

            } catch (err) {
                showToast(err.message || 'Terjadi kesalahan sistem', 'error');
            } finally {
                btnSubmit.textContent = origText;
                btnSubmit.disabled = false;
            }
        };
    }
});
</script>
<script src="{{ asset('js/admin.js') }}"></script>
@endsection
