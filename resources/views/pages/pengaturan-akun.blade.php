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
    #formNotifikasi.notif-hydrating .slider,
    #formNotifikasi.notif-hydrating .slider:before {
      transition: none !important;
    }
    #formNotifikasi.notif-loading {
      opacity: 0.65;
      pointer-events: none;
    }
    .notif-actions-row {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 12px;
      margin-top: 18px;
    }
    .notif-history-header {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 14px;
    }
    .notif-history-title-wrap {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .notif-history-title-wrap h3 {
      margin: 0;
    }
    .notif-unread-pill {
      display: inline-flex;
      align-items: center;
      padding: 3px 10px;
      border-radius: 999px;
      font-size: 0.76rem;
      font-weight: 700;
      background: var(--light-green);
      color: var(--dark-green);
    }
    .notif-unread-pill.is-zero {
      background: #F1F5F9;
      color: var(--text-gray);
    }
    .notif-history-list {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    .notif-history-item {
      border: 1px solid var(--border);
      border-radius: var(--radius-md);
      padding: 14px 16px;
      background: #FFFFFF;
      transition: background 0.15s ease, border-color 0.15s ease;
    }
    .notif-history-item.is-unread {
      background: var(--soft-green);
      border-color: #BBF7D0;
      cursor: pointer;
    }
    .notif-history-meta {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      margin-bottom: 6px;
    }
    .notif-badges {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 6px;
    }
    .notif-badge {
      display: inline-flex;
      align-items: center;
      padding: 2px 9px;
      border-radius: 999px;
      font-size: 0.72rem;
      font-weight: 700;
    }
    .notif-badge--order { background: #DCFCE7; color: #166534; }
    .notif-badge--promo { background: #FEF3C7; color: #92400E; }
    .notif-badge--reminder { background: #DBEAFE; color: #1E40AF; }
    .notif-badge--wa_email { background: #EDE9FE; color: #5B21B6; }
    .notif-badge--channel { background: #F1F5F9; color: #475569; }
    .notif-badge--unread { background: #16A34A; color: #FFFFFF; }
    .notif-badge--read { background: #E2E8F0; color: #475569; }
    .notif-history-time {
      font-size: 0.76rem;
      color: var(--text-gray);
    }
    .notif-history-item h4 {
      font-size: 0.94rem;
      font-weight: 700;
      color: var(--text-dark);
      margin: 0 0 4px;
    }
    .notif-history-item p {
      font-size: 0.85rem;
      color: var(--text-gray);
      line-height: 1.45;
      margin: 0;
    }
    .notif-history-empty {
      text-align: center;
      padding: 28px 16px;
      border: 1px dashed var(--border);
      border-radius: var(--radius-md);
      color: var(--text-gray);
      font-size: 0.88rem;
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
          <a href="{{ url('/profil') }}" data-i18n="profileAsideTitle">Profil Saya</a>
          <a href="{{ url('/wishlist') }}" data-i18n="profileAsideWishlist">Wishlist Saya</a>
          <a href="{{ url('/pengaturan-akun') }}" class="active" data-i18n="profileAsideSettings">Pengaturan Akun</a>
          <a href="{{ url('/login') }}" class="logout" data-i18n="profileAsideLogout" onclick="localStorage.removeItem('sembakoku_token');localStorage.removeItem('sembakoku_user');localStorage.removeItem('sembakoku_role');sessionStorage.clear();">Keluar</a>
        </nav>
      </aside>

      <div style="display: flex; flex-direction: column; gap: 24px;">

        <!-- 1. UBAH PASSWORD -->
        <div class="checkout-card">
          <h3 data-i18n="changePassTitle"> Ubah Password</h3>
          <form id="formUbahPassword">
            <div class="form-grid">
              <div class="form-group full">
                <label data-i18n="currentPassLabel">Password Saat Ini</label>
                <input type="password" id="currentPassInput" name="current_password" placeholder="••••••••" minlength="8" required data-i18n-placeholder="currentPassPlaceholder">
              </div>
              <div class="form-group">
                <label data-i18n="newPassLabel">Password Baru</label>
                <input type="password" id="newPassInput" name="password" placeholder="Minimal 8 karakter" minlength="8" required data-i18n-placeholder="newPassPlaceholder">
              </div>
              <div class="form-group">
                <label data-i18n="confirmPassLabel">Konfirmasi Password Baru</label>
                <input type="password" id="confirmPassInput" name="password_confirmation" placeholder="Ulangi password baru" minlength="8" required data-i18n-placeholder="confirmPassPlaceholder">
              </div>
            </div>
            <button type="submit" id="btnSubmitPass" class="btn btn--outline" data-i18n="btnUpdatePass">Update Password</button>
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

          <form id="formNotifikasi" class="notif-hydrating">
            <div class="notif-item">
              <div class="notif-text">
                <h4>Status Pesanan &amp; Pengiriman</h4>
                <p>Dapatkan pemberitahuan langsung saat pembayaran diterima, pesanan dikemas, dan kurir sedang menuju alamat Anda.</p>
              </div>
              <label class="switch">
                <input type="checkbox" id="notifOrder" name="notif_order">
                <span class="slider"></span>
              </label>
            </div>

            <div class="notif-item">
              <div class="notif-text">
                <h4>Promo &amp; Diskon Spesial</h4>
                <p>Info voucher cashback, harga khusus sembako bulanan, dan penawaran kilat (flash sale).</p>
              </div>
              <label class="switch">
                <input type="checkbox" id="notifPromo" name="notif_promo">
                <span class="slider"></span>
              </label>
            </div>

            <div class="notif-item">
              <div class="notif-text">
                <h4>Pengingat Belanja Sembako</h4>
                <p>Pengingat belanja rutin sesuai kebutuhan pokok harian dan estimasi habisnya beras atau minyak Anda.</p>
              </div>
              <label class="switch">
                <input type="checkbox" id="notifReminder" name="notif_reminder">
                <span class="slider"></span>
              </label>
            </div>

            <div class="notif-item">
              <div class="notif-text">
                <h4>Notifikasi via WhatsApp &amp; Email</h4>
                <p>Kirimkan bukti transaksi, invoice digital, dan update nomor resi ke nomor WhatsApp dan email terdaftar.</p>
              </div>
              <label class="switch">
                <input type="checkbox" id="notifWaEmail" name="notif_wa_email">
                <span class="slider"></span>
              </label>
            </div>

            <div class="notif-actions-row">
              <button type="submit" id="btnSubmitNotif" class="btn btn--primary">Simpan Preferensi Notifikasi</button>
              <button type="button" id="btnTestNotif" class="btn btn--outline">Tes Notifikasi</button>
            </div>
          </form>
          <script>
            (function () {
              var form = document.getElementById('formNotifikasi');
              if (!form) return;
              try {
                var cached = JSON.parse(localStorage.getItem('sembakoku_user') || 'null');
                if (cached && typeof cached.notif_order !== 'undefined') {
                  var map = {
                    notifOrder: cached.notif_order,
                    notifPromo: cached.notif_promo,
                    notifReminder: cached.notif_reminder,
                    notifWaEmail: cached.notif_wa_email
                  };
                  Object.keys(map).forEach(function (id) {
                    var el = document.getElementById(id);
                    if (el && typeof map[id] !== 'undefined') {
                      el.checked = Boolean(map[id]);
                    }
                  });
                  requestAnimationFrame(function () {
                    requestAnimationFrame(function () {
                      form.classList.remove('notif-hydrating');
                    });
                  });
                  return;
                }
              } catch (e) {}
              form.classList.add('notif-loading');
            })();
          </script>
        </div>

        <!-- 4. RIWAYAT NOTIFIKASI -->
        <div class="checkout-card" id="notifHistoryCard">
          <div class="notif-history-header">
            <div class="notif-history-title-wrap">
              <h3>Riwayat Notifikasi</h3>
              <span id="notifUnreadBadge" class="notif-unread-pill is-zero">0 belum dibaca</span>
            </div>
            <button type="button" id="btnMarkAllRead" class="btn btn--outline btn--sm">Tandai Sudah Dibaca</button>
          </div>
          <p style="color: var(--text-gray); font-size: 0.88rem; margin-bottom: 14px;">
            Daftar notifikasi pesanan, promo, pengingat belanja, serta simulasi Email &amp; WhatsApp yang masuk ke akun Anda.
          </p>
          <div id="notifHistoryList" class="notif-history-list">
            <div class="notif-history-empty">Memuat riwayat notifikasi...</div>
          </div>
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

  document.addEventListener('DOMContentLoaded', async function () {
    const currentLang = localStorage.getItem('sembakoku_lang') || 'id';
    updateLangBtnState(currentLang);

    const select = document.getElementById('languageSelect');
    if (select) {
      select.addEventListener('change', function () {
        updateLangBtnState(select.value);
      });
    }

    // 1. Load User Profile & Notification Preferences
    const formNotif = document.getElementById('formNotifikasi');
    const notifOrder = document.getElementById('notifOrder');
    const notifPromo = document.getElementById('notifPromo');
    const notifReminder = document.getElementById('notifReminder');
    const notifWaEmail = document.getElementById('notifWaEmail');
    let notifDirty = false;

    if (formNotif) {
      formNotif.addEventListener('change', function () {
        notifDirty = true;
      });
    }

    function syncNotifCache(userData) {
      if (!userData) return;
      try {
        const existing = JSON.parse(localStorage.getItem('sembakoku_user') || '{}');
        localStorage.setItem('sembakoku_user', JSON.stringify({ ...existing, ...userData }));
      } catch (e) {}
    }

    function applyNotifState(userData) {
      if (!userData) return;
      if (notifOrder && typeof userData.notif_order !== 'undefined') notifOrder.checked = Boolean(userData.notif_order);
      if (notifPromo && typeof userData.notif_promo !== 'undefined') notifPromo.checked = Boolean(userData.notif_promo);
      if (notifReminder && typeof userData.notif_reminder !== 'undefined') notifReminder.checked = Boolean(userData.notif_reminder);
      if (notifWaEmail && typeof userData.notif_wa_email !== 'undefined') notifWaEmail.checked = Boolean(userData.notif_wa_email);
    }

    try {
      const res = await window.apiFetch('/profile');
      const user = res.data?.user || res.data;
      if (user) {
        if (!notifDirty) {
          if (formNotif) formNotif.classList.add('notif-hydrating');
          applyNotifState(user);
        }
        syncNotifCache(user);
        if (formNotif) {
          void formNotif.offsetWidth;
          formNotif.classList.remove('notif-hydrating', 'notif-loading');
        }
      }
    } catch(e) {
      if (formNotif) {
        formNotif.classList.remove('notif-hydrating', 'notif-loading');
      }
      if (e.status === 401) {
        window.location.href = '/login';
      }
    }

    // 2. Handle Ubah Password Submit
    const formPass = document.getElementById('formUbahPassword');
    const currentPassInput = document.getElementById('currentPassInput');
    const newPassInput = document.getElementById('newPassInput');
    const confirmPassInput = document.getElementById('confirmPassInput');
    const btnSubmitPass = document.getElementById('btnSubmitPass');

    if (formPass) {
      formPass.addEventListener('submit', async function(e) {
        e.preventDefault();

        const currentPass = currentPassInput ? currentPassInput.value : '';
        const newPass = newPassInput ? newPassInput.value : '';
        const confirmPass = confirmPassInput ? confirmPassInput.value : '';

        if (newPass.length < 8) {
          showToast('Kata sandi baru minimal 8 karakter', 'error');
          return;
        }

        if (newPass !== confirmPass) {
          showToast('Konfirmasi kata sandi baru tidak cocok', 'error');
          return;
        }

        const origText = btnSubmitPass ? btnSubmitPass.textContent : 'Update Password';
        if (btnSubmitPass) {
          btnSubmitPass.disabled = true;
          btnSubmitPass.textContent = 'Menyimpan...';
        }

        try {
          const res = await window.apiFetch('/profile', {
            method: 'PUT',
            body: JSON.stringify({
              current_password: currentPass,
              password: newPass,
              password_confirmation: confirmPass
            })
          });

          showToast('Password berhasil diperbarui!');
          formPass.reset();
        } catch(err) {
          let msg = err.message || 'Gagal memperbarui kata sandi.';
          if (err.errors) {
            const firstKey = Object.keys(err.errors)[0];
            if (Array.isArray(err.errors[firstKey]) && err.errors[firstKey][0]) {
              msg = err.errors[firstKey][0];
            }
          }
          showToast(msg, 'error');
        } finally {
          if (btnSubmitPass) {
            btnSubmitPass.disabled = false;
            btnSubmitPass.textContent = origText;
          }
        }
      });
    }

    // 3. Handle Pengaturan Notifikasi Submit
    const btnSubmitNotif = document.getElementById('btnSubmitNotif');

    if (formNotif) {
      formNotif.addEventListener('submit', async function(e) {
        e.preventDefault();

        const payload = {
          notif_order: notifOrder ? notifOrder.checked : true,
          notif_promo: notifPromo ? notifPromo.checked : true,
          notif_reminder: notifReminder ? notifReminder.checked : true,
          notif_wa_email: notifWaEmail ? notifWaEmail.checked : true,
        };

        const origText = btnSubmitNotif ? btnSubmitNotif.textContent : 'Simpan';
        if (btnSubmitNotif) {
          btnSubmitNotif.disabled = true;
          btnSubmitNotif.textContent = 'Menyimpan...';
        }

        try {
          const res = await window.apiFetch('/profile', {
            method: 'PUT',
            body: JSON.stringify(payload)
          });

          const updatedUser = res.data?.user || res.data;
          notifDirty = false;
          syncNotifCache(updatedUser || payload);
          showToast('Pengaturan notifikasi berhasil diperbarui!');
        } catch(err) {
          showToast(err.message || 'Gagal menyimpan preferensi notifikasi.', 'error');
        } finally {
          if (btnSubmitNotif) {
            btnSubmitNotif.disabled = false;
            btnSubmitNotif.textContent = origText;
          }
        }
      });
    }

    // 4. Riwayat Notifikasi, Tes Notifikasi & Tandai Sudah Dibaca
    const notifHistoryList = document.getElementById('notifHistoryList');
    const notifUnreadBadge = document.getElementById('notifUnreadBadge');
    const btnTestNotif = document.getElementById('btnTestNotif');
    const btnMarkAllRead = document.getElementById('btnMarkAllRead');

    const typeLabels = {
      order: 'Pesanan',
      promo: 'Promo',
      reminder: 'Pengingat',
      wa_email: 'Email & WA'
    };

    const channelLabels = {
      in_app: 'In-App',
      email: 'Email',
      whatsapp: 'WhatsApp (Simulasi)'
    };

    function escapeHtml(str) {
      return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    }

    function formatNotifTime(isoString) {
      if (!isoString) return '-';
      const date = new Date(isoString);
      if (isNaN(date.getTime())) return isoString;
      return date.toLocaleString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      });
    }

    function updateUnreadBadge(unreadCount) {
      const count = Number(unreadCount || 0);
      localStorage.setItem('sembakoku_notif_unread_count', String(count));
      const navBadge = document.getElementById('navNotifBadge');
      if (navBadge) {
        if (count > 0) {
          navBadge.textContent = count > 99 ? '99+' : String(count);
          navBadge.style.display = 'inline-flex';
        } else {
          navBadge.style.display = 'none';
        }
      }
      if (notifUnreadBadge) {
        notifUnreadBadge.textContent = count > 0 ? `${count} belum dibaca` : 'Semua sudah dibaca';
        notifUnreadBadge.classList.toggle('is-zero', count === 0);
      }
      if (btnMarkAllRead) {
        btnMarkAllRead.disabled = count === 0;
      }
    }

    function renderNotificationHistory(items, unreadCount) {
      updateUnreadBadge(unreadCount);
      if (!notifHistoryList) return;

      if (!Array.isArray(items) || items.length === 0) {
        notifHistoryList.innerHTML = '<div class="notif-history-empty">Belum ada riwayat notifikasi. Klik <strong>Tes Notifikasi</strong> atau lakukan checkout pesanan untuk melihat notifikasi masuk.</div>';
        return;
      }

      notifHistoryList.innerHTML = items.map(function(item) {
        const typeKey = item.type || 'order';
        const channelKey = item.channel || 'in_app';
        const typeLabel = typeLabels[typeKey] || typeKey;
        const channelLabel = channelLabels[channelKey] || channelKey;
        const isUnread = !item.is_read;

        return `
          <div class="notif-history-item ${isUnread ? 'is-unread' : ''}" data-notif-id="${item.id}" data-unread="${isUnread ? '1' : '0'}">
            <div class="notif-history-meta">
              <div class="notif-badges">
                <span class="notif-badge notif-badge--${escapeHtml(typeKey)}">${escapeHtml(typeLabel)}</span>
                <span class="notif-badge notif-badge--channel">${escapeHtml(channelLabel)}</span>
                <span class="notif-badge ${isUnread ? 'notif-badge--unread' : 'notif-badge--read'}">${isUnread ? 'Belum dibaca' : 'Dibaca'}</span>
              </div>
              <span class="notif-history-time">${escapeHtml(formatNotifTime(item.created_at))}</span>
            </div>
            <h4>${escapeHtml(item.title)}</h4>
            <p>${escapeHtml(item.message)}</p>
          </div>
        `;
      }).join('');
    }

    async function loadNotificationHistory() {
      if (!notifHistoryList) return;
      try {
        const res = await window.apiFetch('/notifications');
        const payload = res.data || {};
        renderNotificationHistory(payload.items || [], payload.unread_count || 0);
      } catch (err) {
        notifHistoryList.innerHTML = '<div class="notif-history-empty">Gagal memuat riwayat notifikasi.</div>';
      }
    }

    if (notifHistoryList) {
      notifHistoryList.addEventListener('click', async function(e) {
        const card = e.target.closest('.notif-history-item[data-unread="1"]');
        if (!card) return;
        const notifId = card.getAttribute('data-notif-id');
        if (!notifId) return;

        try {
          await window.apiFetch(`/notifications/${notifId}/read`, { method: 'POST' });
          await loadNotificationHistory();
        } catch (err) {}
      });
    }

    if (btnTestNotif) {
      btnTestNotif.addEventListener('click', async function() {
        const origText = btnTestNotif.textContent;
        btnTestNotif.disabled = true;
        btnTestNotif.textContent = 'Mengirim...';

        try {
          const res = await window.apiFetch('/notifications/test', { method: 'POST' });
          await loadNotificationHistory();
          const baseMsg = res.message || 'Tes notifikasi selesai.';
          if (notifDirty) {
            showToast(baseMsg + ' (Catatan: perubahan toggle belum disimpan)');
          } else {
            showToast(baseMsg);
          }
        } catch (err) {
          showToast(err.message || 'Gagal menjalankan tes notifikasi.', 'error');
        } finally {
          btnTestNotif.disabled = false;
          btnTestNotif.textContent = origText;
        }
      });
    }

    if (btnMarkAllRead) {
      btnMarkAllRead.addEventListener('click', async function() {
        const origText = btnMarkAllRead.textContent;
        btnMarkAllRead.disabled = true;
        btnMarkAllRead.textContent = 'Memproses...';

        try {
          const res = await window.apiFetch('/notifications/read-all', { method: 'POST' });
          await loadNotificationHistory();
          showToast(res.message || 'Semua notifikasi ditandai sudah dibaca.');
        } catch (err) {
          showToast(err.message || 'Gagal menandai notifikasi.', 'error');
        } finally {
          btnMarkAllRead.textContent = origText;
        }
      });
    }

    loadNotificationHistory();
  });
</script>
@endsection
