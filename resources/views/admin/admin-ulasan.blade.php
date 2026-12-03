@extends('layouts.app')

@section('title', 'Kelola Ulasan — Admin SembakoKu')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Ulasan — Admin SembakoKu</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/global.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<style>
  /* Pastikan admin grid dan main terikat batas layar (tidak overflow/terpotong di luar viewport) */
  .admin-shell {
    display: grid !important;
    grid-template-columns: 260px minmax(0, 1fr) !important;
    width: 100% !important;
    max-width: 100vw !important;
    box-sizing: border-box !important;
  }

  .admin-main {
    min-width: 0 !important;
    width: 100% !important;
    max-width: 100% !important;
    padding: 24px 28px 60px !important;
    box-sizing: border-box !important;
  }

  /* Kontainer Tabel dengan Scrollbar Halus & Responsif */
  .data-table-wrap {
    background: #ffffff;
    border: 1px solid var(--border, #e2e8f0);
    border-radius: var(--radius-md, 12px);
    width: 100%;
    max-width: 100%;
    overflow-x: auto !important;
    -webkit-overflow-scrolling: touch;
    box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    box-sizing: border-box;
    scrollbar-width: thin;
    scrollbar-color: #94a3b8 #f1f5f9;
  }

  .data-table-wrap::-webkit-scrollbar {
    height: 8px;
  }
  .data-table-wrap::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 4px;
  }
  .data-table-wrap::-webkit-scrollbar-thumb {
    background: #94a3b8;
    border-radius: 4px;
  }
  .data-table-wrap::-webkit-scrollbar-thumb:hover {
    background: #64748b;
  }

  /* Tabel Review */
  .data-table--reviews {
    width: 100%;
    min-width: 880px; /* Pas di layar laptop (1280px / 1366px) secara penuh tanpa terpotong */
    border-collapse: collapse;
    table-layout: auto;
  }

  .data-table--reviews th,
  .data-table--reviews td {
    padding: 12px 10px; /* Padding proporsional & hemat ruang */
    vertical-align: top !important; /* Menjaga semua baris sejajar rapi di atas */
    border-bottom: 1px solid #f1f5f9;
    box-sizing: border-box;
  }

  .data-table--reviews th {
    background: #f8fafc;
    color: #475569;
    font-size: 0.74rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    border-bottom: 2px solid #e2e8f0;
    white-space: nowrap;
  }

  .data-table--reviews tr:hover td {
    background: #fafcfb;
  }

  /* Definisikan Lebar dan Alignment Kolom */
  .data-table--reviews .col-pelanggan {
    width: 16%;
    min-width: 140px;
  }

  .data-table--reviews .col-produk {
    width: 15%;
    min-width: 130px;
  }

  .data-table--reviews .col-rating {
    width: 125px;
    min-width: 120px;
    white-space: nowrap;
  }

  .data-table--reviews .col-ulasan {
    min-width: 240px;
    width: auto;
  }

  .data-table--reviews .col-tanggal {
    width: 105px;
    min-width: 95px;
    white-space: nowrap;
  }

  .data-table--reviews .col-status {
    width: 95px;
    min-width: 90px;
    text-align: center;
    white-space: nowrap;
  }

  .data-table--reviews .col-aksi {
    width: 80px;
    min-width: 75px;
    text-align: center;
    white-space: nowrap;
  }

  /* Kolom Pelanggan */
  .review-user-cell {
    display: flex;
    align-items: flex-start;
    gap: 8px;
  }

  .review-user-avatar {
    width: 32px;
    height: 32px;
    min-width: 32px;
    border-radius: 50%;
    background: #ecfdf5;
    color: #15803d;
    font-weight: 700;
    font-size: 0.78rem;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #bbf7d0;
    flex-shrink: 0;
  }

  .review-user-info {
    min-width: 0;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 2px;
  }

  .review-user-name {
    font-weight: 700;
    color: #0f172a;
    font-size: 0.84rem;
    line-height: 1.3;
    word-break: break-word;
  }

  .review-order-code {
    font-size: 0.70rem;
    color: #64748b;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    background: #f1f5f9;
    padding: 1px 5px;
    border-radius: 4px;
    display: inline-block;
    width: fit-content;
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  /* Kolom Produk */
  .review-product-name {
    font-weight: 600;
    color: #1e293b;
    font-size: 0.84rem;
    line-height: 1.35;
    word-break: break-word;
  }

  .review-product-variation {
    font-size: 0.72rem;
    color: #64748b;
    margin-top: 2px;
  }

  /* Kolom Rating */
  .review-rating-wrap {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    white-space: nowrap;
  }

  .review-stars {
    display: inline-flex;
    align-items: center;
    gap: 1px;
    flex-shrink: 0;
  }

  .review-rating-num {
    font-size: 0.76rem;
    font-weight: 700;
    color: #b45309;
    background: #fef3c7;
    border: 1px solid #fde68a;
    padding: 1px 5px;
    border-radius: 5px;
    line-height: 1.2;
    display: inline-block;
    flex-shrink: 0;
  }

  /* Kolom Ulasan / Komentar */
  .review-comment-wrap {
    display: flex;
    flex-direction: column;
    gap: 6px;
    width: 100%;
  }

  .review-comment-text {
    font-size: 0.84rem;
    color: #1e293b;
    line-height: 1.5;
    word-break: break-word;
    overflow-wrap: anywhere;
    white-space: pre-wrap;
  }

  .review-tags-list {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
    margin-top: 2px;
  }

  .review-tag-chip {
    font-size: 0.68rem;
    background: #f8fafc;
    color: #475569;
    padding: 1px 6px;
    border-radius: 4px;
    border: 1px solid #e2e8f0;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 3px;
  }

  .review-media-strip {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 2px;
    flex-wrap: wrap;
  }

  .review-media-photo {
    width: 40px;
    height: 40px;
    border-radius: 6px;
    object-fit: cover;
    border: 1px solid #cbd5e1;
    transition: transform .15s ease, box-shadow .15s ease;
    display: block;
    cursor: pointer;
  }

  .review-media-photo:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 8px rgba(0,0,0,0.12);
  }

  .review-video-btn {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 0.72rem;
    font-weight: 600;
    color: #0369a1;
    background: #f0f9ff;
    border: 1px solid #bae6fd;
    padding: 4px 8px;
    border-radius: 5px;
    cursor: pointer;
    transition: all .15s ease;
  }

  .review-video-btn:hover {
    background: #e0f2fe;
    border-color: #7dd3fc;
  }

  /* Kotak Balasan Resmi Toko */
  .review-reply-card {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-left: 3px solid #16a34a;
    border-radius: 0 6px 6px 0;
    padding: 8px 10px;
    margin-top: 3px;
  }

  .review-reply-header {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.72rem;
    font-weight: 700;
    color: #15803d;
    margin-bottom: 3px;
    text-transform: uppercase;
    letter-spacing: 0.03em;
  }

  .review-reply-body {
    font-size: 0.80rem;
    color: #166534;
    line-height: 1.4;
    word-break: break-word;
    overflow-wrap: anywhere;
    white-space: pre-wrap;
  }

  /* Tanggal & Waktu */
  .review-date-wrap {
    display: flex;
    flex-direction: column;
    gap: 2px;
    white-space: nowrap;
  }

  .review-date-day {
    font-size: 0.80rem;
    font-weight: 600;
    color: #334155;
    line-height: 1.25;
  }

  .review-date-time {
    font-size: 0.70rem;
    color: #64748b;
    line-height: 1.2;
  }

  /* Status Badge */
  .review-status-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 3px;
    font-size: 0.72rem;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 999px;
    white-space: nowrap;
    line-height: 1.2;
  }

  .review-status-replied {
    background: #ecfdf5;
    color: #15803d;
    border: 1px solid #bbf7d0;
  }

  .review-status-pending {
    background: #fffbeb;
    color: #b45309;
    border: 1px solid #fde68a;
  }

  /* Tombol Aksi */
  .review-actions-wrap {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
    white-space: nowrap;
  }

  .review-action-btn {
    width: 28px;
    height: 28px;
    min-width: 28px;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
    background: #fff;
    color: #475569;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all .15s ease;
    padding: 0;
  }

  .review-action-btn:hover {
    background: #f8fafc;
    border-color: #94a3b8;
    color: #0f172a;
  }

  .review-action-btn.btn-reply:hover {
    color: #0284c7;
    border-color: #38bdf8;
    background: #f0f9ff;
  }

  .review-action-btn.btn-delete:hover {
    color: #dc2626;
    border-color: #f87171;
    background: #fef2f2;
  }
