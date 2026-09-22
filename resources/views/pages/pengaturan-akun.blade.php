@extends('layouts.app')

@section('title', 'Pengaturan Akun — SembakoKu')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/profil.css') }}">
  <style>
    .notif-item {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 16px;
      padding: 16px 0;
      border-bottom: 1px solid var(--border);
    }
    .notif-item:last-child {
      border-bottom: none;
      padding-bottom: 8px;
    }
    .notif-text h4 {
      font-size: 0.95rem;
      font-weight: 700;
      color: var(--text-dark);
      margin-bottom: 4px;
    }
    .notif-text p {
      font-size: 0.84rem;
      color: var(--text-gray);
      line-height: 1.4;
      margin: 0;
    }
    .switch {
      position: relative;
      display: inline-block;
      width: 44px;
      height: 24px;
      flex-shrink: 0;
      margin-top: 2px;
    }
    .switch input {
      opacity: 0;
      width: 0;
      height: 0;
    }
    .slider {
      position: absolute;
      cursor: pointer;
      top: 0; left: 0; right: 0; bottom: 0;
      background-color: #E2E8F0;
      transition: .25s ease;
      border-radius: 999px;
    }
    .slider:before {
      position: absolute;
      content: "";
      height: 18px;
      width: 18px;
      left: 3px;
      bottom: 3px;
      background-color: white;
      transition: .25s ease;
      border-radius: 50%;
      box-shadow: 0 1px 3px rgba(0,0,0,0.15);
    }
    input:checked + .slider {
      background-color: var(--primary-green);
    }
    input:checked + .slider:before {
      transform: translateX(20px);
    }
  </style>
@endsection

@section('content')
<div class="breadcrumb">
  <div class="container">
    <a href="{{ url('/') }}" data-i18n="breadcrumbHome">Beranda</a><span>/</span>
    <a href="{{ url('/profil') }}" data-i18n="breadcrumbAccount">Akun Saya</a><span>/</span>
    <span>Pengaturan Akun</span>
  </div>
</div>

