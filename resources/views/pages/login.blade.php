@extends('layouts.app')

@section('title', 'Masuk — SembakoKu')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endsection

@section('content')
<div class="auth-wrap">
  <div class="auth-visual">
    <div class="auth-visual-emoji"></div>
    <h2>Belanja sembako harian jadi lebih hemat waktu dan tenaga.</h2>
    <p>Masuk ke akun Anda untuk melanjutkan belanja, memantau pesanan, dan menikmati promo eksklusif dari SembakoKu.</p>
  </div>

  <div class="auth-form-side">
    <div class="auth-form-box">
      <a href="{{ url('/') }}" class="logo"><img src="{{ asset('images/logo.png') }}" alt="SembakoKu" class="logo-img" style="height:42px;"></a>
      <h1>Selamat Datang Kembali</h1>
      <p class="sub">Masuk untuk melanjutkan belanja sembako Anda.</p>

      <form id="loginForm">
        <div class="form-group">
          <label>Email</label>
          <input type="email" id="email" placeholder="nama@email.com" required>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" id="password" placeholder="Minimal 8 karakter" minlength="8" required>
        </div>
        <div class="auth-options-row">
          <label class="checkbox-row"><input type="checkbox"> Ingat Saya</label>
          <a href="#" onclick="showToast('Fitur Lupa Password sedang dalam pemeliharaan'); return false;">Lupa Password?</a>
        </div>
        <button type="submit" id="submitBtn" class="btn btn--primary btn--full">Login</button>
      </form>

      <div class="auth-divider" style="display:flex;align-items:center;text-align:center;margin:18px 0;color:#94a3b8;font-size:0.8rem;">
        <span style="flex:1;border-bottom:1px solid #e2e8f0;"></span>
        <span style="padding:0 12px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">atau</span>
        <span style="flex:1;border-bottom:1px solid #e2e8f0;"></span>
      </div>

      <a href="{{ url('/auth/google/redirect') }}" class="btn-google-login" style="display:flex;align-items:center;justify-content:center;gap:12px;width:100%;padding:11px 16px;background:#ffffff;border:1px solid #cbd5e1;border-radius:8px;font-size:0.92rem;font-weight:600;color:#1e293b;text-decoration:none;box-shadow:0 1px 2px rgba(0,0,0,0.04);transition:all 0.2s ease;">
        <svg width="20" height="20" viewBox="0 0 24 24">
          <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
          <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.33 24 12 24z"/>
          <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 9.99 0 12s.45 3.82 1.25 5.42l4.03-3.15z"/>
          <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.33 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
        </svg>
        Masuk dengan Google
      </a>

      <div class="auth-form-footer">
        Belum punya akun? <a href="{{ url('/register') }}">Daftar sekarang</a>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
  // Check for error parameters (e.g. from Google OAuth callback)
  const urlParams = new URLSearchParams(window.location.search);
  const errorMsg = urlParams.get('error');
  if (errorMsg) {
    setTimeout(() => {
      showToast(decodeURIComponent(errorMsg), 'error');
    }, 200);
  }

  const noticeMsg = urlParams.get('notice');
  if (noticeMsg) {
    setTimeout(() => {
      showToast(decodeURIComponent(noticeMsg), 'warning');
    }, 300);
  }

  const redirectParam = urlParams.get('redirect');
  if (redirectParam) {
    sessionStorage.setItem('redirect_after_login', redirectParam);
  }

  // Clear role/token when arriving at login page to handle logout
  localStorage.removeItem('sembakoku_role');
  localStorage.removeItem('sembakoku_token');
  localStorage.removeItem('sembakoku_user');

  document.getElementById('loginForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const btn = document.getElementById('submitBtn');
    
    btn.disabled = true;
    btn.textContent = 'Memeriksa...';
    
    try {
      const response = await apiFetch('/login', {
        method: 'POST',
        body: JSON.stringify({ email, password })
      });
      
      if (response.status === 'success' && response.data.token) {
        localStorage.setItem('sembakoku_token', response.data.token);
        localStorage.setItem('sembakoku_user', JSON.stringify(response.data.user));
        localStorage.setItem('sembakoku_role', response.data.user.role);
        
        showToast('Login berhasil!');
        
        // Redirect berdasarkan role
        if (response.data.user.role === 'admin') {
           sessionStorage.removeItem('redirect_after_login');
           window.location.href = '{{ url("/admin-dashboard") }}';
        } else {
           const redirectUrl = urlParams.get('redirect') || sessionStorage.getItem('redirect_after_login');
           sessionStorage.removeItem('redirect_after_login');
           if (redirectUrl) {
               window.location.href = redirectUrl;
           } else {
               window.location.href = '{{ url("/") }}';
           }
        }
      }
    } catch (error) {
      const errorMsg = error.message || 'Login gagal. Periksa kembali email dan password Anda.';
      showToast(errorMsg, 'error');
    } finally {
      btn.disabled = false;
      btn.textContent = 'Login';
    }
  });
</script>
@endsection