</style>
</head>
<body class="admin-body">

<div class="admin-shell">
  <aside class="admin-sidebar">
    <a href="{{ url('/admin-dashboard') }}" class="logo"><img src="{{ asset('images/logo-white.png') }}" alt="SembakoKu" class="logo-img" style="height:36px;"></a>
    <nav class="admin-nav">
      <a href="{{ url('/admin-dashboard') }}"> Dashboard</a>
      <a href="{{ url('/admin-produk') }}"> Produk</a>
      <a href="{{ url('/admin-ulasan') }}" class="active"> Kelola Ulasan</a>
      <a href="{{ url('/admin-stok') }}"> Stok</a>
      <a href="{{ url('/admin-pesanan') }}"> Pesanan</a>
      <a href="{{ url('/admin-pelanggan') }}"> Pelanggan</a>
      <a href="{{ url('/admin-laporan') }}"> Laporan Penjualan</a>
      <a href="{{ url('/login') }}" class="logout"> Logout</a>
    </nav>
  </aside>

  <main class="admin-main">
    <div class="admin-topbar">
      <div><h1>Kelola Ulasan</h1><p>Pantau dan kelola ulasan produk dari pelanggan.</p></div>
      <div class="admin-profile-chip"><div class="avatar">AD</div><div><div class="name">Admin Toko</div><div class="role">Administrator</div></div></div>
    </div>

    <div class="form-toolbar">
      <div class="search-box">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" id="searchInput" placeholder="Cari ulasan, pelanggan, atau produk...">
      </div>
      <div class="filter-bar" style="margin-bottom:0;">
        <select id="ratingFilter">
          <option value="all">Semua Rating</option>
          <option value="5">⭐⭐⭐⭐⭐ (5 Bintang)</option>
          <option value="4">⭐⭐⭐⭐ (4 Bintang)</option>
          <option value="3">⭐⭐⭐ (3 Bintang & Kebawah)</option>
        </select>
        <select id="statusFilter">
          <option value="all">Semua Status</option>
          <option value="replied">Sudah Dibalas</option>
          <option value="pending">Menunggu Balasan</option>
        </select>
      </div>
    </div>

    <div class="data-table-wrap">
      <table class="data-table data-table--reviews" data-custom-engine="true">
        <thead>
          <tr>
            <th class="col-pelanggan">Pelanggan</th>
            <th class="col-produk">Produk</th>
            <th class="col-rating">Rating</th>
            <th class="col-ulasan">Ulasan</th>
            <th class="col-tanggal">Tanggal</th>
            <th class="col-status">Status</th>
            <th class="col-aksi">Aksi</th>
          </tr>
        </thead>
        <tbody id="tableBody">
          <tr><td colspan="7" style="text-align:center;padding:32px;color:#64748b;">Memuat data ulasan...</td></tr>
        </tbody>
      </table>
    </div>

    <div class="pagination" id="paginationContainer" style="display:none;">
      <!-- Generated by JS -->
    </div>
  </main>
