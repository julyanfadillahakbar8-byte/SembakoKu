<!-- ============== NAVBAR ============== -->
@php
  $isAuthPage = request()->is('login') || request()->is('register');
@endphp
<header class="navbar">
  <div class="container">
    @if($isAuthPage)
      <a href="javascript:void(0)" class="logo" onclick="showToast('Silakan login terlebih dahulu!')">
        <img src="{{ asset('images/logo.png') }}" alt="SembakoKu" class="logo-img" width="166" height="38" decoding="sync">
      </a>
    @else
      <a href="{{ url('/') }}" class="logo">
        <img src="{{ asset('images/logo.png') }}" alt="SembakoKu" class="logo-img" width="166" height="38" decoding="sync">
      </a>
    @endif

    <nav class="nav-links" id="navLinks">
      @if($isAuthPage)
        <a href="javascript:void(0)" onclick="showToast('Silakan login terlebih dahulu!')">Beranda</a>
        <a href="javascript:void(0)" onclick="showToast('Silakan login terlebih dahulu!')">Produk</a>
        <a href="javascript:void(0)" onclick="showToast('Silakan login terlebih dahulu!')">Riwayat Pesanan</a>
      @else
        <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Beranda</a>
        <a href="{{ url('/produk') }}" class="{{ request()->is('produk*') ? 'active' : '' }}">Produk</a>
        <a href="{{ url('/riwayat-pesanan') }}" class="{{ request()->is('riwayat-pesanan*') ? 'active' : '' }}">Riwayat Pesanan</a>
      @endif
    </nav>

    @if($isAuthPage)
      <form class="nav-search" role="search" onsubmit="showToast('Silakan login terlebih dahulu!'); return false;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" placeholder="Cari beras, minyak, gula..." onclick="showToast('Silakan login terlebih dahulu!')" onkeydown="if(event.key==='Enter'){event.preventDefault();showToast('Silakan login terlebih dahulu!');}">
      </form>
    @else
      <form class="nav-search" role="search" action="{{ url('/produk') }}" method="GET">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" name="q" placeholder="Cari beras, minyak, gula..." value="{{ request('q') }}">
      </form>
    @endif

    <div class="nav-actions">
      @if(!$isAuthPage)
        {{-- Language Toggle --}}
        <div class="lang-toggle lang-hydrating" id="navLangToggle" title="Switch Language">
          <button type="button" class="lang-toggle__btn" data-lang="id" id="navLangBtnId">ID</button>
          <button type="button" class="lang-toggle__btn" data-lang="en" id="navLangBtnEn">EN</button>
          <span class="lang-toggle__indicator" id="navLangIndicator"></span>
        </div>

        <a href="{{ url('/wishlist') }}" class="icon-btn" aria-label="Wishlist" title="Produk Favorit">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
          <span class="icon-badge" id="navWishlistBadge" style="display:none;">0</span>
        </a>
        <a href="{{ url('/keranjang') }}" class="icon-btn" aria-label="Keranjang">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
          <span class="icon-badge" data-cart-count style="display:none;">0</span>
        </a>
        <div class="profile-dropdown-container" style="position: relative; display: inline-block;">
          <a href="{{ url('/login') }}" class="btn btn--primary btn--sm" id="navbarLoginBtn" style="display:none; font-size: 13px; padding: 6px 12px;">Masuk</a>
          <a href="javascript:void(0)" class="icon-btn" aria-label="Profil" id="navbarProfileLink" style="display:none; cursor: pointer;">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <span class="icon-badge" id="navNotifBadge" style="display:none;">0</span>
          </a>
          <div id="profileDropdown" class="profile-dropdown" style="display: none; position: absolute; right: 0; top: calc(100% + 8px); background: #ffffff; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.12), 0 8px 10px -6px rgba(0,0,0,0.08); border-radius: 10px; padding: 6px 0; min-width: 185px; z-index: 99999; border: 1px solid #e2e8f0;">
            <a href="{{ url('/profil') }}" class="profile-dropdown-item" style="display: flex; align-items: center; gap: 10px; padding: 10px 16px; color: #334155; font-weight: 500; text-decoration: none; font-size: 14px; border-bottom: 1px solid #f1f5f9; transition: background 0.15s, color 0.15s;">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
              <span>Halaman Profil</span>
            </a>
            <a href="{{ url('/admin-dashboard') }}" class="profile-dropdown-item" style="display: flex; align-items: center; gap: 10px; padding: 10px 16px; color: #166534; font-weight: 600; text-decoration: none; font-size: 14px; transition: background 0.15s, color 0.15s;">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
              <span>Dashboard Admin</span>
            </a>
          </div>
        </div>

        <style>
          .profile-dropdown-item:hover {
            background-color: #f0fdf4 !important;
            color: #16a34a !important;
          }
        </style>

        <script>
          (function() {
            function hydrateNavbarImmediate() {
              // 1. Language toggle & labels (runs synchronously before first paint)
              var lang = localStorage.getItem('sembakoku_lang') || 'id';
              var langToggle = document.getElementById('navLangToggle');
              var btnId = document.getElementById('navLangBtnId');
              var btnEn = document.getElementById('navLangBtnEn');
              var indicator = document.getElementById('navLangIndicator');
              if (btnId) btnId.classList.toggle('is-active', lang === 'id');
              if (btnEn) btnEn.classList.toggle('is-active', lang === 'en');
              if (indicator) indicator.classList.toggle('is-en', lang === 'en');
              if (lang === 'en') {
                var navMap = { 'Beranda': 'Home', 'Produk': 'Products', 'Riwayat Pesanan': 'Order History' };
                document.querySelectorAll('#navLinks a').forEach(function(a) {
                  var t = a.textContent.trim();
                  if (navMap[t]) a.textContent = navMap[t];
                });
                var searchInput = document.querySelector('.nav-search input');
                if (searchInput && searchInput.placeholder === 'Cari beras, minyak, gula...') {
                  searchInput.placeholder = 'Search rice, oil, sugar...';
                }
              }
              if (langToggle) {
                requestAnimationFrame(function() {
                  requestAnimationFrame(function() {
                    langToggle.classList.remove('lang-hydrating');
                  });
                });
              }

              // 2. Cart & Wishlist cached badges (runs synchronously before first paint)
              var token = localStorage.getItem('sembakoku_token');
              var cachedCartCount = parseInt(localStorage.getItem('sembakoku_cart_count') || '0', 10);
              if (cachedCartCount > 0) {
                document.querySelectorAll('.icon-badge[data-cart-count]').forEach(function(badge) {
                  badge.textContent = cachedCartCount;
                  badge.style.display = 'inline-flex';
                });
              }
              var wishBadge = document.getElementById('navWishlistBadge');
              if (wishBadge) {
                var cachedWishCount = token ? parseInt(localStorage.getItem('sembakoku_wishlist_count') || '0', 10) : 0;
                if (cachedWishCount > 0) {
                  wishBadge.textContent = cachedWishCount;
                  wishBadge.style.display = 'inline-flex';
                } else {
                  wishBadge.style.display = 'none';
                }
              }
              var notifBadge = document.getElementById('navNotifBadge');
              if (notifBadge) {
                var cachedNotifCount = token ? parseInt(localStorage.getItem('sembakoku_notif_unread_count') || '0', 10) : 0;
                if (cachedNotifCount > 0) {
                  notifBadge.textContent = cachedNotifCount > 99 ? '99+' : cachedNotifCount;
                  notifBadge.style.display = 'inline-flex';
                } else {
                  notifBadge.style.display = 'none';
                }
              }

              // 3. Profile icon vs Login button (runs synchronously before first paint)
              var loginBtn = document.getElementById('navbarLoginBtn');
              var profileLink = document.getElementById('navbarProfileLink');
              var profileDropdown = document.getElementById('profileDropdown');
              
              if (!token) {
                if(loginBtn) {
                  if (lang === 'en') loginBtn.textContent = 'Login';
                  loginBtn.style.display = 'inline-flex';
                }
                if(profileLink) profileLink.style.display = 'none';
                if(profileDropdown) profileDropdown.style.display = 'none';
                return;
              }

              if(profileLink) profileLink.style.display = 'inline-flex';
              if(loginBtn) loginBtn.style.display = 'none';

              // Synchronize profile in background if role is missing
              var role = localStorage.getItem('sembakoku_role');
              if (!role && window.apiFetch) {
                window.apiFetch('/profile').then(function(res) {
                  if (res && res.data) {
                    localStorage.setItem('sembakoku_user', JSON.stringify(res.data));
                    if (res.data.role) localStorage.setItem('sembakoku_role', res.data.role);
                  }
                }).catch(function() {});
              }

              if(profileLink && profileDropdown) {
                profileLink.onclick = function(e) {
                  e.preventDefault();
                  e.stopPropagation();

                  var currentToken = localStorage.getItem('sembakoku_token');
                  if(!currentToken) {
                    window.location.href = '{{ url("/login") }}';
                    return;
                  }
                  
                  var userStr = localStorage.getItem('sembakoku_user');
                  var user = null;
                  try { user = userStr ? JSON.parse(userStr) : null; } catch(err) {}
                  var currentRole = localStorage.getItem('sembakoku_role') || (user ? user.role : null);
                  
                  var isAdmin = (currentRole && String(currentRole).toLowerCase() === 'admin') ||
                                (user && (user.role === 'admin' || user.email === 'admin@sembakoku.com'));
                  
                  if(isAdmin) {
                    var isHidden = profileDropdown.style.display === 'none' || !profileDropdown.style.display || window.getComputedStyle(profileDropdown).display === 'none';
                    profileDropdown.style.display = isHidden ? 'block' : 'none';
                  } else {
                    window.location.href = '{{ url("/profil") }}';
                  }
                };

                // Prevent clicks inside dropdown from bubbling and closing it unintentionally
                profileDropdown.onclick = function(e) {
                  e.stopPropagation();
                };

                // Close dropdown when clicking anywhere outside
                document.addEventListener('click', function(e) {
                  if(profileDropdown && profileDropdown.style.display !== 'none') {
                    profileDropdown.style.display = 'none';
                  }
                });
              }
            }

            hydrateNavbarImmediate();

            window.addEventListener('load', function() {
              var token = localStorage.getItem('sembakoku_token');
              var role = localStorage.getItem('sembakoku_role');
              if (token && !role && window.apiFetch) {
                window.apiFetch('/profile').then(function(res) {
                  if (res && res.data) {
                    localStorage.setItem('sembakoku_user', JSON.stringify(res.data));
                    if (res.data.role) localStorage.setItem('sembakoku_role', res.data.role);
                  }
                }).catch(function() {});
              }
            });
          })();
        </script>
        <button class="hamburger" id="hamburgerBtn" aria-label="Menu"><span></span></button>
      @endif
    </div>
  </div>
</header>