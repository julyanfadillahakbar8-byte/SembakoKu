@extends('layouts.app')

@section('title', 'Checkout — SembakoKu')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
  <script>
    (function() {
      var token = localStorage.getItem('sembakoku_token');
      if (!token) {
        sessionStorage.setItem('redirect_after_login', '/checkout');
        window.location.replace('{{ url("/login") }}?redirect=' + encodeURIComponent('/checkout') + '&notice=' + encodeURIComponent('Silakan login terlebih dahulu untuk melakukan checkout.'));
      }
    })();
  </script>
@endsection

@section('content')
<div class="breadcrumb"><div class="container"><a href="{{ url('/') }}">Beranda</a><span>/</span><a href="{{ url('/keranjang') }}">Keranjang</a><span>/</span>Checkout</div></div>

<section class="section section--tight">
  <div class="container">
    <h1 class="section-title" style="margin-bottom:26px;">Checkout</h1>

    <form class="checkout-layout" id="checkoutForm">
      <div>
        <div class="checkout-card">
          <h3> Informasi Pengiriman</h3>
          <div class="form-grid">
            <div class="form-group"><label>Nama Penerima</label><input type="text" name="name" id="checkoutName" placeholder="Nama lengkap" required></div>
            <div class="form-group"><label>Nomor Telepon</label><input type="tel" name="phone" id="checkoutPhone" placeholder="08xxxxxxxxxx" required></div>
            <div class="form-group full"><label>Alamat Lengkap</label><textarea name="address" id="checkoutAddress" rows="3" placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan" required></textarea></div>
            <div class="form-group"><label>Kota</label><input type="text" name="city" id="checkoutCity" placeholder="Jakarta Selatan" required></div>
            <div class="form-group"><label>Kode Pos</label><input type="text" name="postal_code" id="checkoutPostalCode" placeholder="12345"></div>
            <div class="form-group full"><label>Catatan (opsional)</label><input type="text" name="notes" id="checkoutNotes" placeholder="Contoh: titip di satpam / kurir hubungi dulu"></div>
          </div>
        </div>

        <div class="checkout-card">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
            <h3 style="margin:0;">Metode Pembayaran</h3>
            <span style="font-size:0.75rem; font-weight:700; color:#166534; background:#dcfce7; border:1px solid #86efac; padding:3px 9px; border-radius:6px; display:inline-flex; align-items:center; gap:4px;">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
              Midtrans Payment Gateway
            </span>
          </div>

          <div class="payment-options">
            <!-- 1. Transfer Bank (Virtual Account) -->
            <div class="payment-option-accordion selected" data-method-code="va">
              <label class="payment-option-header">
                <input type="radio" name="payment" value="Transfer Bank" checked>
                <span class="payment-option-icon va-brand-icon">
                  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="22" x2="21" y2="22"></line>
                    <line x1="6" y1="18" x2="6" y2="11"></line>
                    <line x1="10" y1="18" x2="10" y2="11"></line>
                    <line x1="14" y1="18" x2="14" y2="11"></line>
                    <line x1="18" y1="18" x2="18" y2="11"></line>
                    <polygon points="12 2 20 7 4 7"></polygon>
                  </svg>
                </span>
                <span style="flex:1;">
                  <span class="name" style="display:flex; align-items:center; gap:8px;">
                    Transfer Bank (Virtual Account)
                    <span class="shopee-mini-badge shopee-mini-badge--green">Dicek Otomatis</span>
                  </span>
                  <span class="desc" id="selectedVaLabel">BCA Virtual Account (Dicek Otomatis)</span>
                </span>
              </label>

              <!-- Sub-pilihan Bank -->
              <div class="payment-sub-options" id="bankSubOptions">
                <label class="sub-option-item selected">
                  <input type="radio" name="bank_sub" value="BCA" checked>
                  <span class="bank-tag">BCA</span>
                  <span>Bank BCA (Virtual Account)</span>
                </label>
                <label class="sub-option-item">
                  <input type="radio" name="bank_sub" value="Mandiri">
                  <span class="bank-tag bank-tag--mandiri">Mandiri</span>
                  <span>Bank Mandiri (Virtual Account)</span>
                </label>
                <label class="sub-option-item">
                  <input type="radio" name="bank_sub" value="BRI">
                  <span class="bank-tag bank-tag--bri">BRI</span>
                  <span>Bank BRI (BRIVA)</span>
                </label>
                <label class="sub-option-item">
                  <input type="radio" name="bank_sub" value="BNI">
                  <span class="bank-tag bank-tag--bni">BNI</span>
                  <span>Bank BNI (Virtual Account)</span>
                </label>
              </div>
            </div>

            <!-- 2. QRIS All Payment -->
            <label class="payment-option" data-method-code="qris">
              <input type="radio" name="payment" value="QRIS All Payment">
              <span class="payment-option-icon qris-brand-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect width="5" height="5" x="3" y="3" rx="1"></rect>
                  <rect width="5" height="5" x="16" y="3" rx="1"></rect>
                  <rect width="5" height="5" x="3" y="16" rx="1"></rect>
                  <path d="M21 16h-3a2 2 0 0 0-2 2v3"></path>
                  <path d="M21 21v.01"></path>
                  <path d="M12 7v3a2 2 0 0 1-2 2H7"></path>
                  <path d="M3 12h.01"></path>
                  <path d="M12 3h.01"></path>
                  <path d="M12 16v.01"></path>
                  <path d="M16 12h1"></path>
                  <path d="M21 12v.01"></path>
                  <path d="M12 21v-1"></path>
                </svg>
              </span>
              <span style="flex:1;">
                <span class="name" style="display:flex; align-items:center; gap:8px;">
                  QRIS All Payment
                  <span class="shopee-mini-badge shopee-mini-badge--blue">Instan Scan</span>
                </span>
                <span class="desc">GoPay, OVO, DANA, LinkAja &amp; Seluruh Mobile Banking</span>
              </span>
            </label>

            <!-- 3. COD (Bayar di Tempat) -->
            <label class="payment-option" data-method-code="cod">
              <input type="radio" name="payment" value="COD (Bayar di Tempat)">
              <span class="payment-option-icon cod-brand-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="1" y="3" width="15" height="13"></rect>
                  <polygon points="16 8 20 8 23 11 23 16 16 16 8"></polygon>
                  <circle cx="5.5" cy="18.5" r="2.5"></circle>
                  <circle cx="18.5" cy="18.5" r="2.5"></circle>
                </svg>
              </span>
              <span style="flex:1;">
                <span class="name" style="display:flex; align-items:center; gap:8px;">
                  COD (Bayar di Tempat)
                  <span class="shopee-mini-badge shopee-mini-badge--orange">Bayar di Tempat</span>
                </span>
                <span class="desc">Bayar tunai ke kurir saat sembako tiba di alamat Anda</span>
              </span>
            </label>
          </div>
        </div>
      </div>

      <div class="summary-box">
        <h3>Ringkasan Pesanan</h3>
        <div id="checkoutItemsList">
          <div class="summary-row"><span>Beras Premium 5 Kg x1</span><strong>Rp75.000</strong></div>
          <div class="summary-row"><span>Minyak Goreng 1L x2</span><strong>Rp40.000</strong></div>
          <div class="summary-row"><span>Gula Pasir 1Kg x1</span><strong>Rp18.000</strong></div>
        </div>
        <div class="summary-row"><span>Ongkos Kirim</span><strong id="checkoutShipping">Rp10.000</strong></div>
        <div class="summary-total"><span>Total Pembayaran</span><span id="checkoutTotal">Rp143.000</span></div>
        <button type="submit" class="btn btn--primary btn--full" style="margin-top:18px;">Bayar Sekarang</button>
      </div>
    </form>
  </div>
</section>
@endsection

@section('scripts')
  <script src="{{ asset('js/checkout.js') }}"></script>
@endsection
