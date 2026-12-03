@extends('layouts.app')

@section('title', 'Lacak Pesanan — SembakoKu Express')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/profil.css') }}">
  <link rel="stylesheet" href="{{ asset('css/riwayat.css') }}">
  <link rel="stylesheet" href="{{ asset('css/tracking.css') }}">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
  <style>
    .simulator-card {
      background: #ffffff;
      border-radius: 16px;
      border: 1px solid var(--border-color);
      box-shadow: 0 4px 20px rgba(0,0,0,0.05);
      padding: 22px;
      margin-bottom: 24px;
    }
    .simulator-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 14px;
      flex-wrap: wrap;
      gap: 12px;
    }
    .simulator-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: #ecfdf5;
      color: #166534;
      font-size: 0.76rem;
      font-weight: 700;
      padding: 3px 10px;
      border-radius: 999px;
      border: 1px solid #bbf7d0;
    }
    .simulator-pulse {
      width: 8px;
      height: 8px;
      background: #22c55e;
      border-radius: 50%;
      box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
      animation: simPulse 1.6s infinite;
    }
    @keyframes simPulse {
      0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
      70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(34, 197, 94, 0); }
      100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
    }
    .custom-courier-pin {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 38px;
      height: 38px;
      border-radius: 50%;
      background: #16a34a;
      border: 2px solid #ffffff;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
      font-size: 20px;
      line-height: 1;
      cursor: pointer;
    }
    .custom-warehouse-pin {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: #0284c7;
      border: 2px solid #ffffff;
      box-shadow: 0 4px 10px rgba(0,0,0,0.25);
      font-size: 16px;
      line-height: 1;
    }
    .custom-home-pin {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: #ea580c;
      border: 2px solid #ffffff;
      box-shadow: 0 4px 10px rgba(0,0,0,0.25);
      font-size: 16px;
      line-height: 1;
    }
    .speed-btn.active {
      background: var(--primary-green) !important;
      color: #ffffff !important;
    }
  </style>
@endsection

@section('content')
<div class="breadcrumb">
  <div class="container">
    <a href="{{ url('/') }}">Beranda</a><span>/</span>
    <a href="{{ url('/riwayat-pesanan') }}">Riwayat Pesanan</a><span>/</span>
    Lacak Pengiriman
  </div>
</div>

