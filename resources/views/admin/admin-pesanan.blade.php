@extends('layouts.app')

@section('title', 'Kelola Pesanan — Admin SembakoKu')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Pesanan — Admin SembakoKu</title>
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
      <a href="{{ url('/admin-pesanan') }}" class="active"> Pesanan</a>
      <a href="{{ url('/admin-pelanggan') }}"> Pelanggan</a>
      <a href="{{ url('/admin-laporan') }}"> Laporan Penjualan</a>
      <a href="{{ url('/login') }}" class="logout"> Logout</a>
    </nav>
  </aside>

  <main class="admin-main">
    <div class="admin-topbar">
      <div><h1>Kelola Pesanan</h1><p>Proses dan pantau seluruh pesanan pelanggan.</p></div>
      <div class="admin-profile-chip"><div class="avatar">AD</div><div><div class="name">Admin Toko</div><div class="role">Administrator</div></div></div>
    </div>

    <div class="filter-bar">
      <select><option>Semua Status</option><option>Menunggu Pembayaran</option><option>Dibayar</option><option>Diproses</option><option>Dikirim</option><option>Selesai</option><option>Dibatalkan</option></select>
      <input type="date">
      <div class="search-box" style="min-width:220px;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" placeholder="Cari ID / nama pelanggan">
      </div>
    </div>

    <div class="data-table-wrap">
      <table class="data-table">
        <thead><tr><th>ID Pesanan</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Metode Pembayaran</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody id="adminOrderTable">
          <tr><td colspan="7" style="text-align:center;">Memuat data...</td></tr>
        </tbody>
      </table>
    </div>
  </main>
</div>

