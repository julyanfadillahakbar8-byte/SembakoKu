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

    <div class="filter-bar" style="background:#fff; padding:12px 18px; border-radius:12px; border:1px solid var(--border); display:flex; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:16px;">
      <div class="pill-tabs">
        <button type="button" class="pill-tab" data-period="day">Hari</button>
        <button type="button" class="pill-tab" data-period="week">Minggu</button>
        <button type="button" class="pill-tab active" data-period="month">Bulan</button>
        <button type="button" class="pill-tab" data-period="year">Tahun</button>
      </div>

      <div style="display:inline-flex; align-items:center; gap:8px; border-left:1px solid #e2e8f0; padding-left:12px; flex-wrap:wrap;">
        <label for="filterStartDate" style="font-size:0.82rem; font-weight:600; color:#64748b; white-space:nowrap;">Dari:</label>
        <input type="date" id="filterStartDate" title="Pilih tanggal mulai" style="padding:6px 10px; font-size:0.85rem; border:1px solid var(--border); border-radius:6px;">
        
        <label for="filterEndDate" style="font-size:0.82rem; font-weight:600; color:#64748b; white-space:nowrap;">Sampai:</label>
        <input type="date" id="filterEndDate" title="Pilih tanggal akhir" style="padding:6px 10px; font-size:0.85rem; border:1px solid var(--border); border-radius:6px;">
        
        <button type="button" class="btn btn--primary btn--sm" id="btnApplyDateFilter" style="padding:7px 14px; font-size:0.85rem; display:inline-flex; align-items:center; gap:4px;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
          Filter Tanggal
        </button>

        <button type="button" class="btn btn--ghost btn--sm" id="btnResetDateFilter" style="display:none; padding:7px 12px; font-size:0.85rem; border:1px solid #cbd5e1;" title="Hapus filter tanggal">
          Reset
        </button>
      </div>

      <button type="button" class="btn btn--primary btn--sm" id="btnDownloadReport" style="margin-left:auto; display:inline-flex; align-items:center; gap:6px; background:#16a34a; border-color:#16a34a; color:#fff; font-weight:600; padding:8px 16px; border-radius:8px; cursor:pointer;" title="Unduh laporan penjualan format PDF">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
        <span>Unduh Laporan (PDF)</span>
      </button>
    </div>

    <div style="margin-bottom:14px; display:flex; align-items:center; justify-content:space-between;">
      <span style="font-size:0.85rem; color:#64748b;">
        Menampilkan data periode: <strong id="reportPeriodBadge" style="color:#166534; background:#dcfce7; border:1px solid #86efac; padding:3px 10px; border-radius:6px; font-size:0.82rem;">Memuat...</strong>
      </span>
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
        const startDateInput = document.getElementById('filterStartDate');
        const endDateInput = document.getElementById('filterEndDate');
        const btnApplyDate = document.getElementById('btnApplyDateFilter');
        const btnResetDate = document.getElementById('btnResetDateFilter');
        const periodBadge = document.getElementById('reportPeriodBadge');
        const btnDownload = document.getElementById('btnDownloadReport');

        let currentFilter = {
            period: 'month',
            startDate: '',
            endDate: ''
        };

        function getQueryParams() {
            const params = new URLSearchParams();
            if (currentFilter.startDate && currentFilter.endDate) {
                params.append('start_date', currentFilter.startDate);
                params.append('end_date', currentFilter.endDate);
            } else if (currentFilter.startDate) {
                params.append('start_date', currentFilter.startDate);
            } else if (currentFilter.endDate) {
                params.append('end_date', currentFilter.endDate);
            } else {
                params.append('period', currentFilter.period || 'month');
            }
            return params;
        }

        async function loadReport() {
            try {
                const params = getQueryParams();
                const res = await window.apiFetch('/admin/reports?' + params.toString());
                const data = res.data;

                // Update Period Badge
                if (periodBadge) {
                    periodBadge.textContent = data.period_label || 'Semua Periode';
                }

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
                if (typeof showToast === 'function') {
                    showToast('Gagal memuat data laporan penjualan', 'error');
                }
            }
        }

        // 1. Tab Periode Click (Hari / Minggu / Bulan / Tahun)
        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');

                // Clear custom date inputs
                if (startDateInput) startDateInput.value = '';
                if (endDateInput) endDateInput.value = '';
                if (btnResetDate) btnResetDate.style.display = 'none';

                const p = tab.getAttribute('data-period') || 'month';
                currentFilter = {
                    period: p,
                    startDate: '',
                    endDate: ''
                };
                loadReport();
            });
        });

        // 2. Filter Tanggal Custom Click
        if (btnApplyDate) {
            btnApplyDate.addEventListener('click', () => {
                const start = startDateInput ? startDateInput.value : '';
                const end = endDateInput ? endDateInput.value : '';

                if (!start && !end) {
                    if (typeof showToast === 'function') {
                        showToast('Pilih minimal satu tanggal filter.', 'warning');
                    } else {
                        alert('Pilih minimal satu tanggal filter.');
                    }
                    return;
                }

                if (start && end && start > end) {
                    if (typeof showToast === 'function') {
                        showToast('Tanggal mulai tidak boleh lebih besar dari tanggal akhir.', 'error');
                    } else {
                        alert('Tanggal mulai tidak boleh lebih besar dari tanggal akhir.');
                    }
                    return;
                }

                // Deactivate pill tabs
                tabs.forEach(t => t.classList.remove('active'));
                if (btnResetDate) btnResetDate.style.display = 'inline-flex';

                currentFilter = {
                    period: 'custom',
                    startDate: start,
                    endDate: end
                };
                loadReport();
            });
        }

        // 3. Reset Filter Tanggal
        if (btnResetDate) {
            btnResetDate.addEventListener('click', () => {
                if (startDateInput) startDateInput.value = '';
                if (endDateInput) endDateInput.value = '';
                btnResetDate.style.display = 'none';

                // Default back to "Bulan"
                tabs.forEach(t => {
                    if (t.getAttribute('data-period') === 'month') t.classList.add('active');
                    else t.classList.remove('active');
                });

                currentFilter = {
                    period: 'month',
                    startDate: '',
                    endDate: ''
                };
                loadReport();
            });
        }

        // 4. Unduh Laporan PDF
        if (btnDownload) {
            btnDownload.addEventListener('click', async () => {
                const origHtml = btnDownload.innerHTML;
                btnDownload.disabled = true;
                btnDownload.innerHTML = `
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="animation:spin 1s linear infinite;">
                        <circle cx="12" cy="12" r="10" stroke-opacity="0.25"></circle>
                        <path d="M12 2a10 10 0 0 1 10 10"></path>
                    </svg>
                    <span>Memproses PDF...</span>
                `;

                try {
                    const token = localStorage.getItem('sembakoku_token');
                    const params = getQueryParams();

                    const response = await fetch('/api/admin/reports/export?' + params.toString(), {
                        headers: {
                            'Authorization': 'Bearer ' + token,
                            'Accept': 'application/pdf'
                        }
                    });

                    if (!response.ok) {
                        throw new Error('Gagal menghasilkan file PDF laporan penjualan.');
                    }

                    const blob = await response.blob();
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;

                    // Extract filename from Content-Disposition header if available
                    const disposition = response.headers.get('content-disposition') || '';
                    let filename = '';
                    if (disposition && disposition.indexOf('filename=') !== -1) {
                        const matches = /filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/.exec(disposition);
                        if (matches != null && matches[1]) {
                            filename = matches[1].replace(/['"]/g, '');
                        }
                    }
                    if (!filename) {
                        const dateSlug = new Date().toISOString().slice(0, 10);
                        filename = `laporan-penjualan-sembakoku-${currentFilter.period}-${dateSlug}.pdf`;
                    }

                    a.download = filename;
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                    window.URL.revokeObjectURL(url);

                    if (typeof showToast === 'function') {
                        showToast('Laporan penjualan PDF berhasil diunduh!');
                    }
                } catch(err) {
                    console.error('Download error:', err);
                    if (typeof showToast === 'function') {
                        showToast(err.message || 'Gagal mengunduh laporan PDF', 'error');
                    } else {
                        alert(err.message || 'Gagal mengunduh laporan PDF');
                    }
                } finally {
                    btnDownload.disabled = false;
                    btnDownload.innerHTML = origHtml;
                }
            });
        }

        // Initial Load
        loadReport();
    });
  </script>
@endsection
