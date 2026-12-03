@extends('layouts.app')

@section('title', 'Kelola Stok — Admin SembakoKu')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Stok — Admin SembakoKu</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/global.css">
<link rel="stylesheet" href="css/admin.css">
</head>
<body class="admin-body">

<div class="admin-shell">
  <aside class="admin-sidebar">
    <a href="{{ url('/admin-dashboard') }}" class="logo"><img src="{{ asset('images/logo-white.png') }}" alt="SembakoKu" class="logo-img" style="height:36px;"></a>
    <nav class="admin-nav">
      <a href="{{ url('/admin-dashboard') }}"> Dashboard</a>
      <a href="{{ url('/admin-produk') }}"> Produk</a>
      <a href="{{ url('/admin-ulasan') }}"> Kelola Ulasan</a>
      <a href="{{ url('/admin-stok') }}" class="active"> Stok</a>
      <a href="{{ url('/admin-pesanan') }}"> Pesanan</a>
      <a href="{{ url('/admin-pelanggan') }}"> Pelanggan</a>
      <a href="{{ url('/admin-laporan') }}"> Laporan Penjualan</a>
      <a href="{{ url('/login') }}" class="logout"> Logout</a>
    </nav>
  </aside>

  <main class="admin-main">
    <div class="admin-topbar">
      <div><h1>Kelola Stok</h1><p>Pantau dan perbarui ketersediaan stok produk.</p></div>
      <div class="admin-profile-chip"><div class="avatar">AD</div><div><div class="name">Admin Toko</div><div class="role">Administrator</div></div></div>
    </div>

    <div class="summary-grid" style="grid-template-columns:repeat(3,1fr);">
      <div class="summary-card" style="cursor:pointer;" id="cardStokAman" title="Klik untuk filter Stok Aman">
        <div class="summary-card-top"><div class="summary-card-icon green"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg></div></div>
        <div class="value" id="countStokAman">0</div>
        <div class="label">Stok Aman</div>
      </div>
      <div class="summary-card" style="cursor:pointer;" id="cardStokMenipis" title="Klik untuk filter Stok Menipis">
        <div class="summary-card-top"><div class="summary-card-icon amber"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path><line x1="12" x2="12" y1="9" y2="13"></line><line x1="12" x2="12.01" y1="17" y2="17"></line></svg></div></div>
        <div class="value" id="countStokMenipis">0</div>
        <div class="label">Stok Menipis</div>
      </div>
      <div class="summary-card" style="cursor:pointer;" id="cardStokHabis" title="Klik untuk filter Stok Habis">
        <div class="summary-card-top"><div class="summary-card-icon blue"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" x2="9" y1="9" y2="15"></line><line x1="9" x2="15" y1="9" y2="15"></line></svg></div></div>
        <div class="value" id="countStokHabis">0</div>
        <div class="label">Stok Habis</div>
      </div>
    </div>

    <div class="form-toolbar">
      <div class="search-box">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" id="adminStockSearch" placeholder="Cari produk...">
      </div>
      <select id="adminStockFilterStatus">
        <option value="">Semua Status</option>
        <option value="aman">Stok Aman</option>
        <option value="menipis">Stok Menipis</option>
        <option value="habis">Stok Habis</option>
      </select>
      <button type="button" class="btn btn--ghost btn--sm" id="btnResetStockFilters" style="display:none;padding:6px 14px;border:1px solid var(--border);" title="Hapus semua filter">Reset Filter</button>
    </div>

    <div class="data-table-wrap">
      <table class="data-table" data-custom-engine="true">
        <thead><tr><th>Produk</th><th>Stok Saat Ini</th><th>Status</th><th>Update Stok</th></tr></thead>
        <tbody id="adminStockTable">
          <tr><td colspan="4" style="text-align:center;padding:24px;">Memuat data stok...</td></tr>
        </tbody>
      </table>
    </div>

    <div class="pagination" id="adminStockPagination"></div>
  </main>
</div>
@endsection

