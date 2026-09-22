@extends('layouts.app')

@section('title', 'Riwayat Pesanan — SembakoKu')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/profil.css') }}">
  <link rel="stylesheet" href="{{ asset('css/riwayat.css') }}">
  <link rel="stylesheet" href="{{ asset('css/tracking.css') }}">
@endsection

@section('content')
<div class="breadcrumb"><div class="container"><a href="{{ url('/') }}">Beranda</a><span>/</span><a href="{{ url('/profil') }}">Akun Saya</a><span>/</span>Riwayat Pesanan</div></div>

<section class="section section--tight">
  <div class="container">
    <div>
        <div class="section-head">
          <h1 class="section-title" style="margin:0;">Riwayat Pesanan</h1>
        </div>

        <div class="pill-tabs" style="margin-bottom:22px;">
          <button class="pill-tab active">Semua</button>
          <button class="pill-tab">Menunggu Pembayaran</button>
          <button class="pill-tab">Diproses</button>
          <button class="pill-tab">Dikirim</button>
          <button class="pill-tab">Selesai</button>
          <button class="pill-tab">Dibatalkan</button>
        </div>

        <div id="ordersListContainer"></div>

        <div id="emptyOrders" style="text-align:center; padding: 60px 20px; color: var(--text-gray); display: none; background: #fff; border-radius: var(--radius-md); border: 1px solid var(--border);">
          <div style="font-size: 3rem; margin-bottom: 12px; color: var(--border);"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align:middle;"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg></div>
          <h3 style="color: var(--dark-green); margin-bottom: 8px;">Belum ada pesanan</h3>
          <p style="font-size: 0.9rem;">Anda belum pernah melakukan pemesanan. Yuk, mulai belanja sekarang!</p>
          <a href="{{ url('/') }}" class="btn btn--primary" style="margin-top: 16px;">Mulai Belanja</a>
        </div>

      </div>
  </div>
</section>

<!-- MODAL DETAIL PESANAN -->
<div class="modal-overlay" id="modalDetailPesanan">
  <div class="modal-box">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
      <h3 style="margin:0;">Detail Pesanan</h3>
      <span id="detailStatus" class="status-tag"></span>
    </div>

    <div class="order-detail-meta">
      <div class="meta-row"><span>Nomor Pesanan</span><strong id="detailOrderId">#SBK-20260824-001</strong></div>
      <div class="meta-row">
        <span>Nomor Resi</span>
        <div style="display:flex;align-items:center;gap:6px;">
          <strong id="detailResi" style="font-family:monospace;letter-spacing:0.5px;">SBKX20260824001ID</strong>
          <button type="button" class="btn-copy-resi" id="btnDetailCopyResi" style="padding:2px 8px;font-size:0.72rem;">Salin</button>
        </div>
      </div>
      <div class="meta-row"><span>Tanggal &amp; Waktu</span><span id="detailDate">24 Agustus 2026, 10.42</span></div>
      <div class="meta-row"><span>Metode Pembayaran</span><strong id="detailPayment">Transfer Bank BCA</strong></div>
      <div class="meta-row">
        <span>Jasa Pengiriman</span>
        <span id="detailCourier">SembakoExpress</span>
      </div>
      <div class="meta-row" style="flex-direction:column;align-items:flex-start;gap:2px;margin-top:4px;">
        <span style="font-size:0.8rem;color:var(--text-gray);">Alamat Pengiriman:</span>
        <strong id="detailAddress" style="font-size:0.86rem;line-height:1.35;">Jl. Melati No. 21, Kebayoran Baru, Jakarta Selatan</strong>
      </div>
    </div>

    <div style="font-weight:700;font-size:0.92rem;color:var(--dark-green);margin-bottom:8px;">Daftar Produk:</div>
    <div class="order-detail-items" id="detailItems">
      <!-- Generated dynamically -->
    </div>

    <div class="order-detail-summary">
      <div class="summary-row"><span>Subtotal Produk</span><strong id="detailSubtotal">Rp133.000</strong></div>
      <div class="summary-row"><span>Ongkos Kirim</span><strong id="detailShipping">Rp10.000</strong></div>
      <div class="summary-total"><span>Total Pembayaran</span><span id="detailTotal">Rp143.000</span></div>
    </div>

    <div class="modal-close-row">
      <button type="button" class="btn btn--ghost btn--sm" data-close-modal>Tutup</button>
      <div id="detailActionSlot"></div>
    </div>
  </div>
</div>

