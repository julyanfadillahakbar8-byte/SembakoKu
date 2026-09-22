@extends('layouts.app')

@section('title', 'Daftar — SembakoKu')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endsection

@section('content')
<div class="auth-wrap">
  <div class="auth-visual">
    <div class="auth-visual-emoji"></div>
    <h2>Gabung bersama ribuan pelanggan SembakoKu lainnya.</h2>
    <p>Buat akun gratis untuk mulai memesan sembako favorit, memantau stok, dan mendapatkan penawaran khusus.</p>
  </div>

  <div class="auth-form-side">
    <div class="auth-form-box">
      <a href="{{ url('/') }}" class="logo"><img src="{{ asset('images/logo.png') }}" alt="SembakoKu" class="logo-img" style="height:42px;"></a>
      <h1>Buat Akun Baru</h1>
      <p class="sub">Isi data di bawah untuk mulai belanja di SembakoKu.</p>

      <form id="registerForm">
        <div class="form-group">
          <label>Nama Lengkap</label>
          <input type="text" id="name" placeholder="Nama sesuai identitas" required>
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" id="email" placeholder="nama@email.com" required>
        </div>
        <div class="form-group">
          <label>Nomor Telepon</label>
          <input type="tel" id="phone" placeholder="08xxxxxxxxxx" required>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" id="password" placeholder="Minimal 8 karakter" minlength="8" required>
        </div>
        <div class="form-group">
          <label>Konfirmasi Password</label>
          <input type="password" id="password_confirmation" placeholder="Ulangi password" minlength="8" required>
        </div>
        <label class="checkbox-row" style="margin-bottom:20px;">
          <input type="checkbox" required> Saya menyetujui <a href="#" style="color:var(--primary-green);font-weight:700;" onclick="showToast('Dokumen Syarat & Ketentuan sedang disiapkan'); return false;">Syarat &amp; Ketentuan</a>
        </label>
        <button type="submit" id="submitBtn" class="btn btn--primary btn--full">Daftar</button>
      </form>

      <div class="auth-divider" style="display:flex;align-items:center;text-align:center;margin:18px 0;color:#94a3b8;font-size:0.8rem;">
        <span style="flex:1;border-bottom:1px solid #e2e8f0;"></span>
        <span style="padding:0 12px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">atau daftar dengan</span>
        <span style="flex:1;border-bottom:1px solid #e2e8f0;"></span>
      </div>

      <a href="{{ url('/auth/google/redirect') }}" class="btn-google-login" style="display:flex;align-items:center;justify-content:center;gap:12px;width:100%;padding:11px 16px;background:#ffffff;border:1px solid #cbd5e1;border-radius:8px;font-size:0.92rem;font-weight:600;color:#1e293b;text-decoration:none;box-shadow:0 1px 2px rgba(0,0,0,0.04);transition:all 0.2s ease;">
        <svg width="20" height="20" viewBox="0 0 24 24">
          <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
          <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.33 24 12 24z"/>
          <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 9.99 0 12s.45 3.82 1.25 5.42l4.03-3.15z"/>
          <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.33 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
        </svg>
        Daftar dengan Google
      </a>

      <div class="auth-form-footer">
        Sudah punya akun? <a href="{{ url('/login') }}">Login di sini</a>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
  document.getElementById('registerForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const phone = document.getElementById('phone').value;
    const password = document.getElementById('password').value;
    const password_confirmation = document.getElementById('password_confirmation').value;
    const btn = document.getElementById('submitBtn');
    
    if(password !== password_confirmation) {
        showToast('Konfirmasi password tidak cocok!', 'error');
        return;
    }
    
    btn.disabled = true;
    btn.textContent = 'Mendaftar...';
    
    try {
      const response = await apiFetch('/register', {
        method: 'POST',
        body: JSON.stringify({ name, email, phone, password, password_confirmation })
      });
      
      if (response.status === 'success') {
        showToast('Registrasi berhasil! Silakan login.');
        setTimeout(() => {
            window.location.href = '{{ url("/login") }}';
        }, 1500);
      }
    } catch (error) {
      let errorMsg = error.message || 'Registrasi gagal. Coba lagi.';
      if(error.errors) {
          // Ambil pesan error pertama dari validasi Laravel
          const firstKey = Object.keys(error.errors)[0];
          errorMsg = error.errors[firstKey][0];
      }
      showToast(errorMsg, 'error');
      btn.disabled = false;
      btn.textContent = 'Daftar';
    }
  });
</script>
@endsection
