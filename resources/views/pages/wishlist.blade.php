@extends('layouts.app')

@section('title', 'Wishlist Saya — SembakoKu')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/profil.css') }}">
  <link rel="stylesheet" href="{{ asset('css/produk.css') }}">
  <script>
    (function() {
      var token = localStorage.getItem('sembakoku_token');
      if (!token) {
        sessionStorage.setItem('redirect_after_login', '/wishlist');
        window.location.replace('{{ url("/login") }}?redirect=' + encodeURIComponent('/wishlist') + '&notice=' + encodeURIComponent('Silakan login terlebih dahulu untuk melihat produk favorit Anda.'));
      }
    })();
  </script>
  <style>
    .wishlist-card-thumb {
      position: relative;
      background: #f8fafc;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .wishlist-card-thumb img {
      width: 100%;
      aspect-ratio: 1/1;
      object-fit: contain;
      transition: transform 0.25s ease;
    }
    .wishlist-card-thumb:hover img {
      transform: scale(1.04);
    }
    .btn-remove-wishlist {
      position: absolute;
      top: 10px;
      right: 10px;
      width: 32px;
      height: 32px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.95);
      border: 1px solid #fee2e2;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #ef4444;
      cursor: pointer;
      z-index: 3;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
      transition: all 0.2s ease;
    }
    .btn-remove-wishlist:hover {
      background: #ef4444;
      color: #ffffff;
      transform: scale(1.1);
    }
    .fade-out-item {
      opacity: 0;
      transform: scale(0.9);
      transition: all 0.3s ease;
    }
    .wishlist-empty-wrap {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 60px 20px;
    }
    .wishlist-empty-wrap h3 {
      display: block !important;
      text-align: center !important;
      width: 100% !important;
      color: var(--dark-green) !important;
      font-size: 1.35rem !important;
      font-weight: 800 !important;
      margin: 0 0 10px 0 !important;
    }
    .wishlist-empty-wrap p {
      text-align: center !important;
      color: var(--text-gray) !important;
      font-size: 0.95rem !important;
      max-width: 480px !important;
      margin: 0 auto 24px auto !important;
      line-height: 1.6 !important;
    }
  </style>
@endsection

@section('content')
<div class="breadcrumb">
  <div class="container">
    <a href="{{ url('/') }}" data-i18n="breadcrumbHome">Beranda</a><span>/</span>
    <a href="{{ url('/profil') }}" data-i18n="breadcrumbAccount">Akun Saya</a><span>/</span>
    <span data-i18n="breadcrumbWishlist">Wishlist Saya</span>
  </div>
</div>

<section class="section section--tight">
  <div class="container">
    <div class="profile-layout">

      {{-- SIDEBAR NAVIGASI PROFIL --}}
      <aside class="profile-card">
        <div class="profile-avatar" id="sidebarAvatar"></div>
        <h3 id="sidebarName"></h3>
        <p id="sidebarEmail"></p>
        <nav class="profile-menu">
          <a href="{{ url('/profil') }}" data-i18n="profileAsideTitle">Profil Saya</a>
          <a href="{{ url('/wishlist') }}" class="active" data-i18n="profileAsideWishlist">Wishlist Saya</a>
          <a href="{{ url('/pengaturan-akun') }}" data-i18n="profileAsideSettings">Pengaturan Akun</a>
          <a href="{{ url('/login') }}" class="logout" data-i18n="profileAsideLogout" onclick="localStorage.removeItem('sembakoku_token');localStorage.removeItem('sembakoku_user');localStorage.removeItem('sembakoku_role');sessionStorage.clear();">Keluar</a>
        </nav>
      </aside>

      {{-- KONTEN UTAMA WISHLIST --}}
      <div style="display: flex; flex-direction: column; gap: 20px;">
        <div class="checkout-card" style="padding: 24px 28px;">

          {{-- Header Wishlist --}}
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; border-bottom: 1px solid #f1f5f9; padding-bottom: 16px; flex-wrap: wrap; gap: 12px;">
            <div>
              <h2 style="font-size: 1.35rem; font-weight: 800; color: var(--dark-green); margin: 0 0 4px;" data-i18n="wishlistTitle">
                Produk Favorit Saya
              </h2>
              <p id="wishlistSubtitle" style="font-size: 0.85rem; color: var(--text-gray); margin: 0;" data-i18n="wishlistSubtitle">
                Daftar kebutuhan sembako pilihan yang Anda simpan untuk dibeli nanti.
              </p>
            </div>
            <span id="wishlistCountTag" style="font-size: 0.8rem; font-weight: 700; color: #166534; background: #dcfce7; border: 1px solid #bbf7d0; padding: 4px 12px; border-radius: 999px;">
              Memuat...
            </span>
          </div>

          {{-- Loading State --}}
          <div id="wishlistLoading" style="text-align: center; padding: 50px 20px; color: var(--text-gray);">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="animation: spin 1s linear infinite; margin-bottom: 10px; color: var(--primary-green);">
              <circle cx="12" cy="12" r="10" stroke-opacity="0.25"></circle>
              <path d="M12 2a10 10 0 0 1 10 10" stroke-linecap="round"></path>
            </svg>
            <p style="font-size: 0.9rem;" data-i18n="wishlistLoading">Memuat daftar favorit Anda...</p>
            <style>@keyframes spin { 100% { transform: rotate(360deg); } }</style>
          </div>

          {{-- Product Grid --}}
          <div class="product-grid product-grid--3" id="wishlistGrid" style="display: none;"></div>

          {{-- Empty State --}}
          <div id="wishlistEmpty" class="wishlist-empty-wrap" style="display: none;">
            <div style="width: 76px; height: 76px; border-radius: 50%; background: #fef2f2; color: #ef4444; display: flex; align-items: center; justify-content: center; margin: 0 auto 18px;">
              <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
              </svg>
            </div>
            <h3 data-i18n="wishlistEmptyTitle">Wishlist Anda Masih Kosong</h3>
            <p data-i18n="wishlistEmptyDesc">
              Simpan produk sembako favorit Anda dengan menekan ikon hati pada kartu produk agar mudah dipesan kembali kapan saja.
            </p>
            <a href="{{ url('/produk') }}" class="btn btn--primary" style="padding: 11px 28px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center;" data-i18n="wishlistStartShopping">
              Mulai Belanja
            </a>
          </div>

          {{-- Pagination --}}
          <div id="wishlistPagination" style="margin-top: 26px; display: none; justify-content: center; gap: 6px;"></div>

        </div>
      </div>

    </div>
  </div>
</section>
@endsection

@section('scripts')
  <script src="{{ asset('js/wishlist.js') }}"></script>
@endsection
