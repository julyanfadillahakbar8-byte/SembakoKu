@extends('layouts.app')

@section('title', 'Pembayaran — SembakoKu')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
@endsection

@section('content')
<div class="breadcrumb"><div class="container"><a href="{{ url('/') }}">Beranda</a><span>/</span><a href="{{ url('/checkout') }}">Checkout</a><span>/</span>Pembayaran</div></div>

<section class="section">
  <div class="container" style="max-width:640px;">
    


    <!-- 2. MAIN CARD -->
    <div class="checkout-card" style="padding:24px;">

      <!-- EXPIRED / DIBATALKAN ALERT BOX -->
      <div id="expiredAlertBox" style="display:none;background:#fef2f2;border:1px solid #fecaca;border-radius:12px;padding:16px 18px;margin-bottom:20px;text-align:left;">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px;">
          <div style="width:32px;height:32px;border-radius:50%;background:#ef4444;color:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
          </div>
          <div>
            <div style="font-weight:800;color:#991b1b;font-size:0.95rem;">Pesanan Telah Dibatalkan Otomatis</div>
            <div style="font-size:0.78rem;color:#b91c1c;">Waktu pembayaran (2 jam) telah berakhir</div>
          </div>
        </div>
        <p style="font-size:0.84rem;color:#7f1d1d;margin:0 0 8px 0;line-height:1.45;">
          Pesanan ini otomatis dibatalkan oleh sistem karena tidak melakukan pembayaran dalam jangka waktu 2 jam. Seluruh stok barang pesanan telah otomatis dikembalikan ke katalog toko.
        </p>
        <div style="font-size:0.8rem;color:#991b1b;font-weight:600;">
          💡 Silakan lakukan pemesanan ulang untuk membeli produk sembako pilihan Anda.
        </div>
      </div>
      
      <!-- Total Bayar Card -->
      <div style="display:flex;justify-content:space-between;align-items:center;padding-bottom:16px;border-bottom:1px solid #f1f5f9;margin-bottom:18px;">
        <div>
          <span style="font-size:0.82rem;color:var(--text-gray);display:block;">Total Pembayaran</span>
          <strong id="checkoutTotal" style="font-size:1.4rem;color:#000000;font-weight:800;">Rp143.000</strong>
        </div>
        <button type="button" class="btn-copy-code" id="btnCopyAmount" onclick="copyText('checkoutTotal', 'Nominal transfer')">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
          Salin Jumlah
        </button>
      </div>

      <!-- ID Pesanan & Metode -->
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;font-size:0.86rem;">
        <span style="color:var(--text-gray);">Metode Pembayaran</span>
        <strong id="payMethodVal" style="color:#1e293b;">Transfer Bank BCA (Virtual Account)</strong>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;font-size:0.86rem;">
        <span style="color:var(--text-gray);">Nomor Pesanan</span>
        <strong id="payOrderId" style="color:#1e293b;font-family:monospace;">#SBK-20260824-001</strong>
      </div>

      <!-- A. HERO KONTEN MIDTRANS SNAP (Semua Transaksi Non-Tunai) -->
      <div id="midtransContainer" style="margin-bottom:20px;background:linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);border:1.5px solid #86efac;border-radius:14px;padding:22px 20px;text-align:center;">
        <div style="display:flex;align-items:center;justify-content:center;gap:8px;margin-bottom:6px;">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.3"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
          <span style="font-weight:800;color:#166534;font-size:1.05rem;">Midtrans Payment Gateway</span>
          <span style="background:#16a34a;color:#fff;font-size:0.72rem;font-weight:700;padding:2px 8px;border-radius:999px;">Otomatis 24/7</span>
        </div>
        <p style="font-size:0.84rem;color:#15803d;margin:0 0 16px 0;line-height:1.45;">
          Selesaikan pembayaran secara instan &amp; aman melalui <strong>QRIS, GoPay, ShopeePay, Virtual Account (BCA, Mandiri, BRI, BNI)</strong>, atau Kartu Debit/Kredit.
        </p>

        <!-- Payment Channel Tags -->
        <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:6px;margin-bottom:18px;">
          <span style="font-size:0.75rem;font-weight:700;color:#0f766e;background:#ccfbf1;padding:4px 9px;border-radius:6px;border:1px solid #99f6e4;">QRIS All Payment</span>
          <span style="font-size:0.75rem;font-weight:700;color:#1d4ed8;background:#dbeafe;padding:4px 9px;border-radius:6px;border:1px solid #bfdbfe;">BCA VA</span>
          <span style="font-size:0.75rem;font-weight:700;color:#c2410c;background:#ffedd5;padding:4px 9px;border-radius:6px;border:1px solid #fed7aa;">Mandiri VA</span>
          <span style="font-size:0.75rem;font-weight:700;color:#15803d;background:#dcfce7;padding:4px 9px;border-radius:6px;border:1px solid #bbf7d0;">BRI BRIVA</span>
          <span style="font-size:0.75rem;font-weight:700;color:#0369a1;background:#e0f2fe;padding:4px 9px;border-radius:6px;border:1px solid #bae6fd;">BNI VA</span>
          <span style="font-size:0.75rem;font-weight:700;color:#4338ca;background:#e0e7ff;padding:4px 9px;border-radius:6px;border:1px solid #c7d2fe;">GoPay / ShopeePay</span>
        </div>

        <button type="button" class="btn btn--primary btn--full" id="btnPayWithMidtrans" onclick="payWithMidtrans()" style="font-weight:800;font-size:1.02rem;padding:14px;display:inline-flex;align-items:center;justify-content:center;gap:10px;box-shadow:0 4px 14px rgba(22,163,74,0.3);">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
          Bayar Sekarang (Midtrans Snap)
        </button>

        <div style="font-size:0.78rem;color:#166534;margin-top:12px;display:flex;align-items:center;justify-content:center;gap:5px;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
          Verifikasi otomatis seketika tanpa perlu upload bukti transfer
        </div>
      </div>

      <!-- B. KONTEN COD (Bayar di Tempat bagi Pembeli Lokal) -->
      <div id="codContainer" style="display:none;margin-bottom:20px;background:#fffbeb;border:1.5px solid #fde68a;border-radius:14px;padding:22px 20px;text-align:left;">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
          <div style="width:42px;height:42px;border-radius:50%;background:#d97706;color:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
          </div>
          <div>
            <div style="font-weight:800;color:#92400e;font-size:1.05rem;">Pesanan COD Siap Dikirim!</div>
            <div style="font-size:0.8rem;color:#b45309;">Bayar Tunai ke Kurir saat Sembako Tiba</div>
          </div>
        </div>
        <p style="font-size:0.85rem;color:#475569;margin:0 0 16px 0;line-height:1.5;">
          Pesanan sembako Anda langsung masuk ke antrean pengemasan toko. Kurir SembakoExpress Instant akan mengantarkan pesanan ke alamat tujuan Anda. Siapkan uang tunai pas sesuai total tagihan saat kurir tiba.
        </p>
        <a href="{{ url('/riwayat-pesanan') }}" class="btn btn--primary btn--full" style="font-weight:700;font-size:0.95rem;padding:12px;text-align:center;">
          Lihat Riwayat &amp; Lacak Pesanan
        </a>
      </div>

      <!-- 4. ACTION BUTTONS (NORMAL) -->
      <div id="normalActionButtons" style="display:flex;flex-direction:column;gap:10px;margin-top:10px;">
        <button type="button" class="btn btn--primary btn--full" id="btnCheckStatus" onclick="handleShopeeCheckStatus()" style="font-weight:700;font-size:0.95rem;padding:12px;">
          Cek Status Pembayaran
        </button>
        
        <div style="display:flex;gap:10px;">
          <button type="button" class="btn btn--outline" onclick="openChangeMethodModal()" style="flex:1;text-align:center;font-size:0.86rem;">
            Ubah Metode
          </button>
          <a href="{{ url('/riwayat-pesanan') }}" class="btn btn--ghost" style="flex:1;text-align:center;font-size:0.86rem;" onclick="handleBayarNanti()">
            Bayar Nanti
          </a>
        </div>
      </div>

      <!-- 4. ACTION BUTTONS (EXPIRED / DIBATALKAN) -->
      <div id="expiredActionButtons" style="display:none;flex-direction:column;gap:10px;margin-top:10px;">
        <a href="{{ url('/produk') }}" class="btn btn--primary btn--full" style="font-weight:700;font-size:0.95rem;padding:12px;text-align:center;">
          Belanja Lagi / Pesan Ulang
        </a>
        <a href="{{ url('/riwayat-pesanan') }}" class="btn btn--outline btn--full" style="text-align:center;font-size:0.86rem;padding:10px;">
          Lihat Riwayat Pesanan
        </a>
      </div>

    </div>
  </div>

  <!-- MODAL UBAH METODE PEMBAYARAN -->
  <div id="modalChangeMethod" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(15,23,42,0.6);z-index:99999;align-items:center;justify-content:center;padding:16px;backdrop-filter:blur(3px);">
    <div style="background:#fff;border-radius:18px;max-width:480px;width:100%;padding:24px;box-shadow:0 25px 50px -12px rgba(0,0,0,0.25);position:relative;animation:modalFadeIn 0.2s ease;">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;padding-bottom:12px;border-bottom:1px solid #f1f5f9;">
        <h3 style="margin:0;font-size:1.15rem;font-weight:800;color:#0f172a;">Ubah Metode Pembayaran</h3>
        <button type="button" onclick="closeChangeMethodModal()" style="background:none;border:none;cursor:pointer;color:#64748b;padding:4px;display:flex;align-items:center;justify-content:center;border-radius:6px;">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="9" y1="9" x2="15" y2="15"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <p style="font-size:0.85rem;color:#64748b;margin:0 0 16px 0;line-height:1.45;">
        Pilih kanal pembayaran yang Anda inginkan untuk menyelesaikan pesanan ini:
      </p>

      <div style="display:flex;flex-direction:column;gap:12px;margin-bottom:22px;">
        <!-- Pilihan 1: Midtrans Snap -->
        <label style="display:flex;align-items:flex-start;gap:12px;padding:14px;border:1.5px solid #86efac;background:#f0fdf4;border-radius:12px;cursor:pointer;transition:all 0.15s ease;">
          <input type="radio" name="new_payment_method" value="Pembayaran Online (Midtrans)" checked style="margin-top:3px;accent-color:#16a34a;">
          <div style="flex:1;">
            <div style="font-weight:800;color:#166534;font-size:0.92rem;margin-bottom:3px;display:flex;align-items:center;gap:6px;">
              Midtrans Payment Gateway
              <span style="background:#16a34a;color:#fff;font-size:0.68rem;padding:2px 7px;border-radius:999px;">Otomatis</span>
            </div>
            <div style="font-size:0.78rem;color:#15803d;line-height:1.4;">
              Bayar via QRIS (GoPay, OVO, DANA, ShopeePay), Virtual Account (BCA, Mandiri, BRI, BNI), atau Kartu Kredit.
            </div>
          </div>
        </label>

        <!-- Pilihan 2: COD -->
        <label style="display:flex;align-items:flex-start;gap:12px;padding:14px;border:1.5px solid #fde68a;background:#fffbeb;border-radius:12px;cursor:pointer;transition:all 0.15s ease;">
          <input type="radio" name="new_payment_method" value="COD (Bayar di Tempat)" style="margin-top:3px;accent-color:#d97706;">
          <div style="flex:1;">
            <div style="font-weight:800;color:#92400e;font-size:0.92rem;margin-bottom:3px;display:flex;align-items:center;gap:6px;">
              Cash on Delivery (COD)
              <span style="background:#d97706;color:#fff;font-size:0.68rem;padding:2px 7px;border-radius:999px;">Bayar di Tempat</span>
            </div>
            <div style="font-size:0.78rem;color:#b45309;line-height:1.4;">
              Bayar tunai ke kurir saat sembako tiba di alamat Anda. Khusus pembeli lokal.
            </div>
          </div>
        </label>
      </div>

      <div style="display:flex;gap:10px;">
        <button type="button" class="btn btn--outline" onclick="closeChangeMethodModal()" style="flex:1;padding:11px;font-size:0.88rem;">Batal</button>
        <button type="button" class="btn btn--primary" id="btnSubmitChangeMethod" onclick="submitChangePaymentMethod()" style="flex:1;padding:11px;font-size:0.88rem;font-weight:700;">Simpan Perubahan</button>
      </div>
    </div>
  </div>
</section>
@endsection

@section('scripts')
  @php
    $isProd = (bool) config('services.midtrans.is_production', false);
    $snapUrl = $isProd ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js';
    $clientKey = (string) config('services.midtrans.client_key');
  @endphp
  @if(!empty($clientKey))
    <script src="{{ $snapUrl }}" data-client-key="{{ $clientKey }}"></script>
  @endif
  <script src="{{ asset('js/checkout.js') }}"></script>
@endsection
