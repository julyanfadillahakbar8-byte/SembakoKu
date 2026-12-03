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
      <select id="adminOrderFilterStatus">
        <option value="">Semua Status</option>
        <option value="Menunggu Pembayaran">Menunggu Pembayaran</option>
        <option value="Dibayar">Dibayar</option>
        <option value="Diproses">Diproses</option>
        <option value="Dikirim">Dikirim</option>
        <option value="Selesai">Selesai</option>
        <option value="Dibatalkan">Dibatalkan</option>
      </select>
      <input type="date" id="adminOrderFilterDate" title="Filter berdasarkan tanggal">
      <div class="search-box" style="min-width:220px;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" id="adminOrderSearch" placeholder="Cari ID / nama pelanggan">
      </div>
      <button type="button" class="btn btn--ghost btn--sm" id="btnResetOrderFilters" style="display:none;padding:6px 14px;border:1px solid var(--border);" title="Hapus semua filter">Reset Filter</button>
    </div>

    <div class="data-table-wrap">
      <table class="data-table" data-custom-engine="true">
        <thead><tr><th>ID Pesanan</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Metode Pembayaran</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody id="adminOrderTable">
          <tr><td colspan="7" style="text-align:center;padding:24px;">Memuat data pesanan...</td></tr>
        </tbody>
      </table>
    </div>

    <div class="pagination" id="adminOrderPagination"></div>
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
      <label for="adminOrderStatusSelect">Perbarui Status Pesanan</label>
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
        <button type="button" class="btn btn--ghost btn--sm" id="btnAdminCloseOrderModal" data-close-modal>Tutup</button>
        <button type="button" class="btn btn--primary btn--sm" id="btnAdminSaveOrderStatus">Simpan Status</button>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {
    const table = document.getElementById('adminOrderTable');
    const filterStatus = document.getElementById('adminOrderFilterStatus');
    const filterDate = document.getElementById('adminOrderFilterDate');
    const searchInput = document.getElementById('adminOrderSearch');
    const btnResetFilters = document.getElementById('btnResetOrderFilters');
    const paginationContainer = document.getElementById('adminOrderPagination');
    const modal = document.getElementById('modalDetailPesanan');
    const btnCloseModal = document.getElementById('btnAdminCloseOrderModal');

    let allOrders = [];
    let filteredOrders = [];
    let currentOrderId = null;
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

    function closeModal() {
        if (modal) modal.classList.remove('is-open');
    }

    if (btnCloseModal) {
        btnCloseModal.addEventListener('click', closeModal);
    }
    if (modal) {
        modal.querySelectorAll('[data-close-modal]').forEach(b => b.addEventListener('click', closeModal));
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
    }
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal && modal.classList.contains('is-open')) {
            closeModal();
        }
    });

    async function loadOrders() {
        try {
            table.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:24px;">Memuat data pesanan...</td></tr>';
            const res = await window.apiFetch('/admin/orders?per_page=200');
            allOrders = res.data?.data || res.data || [];
            if (!Array.isArray(allOrders) && res.data && Array.isArray(res.data.data)) {
                allOrders = res.data.data;
            }
            filterOrders();
        } catch(e) {
            table.innerHTML = '<tr><td colspan="7" style="color:red; text-align:center;padding:24px;">Gagal memuat pesanan</td></tr>';
        }
    }

    function filterOrders() {
        const statusVal = filterStatus ? filterStatus.value.trim().toLowerCase() : '';
        const dateVal = filterDate ? filterDate.value.trim() : '';
        const searchVal = searchInput ? searchInput.value.trim().toLowerCase() : '';

        const hasActiveFilter = (statusVal !== '' && statusVal !== 'semua status') || dateVal !== '' || searchVal !== '';
        if (btnResetFilters) {
            btnResetFilters.style.display = hasActiveFilter ? 'inline-block' : 'none';
        }

        filteredOrders = allOrders.filter(o => {
            // Status match
            if (statusVal && statusVal !== 'semua status') {
                const sText = (o.order_status || o.status || '').toLowerCase();
                if (!sText.includes(statusVal)) {
                    return false;
                }
            }

            // Date match
            if (dateVal) {
                if (!o.created_at) return false;
                const d = new Date(o.created_at);
                const year = d.getFullYear();
                const month = String(d.getMonth() + 1).padStart(2, '0');
                const day = String(d.getDate()).padStart(2, '0');
                const localDateStr = `${year}-${month}-${day}`;
                const isoDateStr = (typeof o.created_at === 'string') ? o.created_at.split('T')[0].split(' ')[0] : '';
                if (localDateStr !== dateVal && isoDateStr !== dateVal) {
                    return false;
                }
            }

            // Search text match
            if (searchVal) {
                const code = String(o.order_code || o.order_number || o.id || '').toLowerCase();
                const custName = String(o.customer_name || (o.user ? o.user.name : '') || '').toLowerCase();
                const phone = String(o.customer_phone || (o.user ? o.user.phone : '') || '').toLowerCase();
                const payment = String(o.payment_method || '').toLowerCase();
                const tracking = String(o.tracking_number || '').toLowerCase();

                const matchesSearch = code.includes(searchVal) || 
                                      custName.includes(searchVal) || 
                                      phone.includes(searchVal) || 
                                      payment.includes(searchVal) || 
                                      tracking.includes(searchVal);
                if (!matchesSearch) return false;
            }

            return true;
        });

        currentPage = 1;
        renderTable();
    }

    if (filterStatus) {
        filterStatus.addEventListener('change', filterOrders);
    }
    if (filterDate) {
        filterDate.addEventListener('change', filterOrders);
    }
    if (searchInput) {
        searchInput.addEventListener('input', filterOrders);
    }
    if (btnResetFilters) {
        btnResetFilters.addEventListener('click', () => {
            if (filterStatus) filterStatus.value = '';
            if (filterDate) filterDate.value = '';
            if (searchInput) searchInput.value = '';
            filterOrders();
        });
    }

    function renderTable() {
        const hasActiveFilter = (filterStatus && filterStatus.value) || 
                                (filterDate && filterDate.value) || 
                                (searchInput && searchInput.value.trim());

        if (filteredOrders.length === 0) {
            table.innerHTML = `
                <tr>
                    <td colspan="7" style="text-align:center; padding:36px; color:#64748b;">
                        ${hasActiveFilter 
                            ? 'Tidak ada pesanan yang sesuai dengan filter pencarian.' 
                            : 'Belum ada pesanan masuk.'}
                    </td>
                </tr>
            `;
            renderPagination(0);
            return;
        }

        const totalPages = Math.ceil(filteredOrders.length / itemsPerPage);
        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        const startIdx = (currentPage - 1) * itemsPerPage;
        const pageItems = filteredOrders.slice(startIdx, startIdx + itemsPerPage);

        table.innerHTML = pageItems.map(o => {
            const code = o.order_code || o.order_number || o.id;
            const formattedCode = String(code).startsWith('#') ? code : '#' + code;
            const custName = o.customer_name || (o.user ? o.user.name : '-');
            const total = o.grand_total || o.total_price || 0;
            const sText = o.order_status || o.status || 'Menunggu Pembayaran';

            let sClass = 'status-menunggu';
            if (sText === 'Selesai' || sText === 'completed') sClass = 'status-selesai';
            else if (sText === 'Diproses' || sText === 'processing' || sText === 'Dikirim' || sText === 'shipped') sClass = 'status-diproses';
            else if (sText === 'Dibayar' || sText === 'paid') sClass = 'status-dibayar';
            else if (sText.includes('Batal') || sText === 'cancelled') sClass = 'status-dibatalkan';

            const dateDisplay = o.created_at ? new Date(o.created_at).toLocaleDateString('id-ID', {
                year: 'numeric', month: 'short', day: 'numeric'
            }) : '-';

            return `
                <tr>
                    <td><strong>${escapeHtml(formattedCode)}</strong></td>
                    <td>${escapeHtml(custName)}</td>
                    <td>${dateDisplay}</td>
                    <td>${formatRupiah(total)}</td>
                    <td>${escapeHtml(o.payment_method || '-')}</td>
                    <td><span class="status-tag ${sClass}">${escapeHtml(sText)}</span></td>
                    <td>
                        <div class="table-actions">
                            <button type="button" class="btn-detail" data-id="${o.id}" title="Lihat Detail Pesanan" style="background:transparent; border:1px solid var(--border); padding:4px 8px; border-radius:4px; cursor:pointer;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');

        renderPagination(totalPages);

        table.querySelectorAll('.btn-detail').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.getAttribute('data-id');
                const order = allOrders.find(o => o.id == id);
                if (order) openDetailModal(order);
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
        html += `<button type="button" id="btnPrevOrder" aria-label="Sebelumnya" ${currentPage === 1 ? 'disabled style="opacity:0.4;cursor:default;"' : ''}>‹</button>`;

        for (let i = 1; i <= totalPages; i++) {
            html += `<button type="button" class="${i === currentPage ? 'active' : ''}" data-page="${i}">${i}</button>`;
        }

        html += `<button type="button" id="btnNextOrder" aria-label="Selanjutnya" ${currentPage === totalPages ? 'disabled style="opacity:0.4;cursor:default;"' : ''}>›</button>`;
        paginationContainer.innerHTML = html;

        const prev = document.getElementById('btnPrevOrder');
        if (prev && currentPage > 1) {
            prev.onclick = () => { currentPage--; renderTable(); };
        }

        const next = document.getElementById('btnNextOrder');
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

    function openDetailModal(order) {
        currentOrderId = order.id;
        const code = order.order_code || order.order_number || order.id;
        const formattedCode = String(code).startsWith('#') ? code : '#' + code;

        document.getElementById('adminModalOrderId').textContent = formattedCode;
        document.getElementById('adminModalCustomer').textContent = order.customer_name || (order.user ? order.user.name : '-');
        document.getElementById('adminModalDate').textContent = order.created_at ? new Date(order.created_at).toLocaleDateString('id-ID', {
            year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit'
        }) : '-';
        document.getElementById('adminModalPayment').textContent = order.payment_method || '-';
        document.getElementById('adminModalTotal').textContent = formatRupiah(order.grand_total || order.total_price || 0);

        const currentStatus = order.order_status || order.status || 'Menunggu Pembayaran';
        const select = document.getElementById('adminOrderStatusSelect');
        if (select) {
            let matched = false;
            for (let i = 0; i < select.options.length; i++) {
                if (select.options[i].value.toLowerCase() === currentStatus.toLowerCase() ||
                    select.options[i].text.toLowerCase().includes(currentStatus.toLowerCase())) {
                    select.selectedIndex = i;
                    matched = true;
                    break;
                }
            }
            if (!matched) select.value = 'Menunggu Pembayaran';
        }

        const itemsContainer = document.getElementById('adminModalItems');
        if (itemsContainer) {
            itemsContainer.innerHTML = (order.items || []).map(i => {
                const pName = i.product_name || (i.product ? i.product.name : 'Produk');
                const qty = i.qty || i.quantity || 1;
                const price = i.price || (i.product ? i.product.price : 0);
                const subtotal = i.subtotal || (price * qty);
                return `<div class="summary-row" style="padding:6px 0;border-bottom:1px dashed #e2e8f0;"><span>${escapeHtml(pName)} x${qty}</span><strong>${formatRupiah(subtotal)}</strong></div>`;
            }).join('');
        }

        modal.classList.add('is-open');
    }

    const btnSaveStatus = document.getElementById('btnAdminSaveOrderStatus');
    if (btnSaveStatus) {
        btnSaveStatus.addEventListener('click', async () => {
            if (!currentOrderId) return;
            const selectEl = document.getElementById('adminOrderStatusSelect');
            let newStatus = selectEl.value;
            // Normalize status string if it has description in parens
            if (newStatus.includes('(')) {
                newStatus = newStatus.split('(')[0].trim();
            }

            btnSaveStatus.disabled = true;
            btnSaveStatus.textContent = 'Menyimpan...';

            try {
                await window.apiFetch(`/admin/orders/${currentOrderId}/status`, {
                    method: 'PUT',
                    body: JSON.stringify({ order_status: newStatus })
                });
                notify('Status pesanan berhasil diperbarui!');
                closeModal();
                await loadOrders();
            } catch(e) {
                notify('Gagal mengubah status: ' + (e.message || 'Terjadi kesalahan'), 'error');
            } finally {
                btnSaveStatus.disabled = false;
                btnSaveStatus.textContent = 'Simpan Status';
            }
        });
    }

    loadOrders();
});
</script>
<script src="{{ asset('js/admin.js') }}"></script>
@endsection
