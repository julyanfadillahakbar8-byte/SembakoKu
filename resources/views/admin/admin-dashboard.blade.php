@extends('layouts.app')

@section('title', 'Dashboard Admin — SembakoKu')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin — SembakoKu</title>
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
      <a href="{{ url('/admin-dashboard') }}" class="active"> Dashboard</a>
      <a href="{{ url('/admin-produk') }}"> Produk</a>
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
      <div>
        <h1>Dashboard</h1>
        <p>Ringkasan performa toko SembakoKu hari ini.</p>
      </div>
      <div class="admin-profile-chip">
        <div class="avatar">AD</div>
        <div><div class="name">Admin Toko</div><div class="role">Administrator</div></div>
      </div>
    </div>

    <div class="summary-grid">
      <div class="summary-card">
        <div class="summary-card-top"><div class="summary-card-icon green"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg></div></div>
        <div class="value">Rp18.450.000</div>
        <div class="label">Total Penjualan</div>
        <div class="delta">↑ 12% dari bulan lalu</div>
      </div>
      <div class="summary-card">
        <div class="summary-card-top"><div class="summary-card-icon blue"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg></div></div>
        <div class="value">342</div>
        <div class="label">Total Pesanan</div>
        <div class="delta">↑ 8% dari bulan lalu</div>
      </div>
      <div class="summary-card">
        <div class="summary-card-top"><div class="summary-card-icon lime"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="16.5" y1="9.4" x2="7.5" y2="4.21"></line><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg></div></div>
        <div class="value">128</div>
        <div class="label">Total Produk</div>
        <div class="delta" style="color:var(--text-gray);">6 kategori aktif</div>
      </div>
      <div class="summary-card">
        <div class="summary-card-top"><div class="summary-card-icon amber"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></div></div>
        <div class="value">1.204</div>
        <div class="label">Total Pelanggan</div>
        <div class="delta">↑ 24 pelanggan baru</div>
      </div>
    </div>

    <div class="admin-grid-2">
      <div class="panel">
        <div class="panel-head"><h3>Grafik Penjualan (7 Hari Terakhir)</h3><a href="{{ url('/admin-laporan') }}">Lihat Laporan</a></div>
        <div class="chart-placeholder">
          <div class="chart-bar" style="height:55%;"><span>Sen</span></div>
          <div class="chart-bar" style="height:70%;"><span>Sel</span></div>
          <div class="chart-bar" style="height:48%;"><span>Rab</span></div>
          <div class="chart-bar" style="height:85%;"><span>Kam</span></div>
          <div class="chart-bar" style="height:62%;"><span>Jum</span></div>
          <div class="chart-bar" style="height:94%;"><span>Sab</span></div>
          <div class="chart-bar" style="height:76%;"><span>Min</span></div>
        </div>
      </div>

      <div class="panel">
        <div class="panel-head"><h3>Produk Terlaris</h3></div>
        <div class="mini-list">
          <div class="mini-list-item"><div class="thumb"><span style="font-size:1.4rem;"></span></div><div class="info"><div class="t">Beras Premium 5 Kg</div><div class="s">86 terjual</div></div><div class="v">Rp6.450.000</div></div>
          <div class="mini-list-item"><div class="thumb"><span style="font-size:1.4rem;"></span></div><div class="info"><div class="t">Minyak Goreng 1 Liter</div><div class="s">142 terjual</div></div><div class="v">Rp2.840.000</div></div>
          <div class="mini-list-item"><div class="thumb"><span style="font-size:1.4rem;"></span></div><div class="info"><div class="t">Telur Ayam 1 Kg</div><div class="s">98 terjual</div></div><div class="v">Rp2.940.000</div></div>
          <div class="mini-list-item"><div class="thumb"><span style="font-size:1.4rem;"></span></div><div class="info"><div class="t">Mie Instan Goreng</div><div class="s">310 terjual</div></div><div class="v">Rp1.085.000</div></div>
        </div>
      </div>
    </div>

    <div class="admin-grid-2">
      <div class="panel">
        <div class="panel-head"><h3>Pesanan Terbaru</h3><a href="{{ url('/admin-pesanan') }}">Lihat Semua</a></div>
        <div class="data-table-wrap">
          <table class="data-table">
            <thead><tr><th>ID Pesanan</th><th>Pelanggan</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
              <tr><td>#SBK-001</td><td>Dewi Anggraini</td><td>Rp143.000</td><td><span class="status-tag status-menunggu">Menunggu</span></td></tr>
              <tr><td>#SBK-002</td><td>Rahmat Hidayat</td><td>Rp88.000</td><td><span class="status-tag status-diproses">Diproses</span></td></tr>
              <tr><td>#SBK-003</td><td>Siti Nurhaliza</td><td>Rp210.500</td><td><span class="status-tag status-selesai">Selesai</span></td></tr>
              <tr><td>#SBK-004</td><td>Budi Santoso</td><td>Rp45.000</td><td><span class="status-tag status-dibayar">Dibayar</span></td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="panel">
        <div class="panel-head"><h3>Stok Menipis</h3><a href="{{ url('/admin-stok') }}">Kelola Stok</a></div>
        <div class="mini-list">
          <div class="mini-list-item"><div class="thumb"><span style="font-size:1.4rem;"></span></div><div class="info"><div class="t">Telur Ayam 1 Kg</div><div class="s">Sisa 6 unit</div></div><span class="stock-badge stock-menipis">Menipis</span></div>
          <div class="mini-list-item"><div class="thumb"><span style="font-size:1.4rem;"></span></div><div class="info"><div class="t">Madu Murni</div><div class="s">Sisa 4 unit</div></div><span class="stock-badge stock-menipis">Menipis</span></div>
          <div class="mini-list-item"><div class="thumb"><span style="font-size:1.4rem;"></span></div><div class="info"><div class="t">Deterjen Bubuk</div><div class="s">Sisa 0 unit</div></div><span class="stock-badge stock-habis">Habis</span></div>
        </div>
      </div>
    </div>
  </main>
