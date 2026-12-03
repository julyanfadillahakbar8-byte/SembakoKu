@extends('layouts.app')

@section('title', 'Reset Password — SembakoKu')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endsection

@section('content')
<div class="auth-wrap">
  <div class="auth-visual">
    <div class="auth-visual-emoji"></div>
    <h2>Buat Kata Sandi Baru.</h2>
    <p>Pastikan kata sandi baru Anda kuat dan mudah diingat untuk melindungi akun belanja SembakoKu Anda.</p>
  </div>

  <div class="auth-form-side">
    <div class="auth-form-box">
      <a href="{{ url('/') }}" class="logo"><img src="{{ asset('images/logo.png') }}" alt="SembakoKu" class="logo-img" style="height:42px;"></a>
      <h1>Reset Kata Sandi</h1>
      <p class="sub">Masukkan kata sandi baru Anda di bawah ini.</p>

      <form id="resetForm">
        <input type="hidden" id="resetToken" value="{{ $token ?? '' }}">
        
        <div class="form-group">
          <label>Alamat Email</label>
          <input type="email" id="resetEmail" value="{{ request('email') }}" placeholder="nama@email.com" required>
        </div>

        <div class="form-group">
          <label>Kata Sandi Baru</label>
          <input type="password" id="resetPassword" placeholder="Minimal 8 karakter" minlength="8" required>
        </div>

        <div class="form-group">
          <label>Konfirmasi Kata Sandi Baru</label>
          <input type="password" id="resetPasswordConfirmation" placeholder="Ulangi kata sandi baru" minlength="8" required>
        </div>

        <button type="submit" id="submitBtn" class="btn btn--primary btn--full">Simpan Kata Sandi Baru</button>
      </form>

      <div class="auth-form-footer" style="margin-top:24px;">
        Sudah selesai? <a href="{{ url('/login') }}">Masuk ke Akun</a>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
  document.getElementById('resetForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const token = document.getElementById('resetToken').value.trim();
    const email = document.getElementById('resetEmail').value.trim();
    const password = document.getElementById('resetPassword').value;
    const password_confirmation = document.getElementById('resetPasswordConfirmation').value;
    const btn = document.getElementById('submitBtn');

    if (password.length < 8) {
      showToast('Kata sandi minimal 8 karakter', 'error');
      return;
    }

    if (password !== password_confirmation) {
      showToast('Konfirmasi kata sandi tidak cocok', 'error');
      return;
    }

    btn.disabled = true;
    btn.textContent = 'Menyimpan...';

    try {
      const res = await apiFetch('/reset-password', {
        method: 'POST',
        body: JSON.stringify({
          token,
          email,
          password,
          password_confirmation
        })
      });

      showToast(res.message || 'Kata sandi berhasil diperbarui!');
      setTimeout(() => {
        window.location.href = '{{ url("/login") }}';
      }, 1500);
    } catch (err) {
      let msg = err.message || 'Gagal mereset kata sandi.';
      if (err.errors) {
        const firstKey = Object.keys(err.errors)[0];
        if (Array.isArray(err.errors[firstKey]) && err.errors[firstKey][0]) {
          msg = err.errors[firstKey][0];
        }
      }
      showToast(msg, 'error');
    } finally {
      btn.disabled = false;
      btn.textContent = 'Simpan Kata Sandi Baru';
    }
  });
</script>
@endsection