<section class="section section--tight">
  <div class="container">
    <div class="profile-layout">

      <aside class="profile-card">
        <div class="profile-avatar" id="sidebarAvatar"></div>
        <h3 id="sidebarName"></h3>
        <p id="sidebarEmail"></p>
        <nav class="profile-menu">
          <a href="{{ url('/profil') }}" data-i18n="profileAsideTitle"> Profil Saya</a>
          <a href="{{ url('/pengaturan-akun') }}" class="active"> Pengaturan Akun</a>
          <a href="{{ url('/login') }}" class="logout" data-i18n="profileAsideLogout" onclick="localStorage.removeItem('sembakoku_role');"> Keluar</a>
        </nav>
      </aside>

      <div style="display: flex; flex-direction: column; gap: 24px;">

        <!-- 1. UBAH PASSWORD -->
        <div class="checkout-card">
          <h3 data-i18n="changePassTitle"> Ubah Password</h3>
          <form data-demo-form="Password berhasil diperbarui" data-demo-form-i18n="passSavedToast">
            <div class="form-grid">
              <div class="form-group full">
                <label data-i18n="currentPassLabel">Password Saat Ini</label>
                <input type="password" placeholder="••••••••" minlength="8" required data-i18n-placeholder="currentPassPlaceholder">
              </div>
              <div class="form-group">
                <label data-i18n="newPassLabel">Password Baru</label>
                <input type="password" placeholder="Minimal 8 karakter" minlength="8" required data-i18n-placeholder="newPassPlaceholder">
              </div>
              <div class="form-group">
                <label data-i18n="confirmPassLabel">Konfirmasi Password Baru</label>
                <input type="password" placeholder="Ulangi password baru" minlength="8" required data-i18n-placeholder="confirmPassPlaceholder">
              </div>
            </div>
            <button type="submit" class="btn btn--outline" data-i18n="btnUpdatePass">Update Password</button>
          </form>
        </div>

        <!-- 2. UBAH BAHASA -->
        <div class="checkout-card">
          <h3> Ubah Bahasa</h3>
          <p style="color: var(--text-gray); font-size: 0.9rem; margin-bottom: 18px;">
            Pilih bahasa utama yang ingin Anda gunakan dalam antarmuka aplikasi SembakoKu.
          </p>

          <form data-demo-form="Pengaturan bahasa berhasil disimpan">
            <div class="lang-switcher-grid" style="margin-bottom: 18px;">
              <div class="lang-btn" id="btnLangId" onclick="switchLanguage('id')">
                <span class="lang-flag"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg></span>
                <div class="lang-info">
                  <span class="lang-name">Bahasa Indonesia</span>
                  <span class="lang-desc">Bahasa Baku (ID)</span>
                </div>
                <span class="lang-check"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg></span>
              </div>

              <div class="lang-btn" id="btnLangEn" onclick="switchLanguage('en')">
                <span class="lang-flag"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg></span>
                <div class="lang-info">
                  <span class="lang-name">English</span>
                  <span class="lang-desc">English Language (EN)</span>
                </div>
                <span class="lang-check"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg></span>
              </div>
            </div>

            <select id="languageSelect" style="display:none;">
              <option value="id">Bahasa Indonesia (ID)</option>
              <option value="en">English (EN)</option>
            </select>

          </form>
        </div>

        <!-- 3. PENGATURAN NOTIFIKASI -->
        <div class="checkout-card">
          <h3> Pengaturan Notifikasi</h3>
          <p style="color: var(--text-gray); font-size: 0.9rem; margin-bottom: 14px;">
            Atur jenis pemberitahuan dan info pesanan yang ingin Anda terima.
          </p>

          <form data-demo-form="Pengaturan notifikasi berhasil diperbarui">
            <div class="notif-item">
              <div class="notif-text">
                <h4>Status Pesanan &amp; Pengiriman</h4>
                <p>Dapatkan pemberitahuan langsung saat pembayaran diterima, pesanan dikemas, dan kurir sedang menuju alamat Anda.</p>
              </div>
              <label class="switch">
                <input type="checkbox" checked>
                <span class="slider"></span>
              </label>
            </div>

            <div class="notif-item">
              <div class="notif-text">
                <h4>Promo &amp; Diskon Spesial</h4>
                <p>Info voucher cashback, harga khusus sembako bulanan, dan penawaran kilat (flash sale).</p>
              </div>
              <label class="switch">
                <input type="checkbox" checked>
                <span class="slider"></span>
              </label>
            </div>

            <div class="notif-item">
              <div class="notif-text">
                <h4>Pengingat Belanja Sembako</h4>
                <p>Pengingat belanja rutin sesuai kebutuhan pokok harian dan estimasi habisnya beras atau minyak Anda.</p>
              </div>
              <label class="switch">
                <input type="checkbox" checked>
                <span class="slider"></span>
              </label>
            </div>

            <div class="notif-item">
              <div class="notif-text">
                <h4>Notifikasi via WhatsApp &amp; Email</h4>
                <p>Kirimkan bukti transaksi, invoice digital, dan update nomor resi ke nomor WhatsApp dan email terdaftar.</p>
              </div>
              <label class="switch">
                <input type="checkbox" checked>
                <span class="slider"></span>
              </label>
            </div>

            <button type="submit" class="btn btn--primary" style="margin-top: 18px;">Simpan Preferensi Notifikasi</button>
          </form>
        </div>

      </div>
    </div>
  </div>
</section>
@endsection

@section('scripts')
<script>
  function updateLangBtnState(lang) {
    const btnId = document.getElementById('btnLangId');
    const btnEn = document.getElementById('btnLangEn');
    const select = document.getElementById('languageSelect');
    if (btnId && btnEn) {
      if (lang === 'en') {
        btnId.classList.remove('active');
        btnEn.classList.add('active');
      } else {
        btnEn.classList.remove('active');
        btnId.classList.add('active');
      }
    }
    if (select && select.value !== lang) {
      select.value = lang;
    }
  }

  function switchLanguage(lang) {
    const select = document.getElementById('languageSelect');
    if (select) {
      select.value = lang;
      select.dispatchEvent(new Event('change'));
    }
    updateLangBtnState(lang);
  }

  document.addEventListener('DOMContentLoaded', function () {
    const currentLang = localStorage.getItem('sembakoku_lang') || 'id';
    updateLangBtnState(currentLang);

    const select = document.getElementById('languageSelect');
    if (select) {
      select.addEventListener('change', function () {
        updateLangBtnState(select.value);
      });
    }
  });
</script>
@endsection
