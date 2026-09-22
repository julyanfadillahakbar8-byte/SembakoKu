<!-- ============== NAVBAR ============== -->
@php
  $isAuthPage = request()->is('login') || request()->is('register');
@endphp
<header class="navbar">
  <div class="container">
    @if($isAuthPage)
      <a href="javascript:void(0)" class="logo" onclick="showToast('Silakan login terlebih dahulu!')">
        <img src="{{ asset('images/logo.png') }}" alt="SembakoKu" class="logo-img">
      </a>
    @else
      <a href="{{ url('/') }}" class="logo">
        <img src="{{ asset('images/logo.png') }}" alt="SembakoKu" class="logo-img">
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
        <div class="lang-toggle" id="navLangToggle" title="Switch Language">
          <button type="button" class="lang-toggle__btn" data-lang="id" id="navLangBtnId">ID</button>
          <button type="button" class="lang-toggle__btn" data-lang="en" id="navLangBtnEn">EN</button>
          <span class="lang-toggle__indicator" id="navLangIndicator"></span>
        </div>

        <a href="{{ url('/keranjang') }}" class="icon-btn" aria-label="Keranjang">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
          <span class="icon-badge" data-cart-count style="display:none;">0</span>
        </a>
        <div class="profile-dropdown-container" style="position: relative; display: inline-block;">
          <a href="{{ url('/login') }}" class="btn btn--primary btn--sm" id="navbarLoginBtn" style="display:none; font-size: 13px; padding: 6px 12px;">Masuk</a>
          <a href="{{ url('/profil') }}" class="icon-btn" aria-label="Profil" id="navbarProfileLink" style="display:none;">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          </a>
          <div id="profileDropdown" class="profile-dropdown" style="display: none; position: absolute; right: 0; top: 100%; background: #fff; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border-radius: 8px; padding: 8px 0; min-width: 160px; z-index: 1000; margin-top: 10px;">
            <a href="{{ url('/admin-dashboard') }}" class="dropdown-item" style="display: block; padding: 10px 16px; color: #333; text-decoration: none; font-size: 14px; border-bottom: 1px solid #eee;">Dashboard Admin</a>
            <a href="{{ url('/profil') }}" class="dropdown-item" style="display: block; padding: 10px 16px; color: #333; text-decoration: none; font-size: 14px;">Halaman Profil</a>
          </div>
        </div>

        <style>
          .dropdown-item:hover {
            background-color: #f9fafb !important;
            color: #0b9e43 !important;
          }
        </style>

        <script>
          document.addEventListener('DOMContentLoaded', function() {
            var token = localStorage.getItem('sembakoku_token');
            var loginBtn = document.getElementById('navbarLoginBtn');
            var profileLink = document.getElementById('navbarProfileLink');
            
            if (!token) {
                if(loginBtn) loginBtn.style.display = 'inline-flex';
            } else {
                if(profileLink) profileLink.style.display = 'inline-flex';
            }

            var profileDropdown = document.getElementById('profileDropdown');

            if(profileLink && profileDropdown) {
              profileLink.addEventListener('click', function(e) {
                var token = localStorage.getItem('sembakoku_token');
                if(!token) {
                    e.preventDefault();
                    window.location.href = '{{ url("/login") }}';
                    return;
                }
                
                var userStr = localStorage.getItem('sembakoku_user');
                var user = userStr ? JSON.parse(userStr) : null;
                
                if(user && user.role === 'admin') {
                  e.preventDefault();
                  if(profileDropdown.style.display === 'none') {
                    profileDropdown.style.display = 'block';
                  } else {
                    profileDropdown.style.display = 'none';
                  }
                }
              });

              // Close dropdown when clicking outside
              document.addEventListener('click', function(e) {
                if(!profileLink.contains(e.target) && !profileDropdown.contains(e.target)) {
                  profileDropdown.style.display = 'none';
                }
              });
            }
          });
        </script>
        <button class="hamburger" id="hamburgerBtn" aria-label="Menu"><span></span></button>
      @endif
    </div>
  </div>
</header>