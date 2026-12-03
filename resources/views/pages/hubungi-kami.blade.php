@extends('layouts.app')

@section('title', 'Hubungi Kami — SembakoKu')

@section('styles')
<style>
  .contact-layout {
    display: grid;
    grid-template-columns: 1fr 1.35fr;
    gap: 32px;
    align-items: start;
  }
  .contact-info-card {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid var(--border-color);
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    padding: 32px 28px;
  }
  .contact-form-card {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid var(--border-color);
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    padding: 36px 32px;
  }
  .contact-item {
    display: flex;
    gap: 16px;
    margin-bottom: 24px;
    align-items: flex-start;
  }
  .contact-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: #f0fdf4;
    color: var(--primary-green);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .contact-text h4 {
    font-size: 1rem;
    font-weight: 700;
    color: var(--dark-green);
    margin-bottom: 4px;
  }
  .contact-text p, .contact-text a {
    font-size: 0.92rem;
    color: var(--text-gray);
    margin: 0;
    line-height: 1.5;
    text-decoration: none;
  }
  .contact-text a:hover {
    color: var(--primary-green);
    text-decoration: underline;
  }
  .quick-cs-box {
    background: linear-gradient(135deg, #15803d, #166534);
    border-radius: 14px;
    padding: 22px;
    color: #ffffff;
    margin-top: 16px;
  }
  .quick-cs-box h4 {
    font-size: 1.05rem;
    font-weight: 700;
    margin-bottom: 6px;
    color: #ffffff;
  }
  .quick-cs-box p {
    font-size: 0.88rem;
    color: #dcfce7;
    margin-bottom: 16px;
    line-height: 1.5;
  }
  .quick-cs-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: #ffffff;
    color: var(--dark-green);
    font-weight: 700;
    font-size: 0.9rem;
    padding: 10px 18px;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.2s;
    width: 100%;
  }
  .quick-cs-btn:hover {
    background: #f0fdf4;
    transform: translateY(-2px);
  }
  .form-row {
    margin-bottom: 18px;
  }
  .form-row label {
    display: block;
    font-size: 0.88rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: 6px;
  }
  .form-row input, .form-row select, .form-row textarea {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    font-size: 0.95rem;
    outline: none;
    transition: border-color 0.2s;
    font-family: inherit;
  }
  .form-row input:focus, .form-row select:focus, .form-row textarea:focus {
    border-color: var(--primary-green);
    box-shadow: 0 0 0 3px rgba(22, 101, 52, 0.12);
  }
  @media (max-width: 860px) {
    .contact-layout {
      grid-template-columns: 1fr;
    }
  }
</style>
@endsection

@section('content')
<div class="breadcrumb">
  <div class="container">
    <a href="{{ url('/') }}">Beranda</a><span>/</span>
    Hubungi Kami
  </div>
</div>