</div>
@endsection

@section('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', async () => {
      function formatRupiah(num) { return 'Rp' + Number(num).toLocaleString('id-ID'); }
      
      try {
        const res = await window.apiFetch('/admin/dashboard');
        const data = res.data;
        const summary = data.summary || data;
        
        // Update summary cards
        document.querySelector('.summary-grid .summary-card:nth-child(1) .value').textContent = formatRupiah(summary.total_revenue || 0);
        document.querySelector('.summary-grid .summary-card:nth-child(2) .value').textContent = summary.total_orders || 0;
        document.querySelector('.summary-grid .summary-card:nth-child(3) .value').textContent = summary.total_products || 0;
        document.querySelector('.summary-grid .summary-card:nth-child(4) .value').textContent = summary.total_customers || 0;

        // Update Pesanan Terbaru
        const orderTbody = document.querySelector('.data-table tbody');
        if (orderTbody) {
            const recentOrders = data.recent_orders || [];
            if (recentOrders.length === 0) {
                orderTbody.innerHTML = '<tr><td colspan="4" style="text-align:center;color:#94a3b8;">Belum ada pesanan terbaru</td></tr>';
            } else {
                orderTbody.innerHTML = recentOrders.map(o => {
                    const code = o.order_code || o.order_number || o.id;
                    const custName = o.customer_name || (o.user ? o.user.name : '-');
                    const total = o.grand_total || o.total_price || 0;
                    const statusText = o.order_status || o.status || 'Menunggu Pembayaran';
                    
                    let sClass = 'status-menunggu';
                    if(statusText === 'Selesai' || statusText === 'completed') sClass = 'status-selesai';
                    else if(statusText === 'Diproses' || statusText === 'processing' || statusText === 'Dikirim' || statusText === 'shipped') sClass = 'status-diproses';
                    else if(statusText === 'Dibayar' || statusText === 'paid') sClass = 'status-dibayar';
                    else if(statusText.includes('Batal') || statusText === 'cancelled') sClass = 'status-dibatalkan';

                    return `<tr><td>${code.startsWith('#') ? code : '#' + code}</td><td>${custName}</td><td>${formatRupiah(total)}</td><td><span class="status-tag ${sClass}">${statusText}</span></td></tr>`;
                }).join('');
            }
        }

        // Update Stok Menipis
        const stockList = document.querySelector('.panel:last-child .mini-list');
        if(stockList) {
            const alerts = data.low_stock_alerts || data.low_stock_products || [];
            if (alerts.length === 0) {
                stockList.innerHTML = '<div style="padding:12px;color:#94a3b8;text-align:center;">Semua stok produk dalam kondisi aman.</div>';
            } else {
                stockList.innerHTML = alerts.map(p => {
                    const sClass = p.stock <= 0 ? 'stock-habis' : 'stock-menipis';
                    const sText = p.stock <= 0 ? 'Habis' : 'Menipis';
                    return `<div class="mini-list-item"><div class="thumb"><span style="font-size:1.4rem;">📦</span></div><div class="info"><div class="t">${p.name}</div><div class="s">Sisa ${p.stock} ${p.unit || 'unit'}</div></div><span class="stock-badge ${sClass}">${sText}</span></div>`;
                }).join('');
            }
        }
      } catch(e) {
          console.error(e);
      }
    });
  </script>
  <script src="{{ asset('js/admin.js') }}"></script>
@endsection