<!-- MODAL ULASAN -->
<div class="modal-overlay" id="modalUlasan">
  <div class="modal-box modal-ulasan">
    <div class="modal-ulasan-header">
      <div style="display: flex; gap: 12px; align-items: flex-start;">
        <div class="ulasan-header-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
          </svg>
        </div>
        <div>
          <h3 style="margin:0;">Beri Ulasan Produk</h3>
          <p>Bagikan kepuasan belanja Anda untuk membantu pembeli lain</p>
          <span class="ulasan-order-badge" id="ulasanOrderBadge">Pesanan #SBK</span>
        </div>
      </div>
      <button type="button" class="btn-close-modal" data-close-ulasan title="Tutup">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <line x1="18" y1="6" x2="6" y2="18"></line>
          <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
      </button>
    </div>

    <!-- Rating Section -->
    <div class="ulasan-rating-card">
      <div class="ulasan-rating-title">Bagaimana kualitas produk & pelayanan kami?</div>
      <div id="ulasanStars" class="ulasan-stars-wrap">
        <span class="star" data-value="1" title="Sangat Kecewa">
          <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
        </span>
        <span class="star" data-value="2" title="Kurang Puas">
          <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
        </span>
        <span class="star" data-value="3" title="Cukup Baik">
          <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
        </span>
        <span class="star" data-value="4" title="Puas & Sesuai">
          <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
        </span>
        <span class="star" data-value="5" title="Sangat Puas!">
          <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
        </span>
      </div>
      <div id="ulasanRatingBadge" class="ulasan-rating-badge">
        <span id="ulasanRatingBadgeStars" style="display:inline-flex; align-items:center; gap:2px;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
        </span>
        <span id="ulasanRatingBadgeText">Sangat Puas!</span>
      </div>
      <input type="hidden" id="ulasanRating" value="5">
    </div>

    <!-- Quick Tags -->
    <span class="ulasan-tags-label">Pilih hal yang paling Anda sukai (Opsional):</span>
    <div class="ulasan-tags-list" id="ulasanTagsList">
      <button type="button" class="ulasan-tag-btn" data-tag="Kualitas produk segar & original.">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 10v12"></path><path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h3"></path></svg>
        <span>Kualitas Produk Bagus</span>
      </button>
      <button type="button" class="ulasan-tag-btn" data-tag="Pengiriman sangat cepat & kurir ramah.">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
        <span>Pengiriman Cepat</span>
      </button>
      <button type="button" class="ulasan-tag-btn" data-tag="Packing rapi dan produk aman terjaga.">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="16.5" y1="9.4" x2="7.5" y2="4.21"></line><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
        <span>Packing Aman & Rapi</span>
      </button>
      <button type="button" class="ulasan-tag-btn" data-tag="Harga bersahabat dan hemat.">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
        <span>Harga Hemat</span>
      </button>
      <button type="button" class="ulasan-tag-btn" data-tag="Pelayanan penjual responsif dan sangat membantu.">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
        <span>Pelayanan Ramah</span>
      </button>
    </div>

    <!-- Textarea -->
    <div class="ulasan-textarea-wrap">
      <label for="ulasanText">
        <span>Ulasan Anda</span>
        <span style="font-size: 0.78rem; font-weight: 400; color: #64748b;">(Wajib diisi)</span>
      </label>
      <textarea id="ulasanText" class="ulasan-textarea" rows="3" placeholder="Ceritakan kepuasan Anda terhadap kondisi barang, kesegaran sembako, atau kecepatan kurir..." maxlength="500"></textarea>
      <div class="ulasan-char-hint">
        <span>Minimal 5 karakter</span>
        <span id="ulasanCharCount">0 / 500</span>
      </div>
    </div>

    <!-- Media Upload (Foto & Video) -->
    <div style="margin-bottom: 20px;">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 8px;">
        <span style="font-weight: 600; font-size: 0.88rem; color: #1e293b;">Tambahkan Foto &amp; Video Produk</span>
        <span style="font-size: 0.74rem; font-weight: 600; color: #ea580c; background: #fff7ed; border: 1px solid #fed7aa; padding: 2px 8px; border-radius: 6px;">Foto &amp; Video</span>
      </div>

      <div class="ulasan-media-grid">
        <!-- Photo Upload Box -->
        <div class="ulasan-upload-box" id="uploadPhotoBox">
          <input type="file" id="ulasanPhoto" accept="image/*">
          <div id="uploadPlaceholder" class="ulasan-upload-placeholder">
            <div class="upload-icon-wrap">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                <circle cx="12" cy="13" r="4"></circle>
              </svg>
            </div>
            <div class="upload-title">Tambah Foto</div>
            <div class="upload-subtext">JPG, PNG (Maks 5MB)</div>
          </div>

          <div id="previewContainer" class="ulasan-preview-wrap" style="display: none;">
            <img id="photoPreview" class="ulasan-preview-img" alt="Preview Foto">
            <button type="button" id="btnRemovePhoto" class="btn-remove-media" title="Hapus Foto">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
              </svg>
            </button>
          </div>
        </div>

        <!-- Video Upload Box (Shopee style) -->
        <div class="ulasan-upload-box ulasan-upload-video-box" id="uploadVideoBox">
          <input type="file" id="ulasanVideo" accept="video/mp4,video/webm,video/ogg,video/quicktime">
          <div id="uploadVideoPlaceholder" class="ulasan-upload-placeholder">
            <div class="upload-icon-wrap upload-icon-video">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <polygon points="23 7 16 12 23 17 23 7"></polygon>
                <rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect>
              </svg>
            </div>
            <div class="upload-title">Tambah Video</div>
            <div class="upload-subtext">MP4, WebM (Maks 30MB)</div>
          </div>

          <div id="videoPreviewContainer" class="ulasan-preview-wrap" style="display: none;">
            <div class="video-preview-wrapper" id="btnPlayPreviewVideo" title="Klik untuk memutar video">
              <video id="videoPreview" class="ulasan-preview-video" muted playsinline></video>
              <div class="video-play-badge">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                  <polygon points="5 3 19 12 5 21 5 3"></polygon>
                </svg>
              </div>
            </div>
            <button type="button" id="btnRemoveVideo" class="btn-remove-media" title="Hapus Video">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
              </svg>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Actions -->
    <div class="modal-close-row" style="margin-top: 20px; padding-top: 16px; border-top: 1px solid #f1f5f9; display: flex; justify-content: flex-end; gap: 10px;">
      <button type="button" class="btn-ulasan-batal" data-close-ulasan>Batal</button>
      <button type="button" class="btn-ulasan-kirim" id="btnSubmitUlasan">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:6px;">
          <line x1="22" y1="2" x2="11" y2="13"></line>
          <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
        </svg>
        Kirim Ulasan
      </button>
    </div>
  </div>
