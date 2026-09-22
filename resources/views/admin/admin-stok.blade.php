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
      <div class="summary-card"><div class="summary-card-top"><div class="summary-card-icon green"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg></div></div><div class="value">112</div><div class="label">Stok Aman</div></div>
      <div class="summary-card"><div class="summary-card-top"><div class="summary-card-icon amber"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path><line x1="12" x2="12" y1="9" y2="13"></line><line x1="12" x2="12.01" y1="17" y2="17"></line></svg></div></div><div class="value">11</div><div class="label">Stok Menipis</div></div>
      <div class="summary-card"><div class="summary-card-top"><div class="summary-card-icon blue"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" x2="9" y1="9" y2="15"></line><line x1="9" x2="15" y1="9" y2="15"></line></svg></div></div><div class="value">5</div><div class="label">Stok Habis</div></div>
    </div>

    <div class="form-toolbar">
      <div class="search-box">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" placeholder="Cari produk...">
      </div>
      <select><option>Semua Status</option><option>Stok Aman</option><option>Stok Menipis</option><option>Stok Habis</option></select>
    </div>

    <div class="data-table-wrap">
      <table class="data-table">
        <thead><tr><th>Produk</th><th>Stok Saat Ini</th><th>Status</th><th>Update Stok</th></tr></thead>
        <tbody id="adminStockTable">
          <tr><td colspan="4" style="text-align:center;padding:20px;">Memuat data stok...</td></tr>
        </tbody>
      </table>
    </div>
  </main>
</div>
@endsection

@section('scripts')
  <script src="{{ asset('js/admin.js') }}"></script>
  <script>
    document.addEventListener('DOMContentLoaded', async () => {
        const table = document.getElementById('adminStockTable');
        let products = [];

        async function loadStock() {
            try {
                const res = await window.apiFetch('/products?all=1');
                products = res.data || [];
                
                if (products.length === 0) {
                    table.innerHTML = '<tr><td colspan="4" style="text-align:center;color:#94a3b8;padding:24px;">Belum ada produk</td></tr>';
                    return;
                }

                table.innerHTML = products.map(p => {
                    const sClass = p.stock <= 0 ? 'stock-habis' : (p.stock <= 5 ? 'stock-menipis' : 'stock-aman');
                    const sText = p.stock <= 0 ? 'Stok Habis' : (p.stock <= 5 ? 'Stok Menipis' : 'Stok Aman');
                    const imgHtml = p.image_url 
                        ? `<img src="${p.image_url}" alt="" style="width:36px;height:36px;object-fit:cover;border-radius:6px;" onerror="this.src='/placeholder.svg'">`
                        : `<div class="table-thumb" style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;background:#f1f5f9;border-radius:6px;">📦</div>`;

                    return `
                        <tr>
                            <td style="display:flex;align-items:center;gap:12px;">
                                ${imgHtml}
                                <div>
                                    <strong>${p.name}</strong>
                                    <div style="font-size:0.8rem;color:#64748b;">${p.category?.name || 'Umum'}</div>
                                </div>
                            </td>
                            <td><strong id="stock-val-${p.id}">${p.stock}</strong> <span style="font-size:0.8rem;color:#94a3b8;">${p.unit || 'unit'}</span></td>
                            <td><span class="stock-badge ${sClass}" id="stock-badge-${p.id}">${sText}</span></td>
                            <td>
                                <div style="display:flex;gap:8px;align-items:center;">
                                    <input type="number" id="input-stock-${p.id}" value="${p.stock}" min="0" style="width:80px;border:1px solid var(--border);border-radius:8px;padding:6px 10px;font-size:0.9rem;">
                                    <button class="btn btn--primary btn--sm btn-update-stock" data-id="${p.id}">Update</button>
                                </div>
                            </td>
                        </tr>
                    `;
                }).join('');

                document.querySelectorAll('.btn-update-stock').forEach(btn => {
                    btn.addEventListener('click', async () => {
                        const id = btn.getAttribute('data-id');
                        const input = document.getElementById(`input-stock-${id}`);
                        const newStock = parseInt(input.value, 10);
                        if (isNaN(newStock) || newStock < 0) {
                            showToast('Jumlah stok tidak valid', 'error');
                            return;
                        }

                        btn.disabled = true;
                        btn.textContent = '...';

                        try {
                            const updateRes = await window.apiFetch(`/admin/products/${id}/stock`, {
                                method: 'PATCH',
                                body: JSON.stringify({ stock: newStock })
                            });
                            
                            showToast('Stok berhasil diperbarui');
                            document.getElementById(`stock-val-${id}`).textContent = newStock;
                            
                            const badge = document.getElementById(`stock-badge-${id}`);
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
                        } catch(err) {
                            showToast(err.message || 'Gagal memperbarui stok', 'error');
                        } finally {
                            btn.disabled = false;
                            btn.textContent = 'Update';
                        }
                    });
                });

            } catch(e) {
                table.innerHTML = '<tr><td colspan="4" style="color:red;text-align:center;">Gagal memuat daftar stok</td></tr>';
            }
        }

        loadStock();
    });
  </script>
@endsection