</div>

<!-- MODAL BALAS ULASAN (ADMIN) -->
<div class="modal-overlay" id="adminReplyModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(15,23,42,0.6);backdrop-filter:blur(3px);z-index:99999;align-items:center;justify-content:center;padding:16px;">
  <div class="modal-box" style="background:#fff;border-radius:16px;max-width:520px;width:100%;padding:24px;box-shadow:0 20px 40px rgba(0,0,0,0.2);position:relative;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;padding-bottom:12px;border-bottom:1px solid #f1f5f9;">
      <h3 style="margin:0;font-size:1.15rem;font-weight:700;color:#0f172a;">Tanggapi Ulasan Pelanggan</h3>
      <button type="button" id="adminCloseReplyModal" style="background:none;border:none;cursor:pointer;color:#64748b;font-size:1.3rem;padding:4px;">&times;</button>
    </div>
    <div id="adminReplyReviewDetail" style="background:#f8fafc;padding:12px 14px;border-radius:10px;margin-bottom:16px;border:1px solid #e2e8f0;font-size:0.85rem;color:#334155;line-height:1.45;">
    </div>
    <div style="margin-bottom:18px;">
      <label for="adminReplyText" style="display:block;font-size:0.85rem;font-weight:600;color:#1e293b;margin-bottom:6px;">Balasan Resmi Toko:</label>
      <textarea id="adminReplyText" rows="4" style="width:100%;border:1px solid #cbd5e1;border-radius:8px;padding:10px;font-family:inherit;font-size:0.88rem;resize:vertical;" placeholder="Tuliskan balasan terima kasih atau solusi untuk pelanggan..."></textarea>
    </div>
    <div style="display:flex;justify-content:flex-end;gap:10px;">
      <button type="button" class="btn btn--outline" id="adminCancelReply">Batal</button>
      <button type="button" class="btn btn--primary" id="adminSubmitReply" style="font-weight:700;">Simpan Balasan</button>
    </div>
  </div>
