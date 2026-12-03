@extends('layouts.app')

@section('title', 'Lupa Password — SembakoKu')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endsection

@section('content')
<div class="auth-wrap">
  <div class="auth-visual">
    <div class="auth-visual-emoji"></div>
    <h2>Pemulihan Akun SembakoKu.</h2>
    <p>Jangan khawatir jika lupa kata sandi. Masukkan email terdaftar Anda dan kami akan membantu Anda membuat kata sandi baru.</p>
  </div>

  <div class="auth-form-side">
    <div class="auth-form-box">
      <a href="{{ url('/') }}" class="logo"><img src="{{ asset('images/logo.png') }}" alt="SembakoKu" class="logo-img" style="height:42px;"></a>
      <h1>Lupa Kata Sandi?</h1>
      <p class="sub">Masukkan email akun Anda untuk mendapatkan tautan reset password.</p>

      <form id="forgotForm">
        <div class="form-group">
          <label>Alamat Email</label>
          <input type="email" id="forgotEmail" placeholder="nama@email.com" required>
        </div>

        <div id="resetSuccessBox" style="display:none;background:#ecfdf5;border:1px solid #a7f3d0;border-radius:8px;padding:14px;margin-bottom:16px;">
          <div style="font-weight:700;color:#065f46;font-size:0.9rem;margin-bottom:4px;">Tautan Reset Berhasil Dibuat!</div>
          <p style="font-size:0.82rem;color:#047857;margin:0 0 10px 0;line-height:1.4;">
            Klik tombol di bawah ini untuk langsung menuju halaman pembuatan kata sandi baru:
          </p>
          <a id="btnGoReset" href="#" class="btn btn--primary btn--sm" style="display:inline-block;padding:8px 14px;font-size:0.84rem;text-decoration:none;">Buka Halaman Reset Password</a>
        </div>

        <button type="submit" id="submitBtn" class="btn btn--primary btn--full">Kirim Tautan Reset</button>
      </form>

      <div class="auth-form-footer" style="margin-top:24px;">
        Ingat kata sandi Anda? <a href="{{ url('/login') }}">Kembali ke Login</a>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
  document.getElementById('forgotForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const email = document.getElementById('forgotEmail').value.trim();
    const btn = document.getElementById('submitBtn');
    const successBox = document.getElementById('resetSuccessBox');
    const btnGoReset = document.getElementById('btnGoReset');

    btn.disabled = true;
    btn.textContent = 'Memproses...';

    try {
      const res = await apiFetch('/forgot-password', {
        method: 'POST',
        body: JSON.stringify({ email })
      });

      showToast(res.message || 'Tautan pemulihan berhasil dibuat!');

      if (res.data && res.data.reset_link) {
        successBox.style.display = 'block';
        btnGoReset.href = res.data.reset_link;
      }
    } catch (err) {
      showToast(err.message || 'Email tidak ditemukan.', 'error');
    } finally {
      btn.disabled = false;
      btn.textContent = 'Kirim Tautan Reset';
    }
  });
</script>
@endsection
