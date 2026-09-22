@extends('layouts.app')

@section('title', 'Laporan Penjualan — Admin SembakoKu')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Penjualan — Admin SembakoKu</title>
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
      <a href="{{ url('/admin-pelanggan') }}"> Pelanggan</a>
      <a href="{{ url('/admin-laporan') }}" class="active"> Laporan Penjualan</a>
      <a href="{{ url('/login') }}" class="logout"> Logout</a>
    </nav>
  </aside>

  <main class="admin-main">
    <div class="admin-topbar">
      <div><h1>Laporan Penjualan</h1><p>Analisis performa penjualan toko SembakoKu.</p></div>
      <div class="admin-profile-chip"><div class="avatar">AD</div><div><div class="name">Admin Toko</div><div class="role">Administrator</div></div></div>
    </div>

    <div class="filter-bar">
      <div class="pill-tabs">
        <button class="pill-tab active">Hari</button>
        <button class="pill-tab">Minggu</button>
        <button class="pill-tab">Bulan</button>
        <button class="pill-tab">Tahun</button>
      </div>
      <button class="btn btn--outline btn--sm" style="margin-left:auto;">⬇ Unduh Laporan</button>
    </div>

    <div class="summary-grid">
      <div class="summary-card"><div class="summary-card-top"><div class="summary-card-icon green"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg></div></div><div class="value">Rp18.450.000</div><div class="label">Total Penjualan</div><div class="delta">↑ 12% dari bulan lalu</div></div>
      <div class="summary-card"><div class="summary-card-top"><div class="summary-card-icon blue"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg></div></div><div class="value">342</div><div class="label">Total Transaksi</div><div class="delta">↑ 8% dari bulan lalu</div></div>
      <div class="summary-card"><div class="summary-card-top"><div class="summary-card-icon lime"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline></svg></div></div><div class="value">Rp54.000</div><div class="label">Rata-Rata Transaksi</div></div>
      <div class="summary-card"><div class="summary-card-top"><div class="summary-card-icon amber"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg></div></div><div class="value">Mie Instan</div><div class="label">Kategori Terlaris</div></div>
    </div>

    <div class="panel" style="margin-bottom:20px;">
      <div class="panel-head"><h3>Grafik Penjualan Bulanan</h3></div>
      <div class="chart-placeholder">
        <div class="chart-bar" style="height:40%;"><span>Mar</span></div>
        <div class="chart-bar" style="height:55%;"><span>Apr</span></div>
        <div class="chart-bar" style="height:48%;"><span>Mei</span></div>
        <div class="chart-bar" style="height:70%;"><span>Jun</span></div>
        <div class="chart-bar" style="height:64%;"><span>Jul</span></div>
        <div class="chart-bar" style="height:92%;"><span>Agu</span></div>
      </div>
    </div>

    <div class="panel">
      <div class="panel-head"><h3>Produk Terlaris Bulan Ini</h3></div>
      <div class="data-table-wrap">
        <table class="data-table">
          <thead><tr><th>Produk</th><th>Kategori</th><th>Terjual</th><th>Total Pendapatan</th></tr></thead>
        <tbody id="adminReportTable">
            <tr><td colspan="4" style="text-align:center;padding:20px;">Memuat data laporan...</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>
@endsection

@section('scripts')
  <script src="{{ asset('js/admin.js') }}"></script>
  <script>
    document.addEventListener('DOMContentLoaded', async () => {
        function formatRupiah(num) { return 'Rp' + Number(num || 0).toLocaleString('id-ID'); }
        const tabs = document.querySelectorAll('.pill-tab');
        const periodMap = { 'Hari': 'day', 'Minggu': 'week', 'Bulan': 'month', 'Tahun': 'year' };

        async function loadReport(period = 'month') {
            try {
                const res = await window.apiFetch('/admin/reports?period=' + period);
                const data = res.data;

                // Update summary cards
                const cards = document.querySelectorAll('.summary-grid .summary-card .value');
                if (cards.length >= 3) {
                    cards[0].textContent = formatRupiah(data.total_sales || 0);
                    cards[1].textContent = data.total_orders || 0;
                    cards[2].textContent = formatRupiah(data.avg_transaction || 0);
                }

                // Update Top Products Table
                const tbody = document.getElementById('adminReportTable');
                if (tbody) {
                    const topItems = data.top_products || [];
                    if (topItems.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="4" style="text-align:center;color:#94a3b8;padding:24px;">Belum ada data penjualan pada periode ini</td></tr>';
                    } else {
                        tbody.innerHTML = topItems.map(item => `
                            <tr>
                                <td style="display:flex;align-items:center;gap:10px;">
                                    <div class="table-thumb" style="width:32px;height:32px;display:flex;align-items:center;justify-content:center;background:#f1f5f9;border-radius:6px;">🛍️</div>
                                    <strong>${item.product_name}</strong>
                                </td>
                                <td>Sembako</td>
                                <td><strong>${item.total_qty}</strong> terjual</td>
                                <td>${formatRupiah(item.total_revenue)}</td>
                            </tr>
                        `).join('');
                    }
                }
            } catch(e) {
                console.error('Failed to load report:', e);
            }
        }

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                const p = periodMap[tab.textContent.trim()] || 'month';
                loadReport(p);
            });
        });

        loadReport('month');
    });
  </script>
@endsection