</div>

<!-- MODAL PEMUTAR VIDEO REVIEW (ADMIN) -->
<div class="modal-overlay" id="adminVideoModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.85);backdrop-filter:blur(4px);z-index:99999;align-items:center;justify-content:center;">
  <div class="modal-box" style="background:#0f172a;color:#fff;border-radius:16px;padding:16px;width:90%;max-width:580px;position:relative;box-shadow:0 20px 40px rgba(0,0,0,0.5);">
    <button type="button" id="adminCloseVideo" style="position:absolute;top:-12px;right:-12px;width:34px;height:34px;border-radius:50%;background:#ffffff;border:none;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 4px 12px rgba(0,0,0,0.3);z-index:10;">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#222" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
    </button>
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
      <span style="font-size:0.72rem;font-weight:700;text-transform:uppercase;background:#ea580c;color:#fff;padding:3px 8px;border-radius:4px;">Video Ulasan</span>
      <span id="adminVideoTitle" style="font-size:0.9rem;font-weight:600;color:#e2e8f0;">Pratinjau Video Pelanggan</span>
    </div>
    <video id="adminVideoPlayer" controls autoplay playsinline style="width:100%;max-height:65vh;border-radius:10px;background:#000;outline:none;display:block;"></video>
  </div>
</div>