<section class="section section--tight">
  <div class="container">
    <div style="text-align:center; max-width:650px; margin:0 auto 36px;">
      <h1 class="section-title">Hubungi Tim SembakoKu</h1>
      <p style="color:var(--text-gray); font-size:1rem; margin-top:8px;">Kami siap membantu Anda setiap hari. Jangan ragu untuk mengirimkan pertanyaan, kritik, atau saran seputar belanja sembako.</p>
    </div>

    <div class="contact-layout">
      <!-- 1. Contact Information & Direct Channels -->
      <div class="contact-info-card">
        <h3 style="font-size:1.25rem; font-weight:800; color:var(--dark-green); margin-bottom:22px;">Informasi Kontak</h3>

        <div class="contact-item">
          <div class="contact-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
          </div>
          <div class="contact-text">
            <h4>Customer Service WhatsApp</h4>
            <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer">+62 812-3456-7890</a>
            <p style="font-size:0.82rem; color:#6b7280;">Senin - Minggu: 07:00 - 21:00 WIB</p>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
          </div>
          <div class="contact-text">
            <h4>Email Dukungan</h4>
            <a href="mailto:halo@sembakoku.id">halo@sembakoku.id</a>
            <p style="font-size:0.82rem; color:#6b7280;">Respon rata-rata dalam 1-2 jam kerja</p>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
          </div>
          <div class="contact-text">
            <h4>Pusat Distribusi &amp; Toko Fisik</h4>
            <p>Jl. Pasar Segar No. 10, Kebayoran Baru, Jakarta Selatan, DKI Jakarta 12160</p>
          </div>
        </div>

        <div class="quick-cs-box">
          <h4>Butuh Bantuan Mendesak?</h4>
          <p>Hubungi CS kami secara instan via WhatsApp untuk kendala pengiriman atau konfirmasi pembayaran.</p>
          <a href="https://wa.me/6281234567890?text=Halo%20Admin%20SembakoKu,%20saya%20butuh%20bantuan%20terkait%20pesanan%20saya" target="_blank" rel="noopener noreferrer" class="quick-cs-btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
              <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.888-.788-1.489-1.761-1.663-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a5.8 5.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.015-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.437-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.82 9.82 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.052 0C5.495 0 .16 5.333.158 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.88 11.88 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.332 11.893-11.893a11.82 11.82 0 0 0-3.48-8.412"/>
            </svg>
            Chat WhatsApp Sekarang
          </a>
        </div>
      </div>

      <!-- 2. Interactive Message Form -->
      <div class="contact-form-card">
        <h3 style="font-size:1.25rem; font-weight:800; color:var(--dark-green); margin-bottom:8px;">Kirim Pesan Langsung</h3>
        <p style="font-size:0.9rem; color:var(--text-gray); margin-bottom:24px;">Isi formulir di bawah ini dan kami akan membalas pesan Anda sesegera mungkin.</p>

        <form id="contactForm">
          <div class="form-row">
            <label for="contactName">Nama Lengkap</label>
            <input type="text" id="contactName" placeholder="Masukkan nama Anda" required>
          </div>

          <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div class="form-row">
              <label for="contactEmail">Email</label>
              <input type="email" id="contactEmail" placeholder="nama@email.com" required>
            </div>
            <div class="form-row">
              <label for="contactPhone">Nomor WhatsApp</label>
              <input type="tel" id="contactPhone" placeholder="08xxxxxxxxxx" required>
            </div>
          </div>

          <div class="form-row">
            <label for="contactSubject">Topik Pesan</label>
            <select id="contactSubject" required>
              <option value="">Pilih topik pertanyaan...</option>
              <option value="pesanan">Pertanyaan Status Pesanan</option>
              <option value="pembayaran">Konfirmasi Pembayaran</option>
              <option value="produk">Ketersediaan &amp; Kualitas Produk</option>
              <option value="kerjasama">Kerjasama / Suplai Sembako</option>
              <option value="lainnya">Lainnya</option>
            </select>
          </div>

          <div class="form-row">
            <label for="contactMessage">Pesan atau Kendala</label>
            <textarea id="contactMessage" rows="5" placeholder="Tuliskan pesan, nomor pesanan (jika ada), atau pertanyaan Anda di sini..." required></textarea>
          </div>

          <button type="submit" id="btnSubmitContact" class="btn btn--primary btn--full" style="padding:12px; font-weight:700;">
            Kirim Pesan
          </button>
        </form>

        <div id="contactSuccessNotice" style="display:none; margin-top:18px; padding:16px; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; color:#166534; font-size:0.92rem; line-height:1.5;">
          <strong>Terima kasih!</strong> Pesan Anda telah berhasil terkirim. Tim Customer Service SembakoKu akan segera menghubungi Anda melalui WhatsApp atau Email.
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@section('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');
    const notice = document.getElementById('contactSuccessNotice');
    const submitBtn = document.getElementById('btnSubmitContact');

    // Auto-fill name & email if logged in
    try {
      const userStr = localStorage.getItem('sembakoku_user');
      if (userStr) {
        const u = JSON.parse(userStr);
        if (u.name && document.getElementById('contactName')) document.getElementById('contactName').value = u.name;
        if (u.email && document.getElementById('contactEmail')) document.getElementById('contactEmail').value = u.email;
        if (u.phone && document.getElementById('contactPhone')) document.getElementById('contactPhone').value = u.phone;
      }
    } catch(e) {}

    if (form) {
      form.addEventListener('submit', function(e) {
        e.preventDefault();
        submitBtn.disabled = true;
        submitBtn.textContent = 'Mengirim Pesan...';

        setTimeout(function() {
          submitBtn.disabled = false;
          submitBtn.textContent = 'Kirim Pesan';
          form.reset();
          if (notice) notice.style.display = 'block';
          if (window.showToast) window.showToast('Pesan Anda berhasil dikirim! Tim kami akan segera menghubungi Anda.');
        }, 700);
      });
    }
  });
</script>
@endsection
