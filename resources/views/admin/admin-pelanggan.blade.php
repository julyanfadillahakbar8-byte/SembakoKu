@extends('layouts.app')

@section('title', 'Kelola Pelanggan — Admin SembakoKu')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Pelanggan — Admin SembakoKu</title>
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
      <a href="{{ url('/admin-stok') }}"> Stok</a>
      <a href="{{ url('/admin-pesanan') }}"> Pesanan</a>
      <a href="{{ url('/admin-pelanggan') }}" class="active"> Pelanggan</a>
      <a href="{{ url('/admin-laporan') }}"> Laporan Penjualan</a>
      <a href="{{ url('/login') }}" class="logout"> Logout</a>
    </nav>
  </aside>

  <main class="admin-main">
    <div class="admin-topbar">
      <div><h1>Kelola Pelanggan</h1><p>Lihat dan kelola data pelanggan terdaftar.</p></div>
      <div class="admin-profile-chip"><div class="avatar">AD</div><div><div class="name">Admin Toko</div><div class="role">Administrator</div></div></div>
    </div>

    <div class="form-toolbar">
      <div class="search-box">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" placeholder="Cari nama / email pelanggan...">
      </div>
      <span class="result-count">1.204 pelanggan terdaftar</span>
    </div>

    <div class="data-table-wrap">
      <table class="data-table">
        <thead><tr><th>Pelanggan</th><th>Email</th><th>Telepon</th><th>Total Pesanan</th><th>Total Belanja</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody id="adminCustomerTable">
          <tr><td colspan="7" style="text-align:center;padding:20px;">Memuat data pelanggan...</td></tr>
        </tbody>
      </table>
    </div>

    <div class="pagination" id="customerPagination" style="display:none;"></div>
  </main>
</div>
@endsection

@section('scripts')
  <script src="{{ asset('js/admin.js') }}"></script>
  <script>
    document.addEventListener('DOMContentLoaded', async () => {
        const table = document.getElementById('adminCustomerTable');
        const countSpan = document.querySelector('.result-count');
        const searchInput = document.querySelector('.search-box input');
        function formatRupiah(num) { return 'Rp' + Number(num || 0).toLocaleString('id-ID'); }

        async function loadCustomers(search = '') {
            try {
                const url = '/admin/customers' + (search ? '?q=' + encodeURIComponent(search) : '');
                const res = await window.apiFetch(url);
                const customers = res.data.data || res.data || [];
                const total = res.data.total ?? customers.length;

                if (countSpan) countSpan.textContent = `${total} pelanggan terdaftar`;

                if (customers.length === 0) {
                    table.innerHTML = '<tr><td colspan="7" style="text-align:center;color:#94a3b8;padding:24px;">Belum ada pelanggan terdaftar</td></tr>';
                    return;
                }

                table.innerHTML = customers.map(c => {
                    const initials = (c.name || 'User').split(' ').map(w => w[0]).slice(0, 2).join('').toUpperCase();
                    const spent = c.total_spent ? formatRupiah(c.total_spent) : 'Rp0';
                    const ordersCount = c.orders_count || 0;

                    return `
                        <tr>
                            <td style="display:flex;align-items:center;gap:10px;">
                                <div class="table-thumb" style="border-radius:50%;background:var(--light-green);color:var(--primary-green);font-weight:700;display:flex;align-items:center;justify-content:center;width:36px;height:36px;">${initials}</div>
                                <strong>${c.name}</strong>
                            </td>
                            <td>${c.email}</td>
                            <td>${c.phone || '-'}</td>
                            <td>${ordersCount} pesanan</td>
                            <td><strong>${spent}</strong></td>
                            <td><span class="stock-badge stock-aman">Aktif</span></td>
                            <td>
                                <a href="mailto:${c.email}" class="btn btn--ghost btn--sm" title="Kirim Email" style="text-decoration:none;padding:4px 8px;">✉️</a>
                            </td>
                        </tr>
                    `;
                }).join('');
            } catch(e) {
                table.innerHTML = '<tr><td colspan="7" style="color:red;text-align:center;">Gagal memuat data pelanggan</td></tr>';
            }
        }

        if (searchInput) {
            let timeout = null;
            searchInput.addEventListener('input', () => {
                clearTimeout(timeout);
                timeout = setTimeout(() => loadCustomers(searchInput.value.trim()), 300);
            });
        }

        loadCustomers();
    });
  </script>
@endsection