<script src="{{ asset('js/admin.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const tableBody = document.getElementById('tableBody');
  const searchInput = document.getElementById('searchInput');
  const ratingFilter = document.getElementById('ratingFilter');
  const statusFilter = document.getElementById('statusFilter');
  const paginationContainer = document.getElementById('paginationContainer');

  const videoModal = document.getElementById('adminVideoModal');
  const videoPlayer = document.getElementById('adminVideoPlayer');
  const videoTitle = document.getElementById('adminVideoTitle');
  const closeVideoBtn = document.getElementById('adminCloseVideo');

  const replyModal = document.getElementById('adminReplyModal');
  const replyReviewDetail = document.getElementById('adminReplyReviewDetail');
  const replyTextarea = document.getElementById('adminReplyText');
  const submitReplyBtn = document.getElementById('adminSubmitReply');
  const cancelReplyBtn = document.getElementById('adminCancelReply');
  const closeReplyBtn = document.getElementById('adminCloseReplyModal');

  let currentReplyReviewId = null;
  let reviewsCache = [];
  let currentPage = 1;

  function escapeHtml(text) {
    if (!text && text !== 0) return '';
    return String(text)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function renderStars(rating) {
    let html = '';
    const r = Math.min(5, Math.max(0, parseInt(rating, 10) || 0));
    for (let i = 1; i <= 5; i++) {
      const fill = i <= r ? '#F59E0B' : '#E2E8F0';
      const stroke = i <= r ? '#D97706' : '#CBD5E1';
      html += `<svg width="13" height="13" viewBox="0 0 24 24" fill="${fill}" stroke="${stroke}" stroke-width="1.5" style="vertical-align:middle; flex-shrink:0;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>`;
    }
    return html;
  }

  function getInitials(name) {
    if (!name) return 'U';
    const parts = name.trim().split(/\s+/);
    if (parts.length >= 2) return (parts[0][0] + parts[1][0]).toUpperCase();
    return name.substring(0, 2).toUpperCase();
  }

  function formatReviewDate(dateStr, rawCreatedAt) {
    const target = rawCreatedAt || dateStr;
    if (!target) return { day: '-', time: '' };
    try {
      const d = new Date(target);
      if (!isNaN(d.getTime())) {
        const day = d.toLocaleDateString('id-ID', {
          year: 'numeric',
          month: 'short',
          day: 'numeric'
        });
        const hours = String(d.getHours()).padStart(2, '0');
        const minutes = String(d.getMinutes()).padStart(2, '0');
        return { day, time: `${hours}:${minutes} WIB` };
      }
    } catch (e) {}

    if (typeof dateStr === 'string' && dateStr.trim()) {
      const parts = dateStr.trim().split(' ');
      if (parts.length >= 2) {
        return { day: parts[0], time: parts[1].substring(0, 5) + ' WIB' };
      }
      return { day: dateStr, time: '' };
    }

    return { day: '-', time: '' };
  }

  async function loadReviews(page = 1) {
    if (!tableBody) return;
    currentPage = page;
    tableBody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:32px;color:#64748b;">Memuat data ulasan...</td></tr>';

    const search = searchInput ? searchInput.value.trim() : '';
    const rating = ratingFilter ? ratingFilter.value : 'all';
    const status = statusFilter ? statusFilter.value : 'all';

    try {
      const res = await window.apiFetch(`/admin/reviews?page=${currentPage}&search=${encodeURIComponent(search)}&rating=${encodeURIComponent(rating)}&status=${encodeURIComponent(status)}`);
      const paginator = res.data || {};
      const data = paginator.data || (Array.isArray(paginator) ? paginator : []);
      reviewsCache = data;

      if (!data || data.length === 0) {
        tableBody.innerHTML = `
          <tr>
            <td colspan="7" style="text-align:center;padding:48px 20px;color:#64748b;">
              <div style="font-size:2rem;margin-bottom:8px;">💬</div>
              <div style="font-weight:600;color:#334155;">Belum ada ulasan yang sesuai kriteria.</div>
              <div style="font-size:0.8rem;color:#94a3b8;margin-top:4px;">Coba gunakan kata kunci lain atau ubah filter di atas.</div>
            </td>
          </tr>
        `;
        renderPagination(0, 0);
        return;
      }

      tableBody.innerHTML = data.map(r => {
        const initials = getInitials(r.customer_name);
        const productName = r.product ? r.product.name : (r.order && r.order.items && r.order.items[0] ? r.order.items[0].product_name : 'Paket Sembako');
        const orderCode = r.order ? (r.order.order_code || ('#' + r.order.id)) : '-';
        
        // Tags badges
        let tagsHtml = '';
        if (r.tags && Array.isArray(r.tags) && r.tags.length > 0) {
          tagsHtml = `
            <div class="review-tags-list">
              ${r.tags.map(t => `<span class="review-tag-chip">🏷️ ${escapeHtml(t)}</span>`).join('')}
            </div>
          `;
        }

        // Media previews
        let mediaHtml = '';
        if (r.photo_url || r.video_url) {
          mediaHtml += '<div class="review-media-strip">';
          if (r.photo_url) {
            mediaHtml += `<a href="${r.photo_url}" target="_blank" title="Buka foto ulasan"><img src="${r.photo_url}" class="review-media-photo" alt="Foto ulasan"></a>`;
          }
          if (r.video_url) {
            mediaHtml += `
              <button type="button" class="review-video-btn" onclick="window.playAdminVideo('${escapeHtml(r.video_url)}', '${escapeHtml(r.customer_name)}')">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
                Lihat Video
              </button>
            `;
          }
          mediaHtml += '</div>';
        }

        // Status badge
        const statusBadge = r.admin_reply ? 
          '<span class="review-status-pill review-status-replied"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="margin-right:2px;"><polyline points="20 6 9 17 4 12"></polyline></svg>Dibalas</span>' : 
          '<span class="review-status-pill review-status-pending"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="margin-right:2px;"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>Menunggu</span>';

        const dateInfo = formatReviewDate(r.formatted_date, r.created_at);

        return `
          <tr class="review-row" data-rating="${r.rating}">
            <td class="col-pelanggan">
              <div class="review-user-cell">
                <div class="review-user-avatar">${initials}</div>
                <div class="review-user-info">
                  <div class="review-user-name">${escapeHtml(r.customer_name || 'Pelanggan')}</div>
                  <div class="review-order-code">${escapeHtml(orderCode)}</div>
                </div>
              </div>
            </td>
            <td class="col-produk">
              <div class="review-product-name">${escapeHtml(productName)}</div>
              ${r.variation ? `<div class="review-product-variation">${escapeHtml(r.variation)}</div>` : ''}
            </td>
            <td class="col-rating">
              <div class="review-rating-wrap">
                <div class="review-stars">
                  ${renderStars(r.rating)}
                </div>
                <span class="review-rating-num">${Number(r.rating).toFixed(1)}</span>
              </div>
            </td>
            <td class="col-ulasan">
              <div class="review-comment-wrap">
                <div class="review-comment-text">${escapeHtml(r.comment || 'Tidak ada teks ulasan.')}</div>
                ${tagsHtml}
                ${mediaHtml}
                ${r.admin_reply ? `
                  <div class="review-reply-card">
                    <div class="review-reply-header">
                      <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 10 4 15 9 20"></polyline><path d="M20 4v7a4 4 0 0 1-4 4H4"></path></svg>
                      Balasan Toko:
                    </div>
                    <div class="review-reply-body">${escapeHtml(r.admin_reply)}</div>
                  </div>
                ` : ''}
              </div>
            </td>
            <td class="col-tanggal">
              <div class="review-date-wrap">
                <span class="review-date-day">${escapeHtml(dateInfo.day)}</span>
                ${dateInfo.time ? `<span class="review-date-time">${escapeHtml(dateInfo.time)}</span>` : ''}
              </div>
            </td>
            <td class="col-status">
              ${statusBadge}
            </td>
            <td class="col-aksi">
              <div class="review-actions-wrap">
                <button type="button" class="review-action-btn btn-reply btn-admin-reply" data-id="${r.id}" title="${r.admin_reply ? 'Ubah Balasan' : 'Balas Ulasan'}">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                </button>
                <button type="button" class="review-action-btn btn-delete btn-admin-delete" data-id="${r.id}" title="Hapus Ulasan">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                </button>
              </div>
            </td>
          </tr>
        `;
      }).join('');

      // Render pagination
      const lastPage = paginator.last_page || 1;
      renderPagination(currentPage, lastPage);

      // Bind Reply Buttons
      document.querySelectorAll('.btn-admin-reply').forEach(btn => {
        btn.addEventListener('click', () => {
          const id = btn.getAttribute('data-id');
          openReplyModal(id);
        });
      });

      // Bind Delete Buttons
      document.querySelectorAll('.btn-admin-delete').forEach(btn => {
        btn.addEventListener('click', () => {
          const id = btn.getAttribute('data-id');
          handleDeleteReview(id);
        });
      });

    } catch(err) {
      tableBody.innerHTML = `<tr><td colspan="7" style="color:red;text-align:center;padding:24px;">Gagal memuat data ulasan: ${escapeHtml(err.message || 'Terjadi kesalahan')}</td></tr>`;
      renderPagination(0, 0);
    }
  }

  function renderPagination(currPage, lastPage) {
    if (!paginationContainer) return;
    if (!lastPage || lastPage <= 1) {
      paginationContainer.innerHTML = '';
      paginationContainer.style.display = 'none';
      return;
    }

    paginationContainer.style.display = 'flex';
    let html = '';
    html += `<button type="button" id="btnPrevReview" aria-label="Sebelumnya" ${currPage === 1 ? 'disabled style="opacity:0.4;cursor:default;"' : ''}>‹</button>`;

    for (let i = 1; i <= lastPage; i++) {
      html += `<button type="button" class="${i === currPage ? 'active' : ''}" data-page="${i}">${i}</button>`;
    }

    html += `<button type="button" id="btnNextReview" aria-label="Selanjutnya" ${currPage === lastPage ? 'disabled style="opacity:0.4;cursor:default;"' : ''}>›</button>`;
    paginationContainer.innerHTML = html;

    const prevBtn = document.getElementById('btnPrevReview');
    if (prevBtn && currPage > 1) {
      prevBtn.onclick = () => loadReviews(currPage - 1);
    }

    const nextBtn = document.getElementById('btnNextReview');
    if (nextBtn && currPage < lastPage) {
      nextBtn.onclick = () => loadReviews(currPage + 1);
    }

    paginationContainer.querySelectorAll('button[data-page]').forEach(btn => {
      btn.addEventListener('click', () => {
        const p = parseInt(btn.getAttribute('data-page'), 10);
        if (p && p !== currPage) {
          loadReviews(p);
        }
      });
    });
  }

  // Search & Filter listeners
  let searchTimer = null;
  if (searchInput) {
    searchInput.addEventListener('input', () => {
      clearTimeout(searchTimer);
      searchTimer = setTimeout(() => loadReviews(1), 350);
    });
  }
  if (ratingFilter) {
    ratingFilter.addEventListener('change', () => loadReviews(1));
  }
  if (statusFilter) {
    statusFilter.addEventListener('change', () => loadReviews(1));
  }

  // Video Modal Handlers
  window.playAdminVideo = function(src, name) {
    if (!videoModal || !videoPlayer) return;
    videoPlayer.src = src;
    if (videoTitle) videoTitle.textContent = 'Video Ulasan dari ' + (name || 'Pelanggan');
    videoModal.style.display = 'flex';
    videoPlayer.play().catch(() => {});
  };

  if (closeVideoBtn) {
    closeVideoBtn.addEventListener('click', function() {
      videoPlayer.pause();
      videoPlayer.removeAttribute('src');
      videoModal.style.display = 'none';
    });
  }

  if (videoModal) {
    videoModal.addEventListener('click', function(e) {
      if (e.target === videoModal) {
        videoPlayer.pause();
        videoPlayer.removeAttribute('src');
        videoModal.style.display = 'none';
      }
    });
  }

  // Reply Modal Handlers
  function openReplyModal(id) {
    const r = reviewsCache.find(x => x.id == id);
    if (!r || !replyModal) return;
    currentReplyReviewId = r.id;

    if (replyReviewDetail) {
      replyReviewDetail.innerHTML = `
        <div style="font-weight:700;color:#0f172a;margin-bottom:4px;">${escapeHtml(r.customer_name)} (${r.rating} Bintang ⭐)</div>
        <div style="color:#475569;font-style:italic;line-height:1.45;word-break:break-word;">"${escapeHtml(r.comment)}"</div>
      `;
    }

    if (replyTextarea) {
      replyTextarea.value = r.admin_reply || '';
      replyTextarea.focus();
    }

    replyModal.style.display = 'flex';
  }

  function closeReplyModal() {
    if (replyModal) replyModal.style.display = 'none';
    currentReplyReviewId = null;
  }

  if (closeReplyBtn) closeReplyBtn.addEventListener('click', closeReplyModal);
  if (cancelReplyBtn) cancelReplyBtn.addEventListener('click', closeReplyModal);
  if (replyModal) {
    replyModal.addEventListener('click', (e) => {
      if (e.target === replyModal) closeReplyModal();
    });
  }

  if (submitReplyBtn) {
    submitReplyBtn.addEventListener('click', async () => {
      if (!currentReplyReviewId) return;
      const text = replyTextarea ? replyTextarea.value.trim() : '';
      if (!text) {
        if (typeof showToast === 'function') showToast('Tuliskan balasan ulasan terlebih dahulu', 'error');
        return;
      }

      submitReplyBtn.disabled = true;
      submitReplyBtn.textContent = 'Menyimpan...';

      try {
        const res = await window.apiFetch(`/admin/reviews/${currentReplyReviewId}/reply`, {
          method: 'POST',
          body: JSON.stringify({ admin_reply: text })
        });

        if (res.status === 'success') {
          if (typeof showToast === 'function') showToast('Balasan ulasan berhasil disimpan!', 'success');
          closeReplyModal();
          loadReviews(currentPage);
        } else {
          throw new Error(res.message || 'Gagal menyimpan balasan');
        }
      } catch (err) {
        if (typeof showToast === 'function') showToast(err.message || 'Gagal menyimpan balasan', 'error');
      } finally {
        submitReplyBtn.disabled = false;
        submitReplyBtn.textContent = 'Simpan Balasan';
      }
    });
  }

  // Delete Review Handler
  async function handleDeleteReview(id) {
    if (!confirm('Apakah Anda yakin ingin menghapus ulasan ini? Tindakan ini tidak dapat dibatalkan.')) {
      return;
    }

    try {
      const res = await window.apiFetch(`/admin/reviews/${id}`, {
        method: 'DELETE'
      });

      if (res.status === 'success') {
        if (typeof showToast === 'function') showToast('Ulasan berhasil dihapus', 'success');
        loadReviews(currentPage);
      } else {
        throw new Error(res.message || 'Gagal menghapus ulasan');
      }
    } catch(err) {
      if (typeof showToast === 'function') showToast(err.message || 'Gagal menghapus ulasan', 'error');
    }
  }

  loadReviews(1);
});
</script>
</body>
</html>
@endsection