<div class="modal-overlay" id="modalDetailPesanan">
  <div class="modal-box">
    <h3>Detail Pesanan <span id="adminModalOrderId">#SBK-001</span></h3>
    <div class="summary-row"><span>Pelanggan</span><strong id="adminModalCustomer">Dewi Anggraini</strong></div>
    <div class="summary-row"><span>Tanggal</span><strong id="adminModalDate">24 Agustus 2026</strong></div>
    <div class="summary-row"><span>Metode Pembayaran</span><strong id="adminModalPayment">Transfer Bank</strong></div>
    <div id="adminModalItems"></div>
    <div class="summary-total"><span>Total</span><span id="adminModalTotal">Rp143.000</span></div>
    
    <div class="form-group" style="margin-top:16px;">
      <label>Perbarui Status Pesanan</label>
      <select id="adminOrderStatusSelect">
        <option value="Menunggu Pembayaran">Menunggu Pembayaran</option>
        <option value="Dibayar">Dibayar</option>
        <option value="Diproses">Diproses (Sedang Dikemas)</option>
        <option value="Dikirim">Dikirim (Sedang Diantar Kurir)</option>
        <option value="Selesai">Selesai (Telah Diterima)</option>
        <option value="Dibatalkan">Dibatalkan</option>
      </select>
    </div>
    <div class="modal-close-row" style="display:flex;justify-content:flex-end;gap:8px;margin-top:20px;">
        <button type="button" class="btn btn--ghost btn--sm" onclick="document.getElementById('modalDetailPesanan').classList.remove('is-open')">Tutup</button>
        <button type="button" class="btn btn--primary btn--sm" id="btnAdminSaveOrderStatus">Simpan Status</button>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {
    const table = document.getElementById('adminOrderTable');
    let orders = [];
    let currentOrderId = null;
    
    function formatRupiah(num) { return 'Rp' + Number(num || 0).toLocaleString('id-ID'); }

    async function loadOrders() {
        try {
            const res = await window.apiFetch('/admin/orders');
            orders = res.data.data || res.data || [];
            
            if (orders.length === 0) {
                table.innerHTML = '<tr><td colspan="7" style="text-align:center;color:#94a3b8;padding:24px;">Belum ada pesanan masuk</td></tr>';
                return;
            }

            table.innerHTML = orders.map(o => {
                const code = o.order_code || o.order_number || o.id;
                const custName = o.customer_name || (o.user ? o.user.name : '-');
                const total = o.grand_total || o.total_price || 0;
                const sText = o.order_status || o.status || 'Menunggu Pembayaran';

                let sClass = 'status-menunggu';
                if(sText === 'Selesai' || sText === 'completed') sClass = 'status-selesai';
                else if(sText === 'Diproses' || sText === 'processing' || sText === 'Dikirim' || sText === 'shipped') sClass = 'status-diproses';
                else if(sText === 'Dibayar' || sText === 'paid') sClass = 'status-dibayar';
                else if(sText.includes('Batal') || sText === 'cancelled') sClass = 'status-dibatalkan';
                
                return `
                    <tr>
                        <td><strong>${code.startsWith('#') ? code : '#' + code}</strong></td>
                        <td>${custName}</td>
                        <td>${new Date(o.created_at).toLocaleDateString('id-ID')}</td>
                        <td>${formatRupiah(total)}</td>
                        <td>${o.payment_method || '-'}</td>
                        <td><span class="status-tag ${sClass}">${sText}</span></td>
                        <td>
                            <div class="table-actions">
                                <button class="btn-detail" data-id="${o.id}" title="Detail">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
            
            document.querySelectorAll('.btn-detail').forEach(btn => {
                btn.addEventListener('click', () => {
                    const id = btn.getAttribute('data-id');
                    const order = orders.find(o => o.id == id);
                    if(order) openDetailModal(order);
                });
            });
            
        } catch(e) {
            table.innerHTML = '<tr><td colspan="7" style="color:red; text-align:center;">Gagal memuat pesanan</td></tr>';
        }
    }
    
    function openDetailModal(order) {
        currentOrderId = order.id;
        const code = order.order_code || order.order_number || order.id;
        document.getElementById('adminModalOrderId').textContent = code.startsWith('#') ? code : '#' + code;
        document.getElementById('adminModalCustomer').textContent = order.customer_name || (order.user ? order.user.name : '-');
        document.getElementById('adminModalDate').textContent = new Date(order.created_at).toLocaleDateString('id-ID');
        document.getElementById('adminModalPayment').textContent = order.payment_method || '-';
        document.getElementById('adminModalTotal').textContent = formatRupiah(order.grand_total || order.total_price || 0);
        document.getElementById('adminOrderStatusSelect').value = order.order_status || order.status || 'Menunggu Pembayaran';
        
        document.getElementById('adminModalItems').innerHTML = (order.items || []).map(i => {
            const pName = i.product_name || (i.product ? i.product.name : 'Produk');
            const qty = i.qty || i.quantity || 1;
            const subtotal = i.subtotal || (i.price * qty);
            return `<div class="summary-row"><span>${pName} x${qty}</span><strong>${formatRupiah(subtotal)}</strong></div>`;
        }).join('');
        
        document.getElementById('modalDetailPesanan').classList.add('is-open');
    }

    document.getElementById('btnAdminSaveOrderStatus').addEventListener('click', async () => {
        if(!currentOrderId) return;
        const newStatus = document.getElementById('adminOrderStatusSelect').value;
        const btn = document.getElementById('btnAdminSaveOrderStatus');
        btn.disabled = true;
        btn.textContent = 'Menyimpan...';
        
        try {
            await window.apiFetch(`/admin/orders/${currentOrderId}/status`, {
                method: 'PUT',
                body: JSON.stringify({ order_status: newStatus })
            });
            showToast('Status pesanan berhasil diperbarui!');
            document.getElementById('modalDetailPesanan').classList.remove('is-open');
            loadOrders();
        } catch(e) {
            showToast('Gagal mengubah status: ' + (e.message || 'Terjadi kesalahan'), 'error');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Simpan Status';
        }
    });
    
    loadOrders();
});
</script>
<script src="{{ asset('js/admin.js') }}"></script>
@endsection