<section class="section section--tight" id="trackingMainContainer">
  <div class="container" style="max-width: 820px;">
    
    <!-- 1. PENCARIAN RESI MANDIRI (ALA SHOPEE EXPRESS / SPX) -->
    <div class="resi-search-section">
      <div class="resi-search-title">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
          <rect x="1" y="3" width="15" height="13"></rect>
          <polygon points="16 8 20 8 23 11 23 16 16 16 8"></polygon>
          <circle cx="5.5" cy="18.5" r="2.5"></circle>
          <circle cx="18.5" cy="18.5" r="2.5"></circle>
        </svg>
        Lacak Pengiriman SembakoKu Express
      </div>
      <div class="resi-search-subtitle">
        Pantau posisi kurir dan status perjalanan sembako Anda secara langsung dan akurat.
      </div>

      <form class="resi-search-form" id="resiSearchForm">
        <div class="resi-search-input-wrap">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="7"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          </svg>
          <input type="text" class="resi-search-input" id="resiSearchInput" placeholder="Masukkan Nomor Resi atau Nomor Pesanan (#SBK...)" autocomplete="off">
        </div>
        <button type="submit" class="btn-resi-search">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
          </svg>
          Lacak Paket
        </button>
      </form>

      <div class="resi-quick-suggestions">
        <span style="opacity:0.85;">Pilihan Cepat Demo:</span>
        <button type="button" class="quick-resi-btn" data-resi="SBKX20260824001ID">🛵 Sedang Diantar (SBKX20260824001ID)</button>
        <button type="button" class="quick-resi-btn" data-resi="SBKX20260823088ID">✅ Telah Diterima (SBKX20260823088ID)</button>
        <button type="button" class="quick-resi-btn" data-resi="SBKX20260824105ID">📦 Sedang Dikemas (SBKX20260824105ID)</button>
      </div>
    </div>

    <!-- 2. SHOPEE 5-STEP HORIZONTAL STEPPER -->
    <div class="shopee-stepper-card">
      <div class="shopee-stepper">
        <div class="shopee-step-item step-passed" id="stepItem1">
          <div class="shopee-step-circle">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
          </div>
          <div class="shopee-step-title">Pesanan Dibuat</div>
          <div class="shopee-step-date">Selesai</div>
        </div>

        <div class="shopee-step-item step-passed" id="stepItem2">
          <div class="shopee-step-circle">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
          </div>
          <div class="shopee-step-title">Pembayaran Dikonfirmasi</div>
          <div class="shopee-step-date">Selesai</div>
        </div>

        <div class="shopee-step-item step-passed" id="stepItem3">
          <div class="shopee-step-circle">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
          </div>
          <div class="shopee-step-title">Dikemas Penjual</div>
          <div class="shopee-step-date">Selesai</div>
        </div>

        <div class="shopee-step-item step-active" id="stepItem4">
          <div class="shopee-step-circle">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="18.5" cy="17.5" r="3.5"></circle><circle cx="5.5" cy="17.5" r="3.5"></circle><circle cx="15" cy="5" r="1"></circle><path d="M12 17.5V14l-3-3 4-3 2 3h2"></path></svg>
          </div>
          <div class="shopee-step-title">Dalam Pengiriman</div>
          <div class="shopee-step-date">Sedang Berlangsung</div>
        </div>

        <div class="shopee-step-item" id="stepItem5">
          <div class="shopee-step-circle">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
          </div>
          <div class="shopee-step-title">Pesanan Diterima</div>
          <div class="shopee-step-date">Menunggu Kurir</div>
        </div>
      </div>
    </div>

    <!-- 3. INTERACTIVE LIVE MAP & TRACKING SIMULATOR -->
    <div class="simulator-card" id="trackingSimulatorCard">
      <div class="simulator-header">
        <div>
          <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
            <h3 style="margin:0;font-size:1.15rem;font-weight:800;color:var(--dark-green);">
              Live Map &amp; Tracking Simulator
            </h3>
            <span class="simulator-badge">
              <span class="simulator-pulse"></span>
              GPS Simulator Aktif
            </span>
          </div>
          <p style="margin:0;font-size:0.84rem;color:#64748b;">
            Simulasi pelacakan pergerakan kurir motor SembakoExpress dari toko/gudang menuju alamat penerima secara real-time.
          </p>
        </div>

        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
          <div class="speed-selector" style="display:inline-flex;background:#f1f5f9;border-radius:8px;padding:3px;border:1px solid #cbd5e1;">
            <button type="button" class="speed-btn active" data-speed="1" style="border:none;background:transparent;padding:4px 10px;font-size:0.75rem;font-weight:700;border-radius:6px;cursor:pointer;">1x</button>
            <button type="button" class="speed-btn" data-speed="2" style="border:none;background:transparent;padding:4px 10px;font-size:0.75rem;font-weight:700;border-radius:6px;cursor:pointer;">2x</button>
            <button type="button" class="speed-btn" data-speed="4" style="border:none;background:transparent;padding:4px 10px;font-size:0.75rem;font-weight:700;border-radius:6px;cursor:pointer;">4x</button>
          </div>
          <button type="button" id="btnStartSim" class="btn btn--primary btn--sm" style="display:inline-flex;align-items:center;gap:6px;font-weight:700;padding:7px 16px;box-shadow:0 3px 10px rgba(22,163,74,0.3);">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
            <span id="btnStartSimText">Mulai Simulasi</span>
          </button>
          <button type="button" id="btnResetSim" class="btn btn--outline btn--sm" style="padding:7px 12px;">
            Reset
          </button>
        </div>
      </div>

      <!-- Container Peta Leaflet -->
      <div id="trackingMap" style="height:320px;width:100%;border-radius:12px;border:1.5px solid #cbd5e1;overflow:hidden;position:relative;background:#f1f5f9;"></div>

      <!-- Telemetri Real-time Simulator -->
      <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(160px, 1fr));gap:10px;margin-top:14px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:12px 16px;font-size:0.83rem;">
        <div>
          <div style="color:#64748b;font-size:0.75rem;font-weight:600;">Status Perjalanan:</div>
          <strong id="simStatusText" style="color:var(--dark-green);display:block;margin-top:2px;">Siap memulai perjalanan</strong>
        </div>
        <div>
          <div style="color:#64748b;font-size:0.75rem;font-weight:600;">Jarak Tersisa:</div>
          <strong id="simDistanceText" style="color:#0f172a;display:block;margin-top:2px;">~3.8 km</strong>
        </div>
        <div>
          <div style="color:#64748b;font-size:0.75rem;font-weight:600;">Kecepatan Armada:</div>
          <strong id="simSpeedText" style="color:#0f172a;display:block;margin-top:2px;">0 km/jam</strong>
        </div>
        <div>
          <div style="color:#64748b;font-size:0.75rem;font-weight:600;">Estimasi Waktu Tiba:</div>
          <strong id="simEtaText" style="color:#16a34a;display:block;margin-top:2px;">~12 menit</strong>
        </div>
      </div>
    </div>

    <!-- 4. KARTU INFORMASI KURIR PENGANTAR -->
    <div class="tracking-courier-card">
      <div class="courier-info-left">
        <div class="courier-avatar-large">BS</div>
        <div>
          <div class="courier-name-title" id="courierProfileName">Budi Santoso (Kurir SembakoExpress)</div>
          <div class="courier-vehicle-badge" id="courierProfileVehicle">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18.5" cy="17.5" r="3.5"></circle><circle cx="5.5" cy="17.5" r="3.5"></circle><circle cx="15" cy="5" r="1"></circle><path d="M12 17.5V14l-3-3 4-3 2 3h2"></path></svg>
            Honda Vario 125 — B 4821 SKA
          </div>
        </div>
      </div>

      <div>
        <button type="button" class="btn-contact-courier" id="btnContactCourier">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
          Chat WhatsApp Kurir
        </button>
      </div>
    </div>

    <!-- 6. VERTICAL TIMELINE / CHECKPOINTS PERJALANAN LENGKAP -->
    <div class="tracking-timeline-card">
      <div class="timeline-card-title">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
          <circle cx="12" cy="12" r="10"></circle>
          <polyline points="12 6 12 12 16 14"></polyline>
        </svg>
        Rincian Perjalanan Pengiriman
      </div>

      <div class="tracking-timeline-list" id="trackingTimelineList">
        <!-- Generated dynamically via JS -->
      </div>

      <!-- BUKTI PENGIRIMAN (PROOF OF DELIVERY - POD) -->
      <div class="pod-box" id="trackingPodBox" style="display:none;">
        <div class="pod-image-wrap" onclick="window.open(this.querySelector('img').src, '_blank')" style="background:#ffffff;border:1px solid #e2e8f0;">
          <img id="trackingPodImage" src="{{ asset('images/logo.png') }}" alt="Foto Paket Pesanan" style="object-fit:contain;padding:4px;">
          <div class="pod-watermark" id="trackingPodWatermark">-</div>
        </div>
        <div>
          <div class="pod-info-title" id="trackingPodTitle">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
            <span>Bukti Penerimaan Paket</span>
          </div>
          <div class="pod-info-desc" id="trackingPodDesc">
            Paket pesanan sembako Anda telah diserahkan oleh kurir.
          </div>
        </div>
      </div>
    </div>

    <!-- 5. RINGKASAN PRODUK & AKSI PESANAN -->
    <div class="tracking-order-card">
      <div style="display:flex; justify-content:space-between; align-items:center;">
        <h3 style="margin:0; font-size:1.05rem;">Alamat &amp; Rincian Paket</h3>
        <span style="font-size:0.8rem; color:#64748b;" id="trackingAddress">Jl. Soekarno Hatta No. 21, Lowokwaru, Kota Malang</span>
      </div>

      <div style="display:flex; justify-content:space-between; align-items:center; margin-top:12px; padding:10px 14px; background:#f8fafc; border-radius:8px; border:1px solid #e2e8f0; font-size:0.84rem; flex-wrap:wrap; gap:8px;">
        <div style="display:flex; align-items:center; gap:6px;">
          <span style="color:#64748b;">No. Resi:</span> 
          <strong id="trackingResiCode" style="font-family:monospace; letter-spacing:0.5px;">SBKX20260824001ID</strong>
          <button type="button" class="btn-copy-resi" id="btnCopyResi" style="padding:2px 8px; font-size:0.72rem;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
              <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
            </svg>
            Salin
          </button>
        </div>
        <div>
          <span style="color:#64748b;">No. Pesanan:</span> 
          <strong id="trackingOrderIdCode" style="font-family:monospace;">#SBK-20260824-001</strong>
        </div>
      </div>

      <div class="tracking-items-list" id="trackingItemsList">
        <!-- Item rows generated via JS -->
      </div>

      <div style="margin-top:14px; padding-top:12px; border-top:1px solid #f1f5f9; display:flex; justify-content:space-between; font-size:0.86rem; color:#64748b;">
        <span>Subtotal Produk</span>
        <strong id="trackingSubtotal" style="color:#1e293b;">Rp133.000</strong>
      </div>
      <div style="margin-top:6px; display:flex; justify-content:space-between; font-size:0.86rem; color:#64748b;">
        <span>Ongkos Kirim (SembakoExpress)</span>
        <strong id="trackingShipping" style="color:#1e293b;">Rp14.000</strong>
      </div>
      <div style="margin-top:8px; padding-top:10px; border-top:1px solid #e2e8f0; display:flex; justify-content:space-between; font-size:1.05rem; font-weight:800; color:var(--dark-green);">
        <span>Total Pesanan</span>
        <span id="trackingTotal" style="color:#15803d;">Rp143.000</span>
      </div>

      <div class="tracking-actions-row">
        <a href="{{ url('/riwayat-pesanan') }}" class="btn btn--outline btn--sm">
          Kembali ke Riwayat Pesanan
        </a>
        <button type="button" class="btn-terima-pesanan" id="btnTerimaPesanan" style="display:none;">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
          Konfirmasi Pesanan Diterima
        </button>
        <a href="{{ url('/riwayat-pesanan') }}" class="btn btn--primary btn--sm" id="btnUlasanTracking" style="display:none;">
          Beri Ulasan Produk
        </a>
      </div>
    </div>

  </div>
</section>
@endsection

@section('scripts')
  @php
    $trackingShippingConfig = [
      'storeName' => config('shipping.store_name'),
      'storeLat'  => (float) config('shipping.store_lat'),
      'storeLng'  => (float) config('shipping.store_lng'),
    ];
  @endphp
  <script>
    window.SEMBAKOKU_SHIPPING_CONFIG = @json($trackingShippingConfig);
  </script>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
  <script src="{{ asset('js/tracking.js') }}?v={{ file_exists(public_path('js/tracking.js')) ? filemtime(public_path('js/tracking.js')) : '1.0' }}"></script>
@endsection
