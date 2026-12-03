@extends('layouts.app')

@section('title', 'Profil Saya — SembakoKu')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/profil.css') }}">
@endsection

@section('content')
<div class="breadcrumb"><div class="container"><a href="{{ url('/') }}" data-i18n="breadcrumbHome">Beranda</a><span>/</span><span data-i18n="breadcrumbAccount">Akun Saya</span></div></div>

<section class="section section--tight">
  <div class="container">
    <div class="profile-layout">

      <aside class="profile-card">
        <div class="profile-avatar" id="sidebarAvatar"></div>
        <h3 id="sidebarName"></h3>
        <p id="sidebarEmail"></p>
        <nav class="profile-menu">
          <a href="{{ url('/profil') }}" class="active" data-i18n="profileAsideTitle">Profil Saya</a>
          <a href="{{ url('/wishlist') }}" data-i18n="profileAsideWishlist">Wishlist Saya</a>
          <a href="{{ url('/pengaturan-akun') }}" data-i18n="profileAsideSettings">Pengaturan Akun</a>
          <a href="{{ url('/login') }}" class="logout" data-i18n="profileAsideLogout" onclick="localStorage.removeItem('sembakoku_token');localStorage.removeItem('sembakoku_user');localStorage.removeItem('sembakoku_role');sessionStorage.clear();">Keluar</a>
        </nav>
      </aside>

      <div>
        <div class="checkout-card">
          <h3 data-i18n="personalDataTitle"> Data Diri</h3>
          <form id="formProfilSaya">
            <div class="form-grid">
              <div class="form-group">
                <label data-i18n="fullNameLabel">Nama Lengkap</label>
                <input type="text" id="profileName" name="name" required placeholder="Nama Lengkap">
              </div>
              <div class="form-group">
                <label data-i18n="emailLabel">Email</label>
                <input type="email" id="profileEmail" name="email" required placeholder="nama@email.com">
              </div>
              <div class="form-group">
                <label data-i18n="phoneLabel">Nomor Telepon</label>
                <input type="tel" id="profilePhone" name="phone" placeholder="08xxxxxxxxxx">
              </div>
              <div class="form-group">
                <label data-i18n="birthDateLabel">Tanggal Lahir</label>
                <input type="date" id="profileBirthDate" name="birth_date">
              </div>
              <div class="form-group full">
                <label data-i18n="mainAddressLabel">Alamat Utama</label>
                <textarea id="profileAddress" name="address" rows="3" placeholder="Alamat utama..."></textarea>
              </div>
            </div>
            <button type="submit" id="btnSimpanProfil" class="btn btn--primary" data-i18n="btnSaveProfile">Simpan Perubahan</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@section('scripts')
  <script src="{{ asset('js/profil.js') }}"></script>
@endsection