@section('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', async () => {
        const table = document.getElementById('adminStockTable');
        const searchInput = document.getElementById('adminStockSearch');
        const statusSelect = document.getElementById('adminStockFilterStatus');
        const btnResetFilters = document.getElementById('btnResetStockFilters');
        const paginationContainer = document.getElementById('adminStockPagination');
        
        const countAmanEl = document.getElementById('countStokAman');
        const countMenipisEl = document.getElementById('countStokMenipis');
        const countHabisEl = document.getElementById('countStokHabis');

        const cardAman = document.getElementById('cardStokAman');
        const cardMenipis = document.getElementById('cardStokMenipis');
        const cardHabis = document.getElementById('cardStokHabis');

        let allProducts = [];
        let filteredProducts = [];
        let currentPage = 1;
        const itemsPerPage = 8;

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

        function updateSummaryCards() {
            const amanCount = allProducts.filter(p => Number(p.stock) > 5).length;
            const menipisCount = allProducts.filter(p => Number(p.stock) > 0 && Number(p.stock) <= 5).length;
            const habisCount = allProducts.filter(p => Number(p.stock) <= 0).length;

            if (countAmanEl) countAmanEl.textContent = amanCount;
            if (countMenipisEl) countMenipisEl.textContent = menipisCount;
            if (countHabisEl) countHabisEl.textContent = habisCount;
        }

        async function loadStock() {
            try {
                table.innerHTML = '<tr><td colspan="4" style="text-align:center;padding:24px;">Memuat data stok...</td></tr>';
                const res = await window.apiFetch('/products?all=1');
                allProducts = res.data || [];
                if (!Array.isArray(allProducts) && res.data && Array.isArray(res.data.data)) {
                    allProducts = res.data.data;
                }

                updateSummaryCards();
                filterProducts();
            } catch(e) {
                table.innerHTML = '<tr><td colspan="4" style="color:red;text-align:center;padding:24px;">Gagal memuat daftar stok</td></tr>';
            }
        }

        function filterProducts() {
            const searchVal = searchInput ? searchInput.value.trim().toLowerCase() : '';
            const statusVal = statusSelect ? statusSelect.value.trim().toLowerCase() : '';

            const hasActiveFilter = searchVal !== '' || statusVal !== '';
            if (btnResetFilters) {
                btnResetFilters.style.display = hasActiveFilter ? 'inline-block' : 'none';
            }

            filteredProducts = allProducts.filter(p => {
                const stockNum = Number(p.stock);

                // Filter by status
                if (statusVal === 'aman' && stockNum <= 5) return false;
                if (statusVal === 'menipis' && (stockNum <= 0 || stockNum > 5)) return false;
                if (statusVal === 'habis' && stockNum > 0) return false;

                // Filter by search
                if (searchVal) {
                    const name = (p.name || '').toLowerCase();
                    const cat = (p.category?.name || '').toLowerCase();
                    const unit = (p.unit || '').toLowerCase();
                    const stockStr = String(p.stock || '');

                    const matchSearch = name.includes(searchVal) || 
                                        cat.includes(searchVal) || 
                                        unit.includes(searchVal) || 
                                        stockStr.includes(searchVal);
                    if (!matchSearch) return false;
                }

                return true;
            });

            currentPage = 1;
            renderTable();
        }

        if (searchInput) {
            searchInput.addEventListener('input', filterProducts);
        }
        if (statusSelect) {
            statusSelect.addEventListener('change', filterProducts);
        }
        if (btnResetFilters) {
            btnResetFilters.addEventListener('click', () => {
                if (searchInput) searchInput.value = '';
                if (statusSelect) statusSelect.value = '';
                filterProducts();
            });
        }

        // Click on summary cards to quickly filter
        if (cardAman) {
            cardAman.addEventListener('click', () => {
                statusSelect.value = (statusSelect.value === 'aman') ? '' : 'aman';
                filterProducts();
            });
        }
        if (cardMenipis) {
            cardMenipis.addEventListener('click', () => {
                statusSelect.value = (statusSelect.value === 'menipis') ? '' : 'menipis';
                filterProducts();
            });
        }
        if (cardHabis) {
            cardHabis.addEventListener('click', () => {
                statusSelect.value = (statusSelect.value === 'habis') ? '' : 'habis';
                filterProducts();
            });
        }

        function renderTable() {
            const hasActiveFilter = (searchInput && searchInput.value.trim()) || (statusSelect && statusSelect.value);

            if (filteredProducts.length === 0) {
                table.innerHTML = `
                    <tr>
                        <td colspan="4" style="text-align:center; padding:36px; color:#64748b;">
                            ${hasActiveFilter 
                                ? 'Tidak ada produk yang sesuai dengan filter.' 
                                : 'Belum ada produk terdaftar.'}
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
                const stockNum = Number(p.stock);
                const sClass = stockNum <= 0 ? 'stock-habis' : (stockNum <= 5 ? 'stock-menipis' : 'stock-aman');
                const sText = stockNum <= 0 ? 'Stok Habis' : (stockNum <= 5 ? 'Stok Menipis' : 'Stok Aman');
                const imgHtml = p.image_url 
                    ? `<img src="${p.image_url}" alt="${escapeHtml(p.name)}" style="width:38px;height:38px;object-fit:cover;border-radius:6px;" onerror="this.onerror=null;this.parentElement.innerHTML='<div class=\\'table-thumb\\' style=\\'width:38px;height:38px;display:flex;align-items:center;justify-content:center;background:#f1f5f9;border-radius:6px;\\'>📦</div>';">`
                    : `<div class="table-thumb" style="width:38px;height:38px;display:flex;align-items:center;justify-content:center;background:#f1f5f9;border-radius:6px;">📦</div>`;

                return `
                    <tr>
                        <td style="display:flex;align-items:center;gap:12px;">
                            ${imgHtml}
                            <div>
                                <strong>${escapeHtml(p.name)}</strong>
                                <div style="font-size:0.8rem;color:#64748b;">${escapeHtml(p.category?.name || 'Umum')}</div>
                            </div>
                        </td>
                        <td><strong id="stock-val-${p.id}">${p.stock}</strong> <span style="font-size:0.8rem;color:#94a3b8;">${escapeHtml(p.unit || 'unit')}</span></td>
                        <td><span class="stock-badge ${sClass}" id="stock-badge-${p.id}">${sText}</span></td>
                        <td>
                            <div style="display:flex;gap:8px;align-items:center;">
                                <input type="number" id="input-stock-${p.id}" value="${p.stock}" min="0" style="width:80px;border:1px solid var(--border);border-radius:8px;padding:6px 10px;font-size:0.9rem;">
                                <button type="button" class="btn btn--primary btn--sm btn-update-stock" data-id="${p.id}">Update</button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');

            renderPagination(totalPages);

            // Attach Update button listeners
            table.querySelectorAll('.btn-update-stock').forEach(btn => {
                btn.addEventListener('click', async () => {
                    const id = parseInt(btn.getAttribute('data-id'), 10);
                    const input = document.getElementById(`input-stock-${id}`);
                    const newStock = parseInt(input.value, 10);
                    if (isNaN(newStock) || newStock < 0) {
                        notify('Jumlah stok tidak valid', 'error');
                        return;
                    }

                    const product = allProducts.find(item => item.id === id);
                    btn.disabled = true;
                    btn.textContent = '...';

                    try {
                        await window.apiFetch(`/admin/products/${id}/stock`, {
                            method: 'PATCH',
                            body: JSON.stringify({ stock: newStock })
                        });
                        
                        notify(`Stok ${product ? product.name : 'produk'} berhasil diperbarui!`);
                        if (product) product.stock = newStock;
                        updateSummaryCards();

                        const valEl = document.getElementById(`stock-val-${id}`);
                        if (valEl) valEl.textContent = newStock;
                        
                        const badge = document.getElementById(`stock-badge-${id}`);
                        if (badge) {
                            if (newStock <= 0) {
                                badge.className = 'stock-badge stock-habis';
                                badge.textContent = 'Stok Habis';
                            } else if (newStock <= 5) {
                                badge.className = 'stock-badge stock-menipis';
                                badge.textContent = 'Stok Menipis';
                            } else {
                                badge.className = 'stock-badge stock-aman';
                                badge.textContent = 'Stok Aman';
                            }
                        }

                        // If currently filtering by status, re-filter smoothly
                        if (statusSelect && statusSelect.value) {
                            filterProducts();
                        }
                    } catch(err) {
                        notify(err.message || 'Gagal memperbarui stok', 'error');
                    } finally {
                        btn.disabled = false;
                        btn.textContent = 'Update';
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
            html += `<button type="button" id="btnPrevStock" aria-label="Sebelumnya" ${currentPage === 1 ? 'disabled style="opacity:0.4;cursor:default;"' : ''}>‹</button>`;

            for (let i = 1; i <= totalPages; i++) {
                html += `<button type="button" class="${i === currentPage ? 'active' : ''}" data-page="${i}">${i}</button>`;
            }

            html += `<button type="button" id="btnNextStock" aria-label="Selanjutnya" ${currentPage === totalPages ? 'disabled style="opacity:0.4;cursor:default;"' : ''}>›</button>`;
            paginationContainer.innerHTML = html;

            const prev = document.getElementById('btnPrevStock');
            if (prev && currentPage > 1) {
                prev.onclick = () => { currentPage--; renderTable(); };
            }

            const next = document.getElementById('btnNextStock');
            if (next && currentPage < totalPages) {
                next.onclick = () => { currentPage++; renderTable(); };
            }

            paginationContainer.querySelectorAll('button[data-page]').forEach(b => {
                b.onclick = () => {
                    currentPage = parseInt(b.getAttribute('data-page'), 10);
                    renderTable();
                };
            });
        }

        loadStock();
    });
  </script>
  <script src="{{ asset('js/admin.js') }}"></script>
@endsection