</div>

<!-- MODAL PEMUTAR VIDEO (GAYA SHOPEE) -->
<!-- MODAL LACAK PENGIRIMAN (GAYA SHOPEE) -->
<div class="modal-overlay" id="modalTrackingShopee">
  <div class="modal-box modal-tracking-box">
    <div class="modal-tracking-header">
      <div style="display:flex;align-items:center;gap:10px;">
        <div style="width:36px;height:36px;border-radius:10px;background:#ecfdf5;color:#16a34a;display:flex;align-items:center;justify-content:center;">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
        </div>
        <div>
          <h3 style="margin:0;font-size:1.1rem;font-weight:800;color:#0f172a;">Rincian Pelacakan Pesanan</h3>
          <div style="font-size:0.78rem;color:#64748b;" id="modalTrackSub">Memuat pelacakan paket...</div>
        </div>
      </div>
      <button type="button" class="btn-close-modal" id="btnCloseTrackingModal" title="Tutup">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
      </button>
    </div>

    <div class="modal-tracking-body">
      <!-- Resi & Courier Bar -->
      <div style="display:flex;justify-content:space-between;align-items:center;background:#f8fafc;padding:12px 16px;border-radius:10px;border:1px solid #e2e8f0;margin-bottom:16px;flex-wrap:wrap;gap:10px;">
        <div>
          <span style="font-size:0.75rem;color:#64748b;display:block;">Nomor Resi:</span>
          <strong id="modalTrackResi" style="font-size:0.95rem;font-family:monospace;letter-spacing:0.5px;">SBKX20260824001ID</strong>
        </div>
        <div style="display:flex;gap:8px;">
          <button type="button" class="btn-copy-resi" id="btnModalCopyResi">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
            Salin
          </button>
          <button type="button" class="btn-contact-courier" id="btnModalContactCourier" style="padding:4px 10px;font-size:0.76rem;">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
            Chat Kurir
          </button>
        </div>
      </div>

      <!-- Shopee Mini Stepper inside modal -->
      <div style="margin-bottom:18px;">
        <div class="shopee-stepper" id="modalTrackStepper">
          <!-- Populated by JS -->
        </div>
      </div>

      <!-- Checkpoint Timeline inside modal -->
      <div style="font-weight:700;font-size:0.92rem;color:#0f172a;margin-bottom:12px;display:flex;align-items:center;gap:6px;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
        Riwayat Perjalanan:
      </div>
      <div class="tracking-timeline-list" id="modalTrackTimelineList" style="margin-bottom:16px;">
        <!-- Populated by JS -->
      </div>

      <!-- Proof of Delivery (POD) inside modal -->
      <div class="pod-box" id="modalTrackPodBox" style="display:none;margin-bottom:16px;">
        <div class="pod-image-wrap">
          <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=300&auto=format&fit=crop&q=80" alt="Bukti POD Diterima">
          <div class="pod-watermark">24/08/2026 14:05</div>
        </div>
        <div>
          <div class="pod-info-title">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
            Bukti Pengiriman Berhasil
          </div>
          <div class="pod-info-desc">
            Paket diterima oleh Dewi Anggraini (Yang bersangkutan).
          </div>
        </div>
      </div>

      <!-- Modal Footer Link -->
      <div style="display:flex;justify-content:space-between;align-items:center;padding-top:14px;border-top:1px solid #f1f5f9;margin-top:14px;">
        <a href="{{ url('/lacak-pesanan') }}" id="modalTrackFullPageLink" class="btn btn--outline btn--sm" style="display:inline-flex;align-items:center;gap:6px;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 3 21 3 21 9"></polyline><polyline points="9 21 3 21 3 15"></polyline><line x1="21" y1="3" x2="14" y2="10"></line><line x1="3" y1="21" x2="10" y2="14"></line></svg>
          Buka Halaman Pelacakan Lengkap
        </a>
        <button type="button" class="btn btn--ghost btn--sm" id="btnModalCloseTrack">Tutup</button>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
  <script src="{{ asset('js/tracking.js') }}"></script>
  <script src="{{ asset('js/riwayat.js') }}"></script>
@endsection

