@extends('layouts.app')

@section('title', 'SembakoKu - Belanja Sembako Online Lebih Mudah')

@section('styles')
<style>
@keyframes cardFadeIn {
  from {
    opacity: 0;
    transform: translateY(8px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
.card-fade-in {
  animation: cardFadeIn 0.28s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

/* Styling Hero Image Cards */
.hero-image-card {
  overflow: hidden;
  position: relative;
  background: #ffffff;
  border-radius: 22px;
}
.hero-image-card img {
  width: 100%;
  height: 100%;
  min-height: 185px;
  object-fit: cover;
  display: block;
  border-radius: 22px;
  transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}
.hero-image-card:hover img {
  transform: scale(1.08);
}

/* Styling Ulasan Pelanggan Gaya Shopee */
.review-card-item {
  background: var(--white);
  border: 1px solid #eef2f6;
  border-radius: 14px;
  padding: 20px 22px;
  display: flex;
  flex-direction: column;
  gap: 8px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
  transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s ease, border-color 0.2s ease;
  position: relative;
}
.review-card-item:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.07);
  border-color: #cbd5e1;
}

/* User Header */
.shopee-review-user-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
}
.shopee-review-user-left {
  display: flex;
  align-items: center;
  gap: 10px;
  min-width: 0;
  flex: 1;
}
.shopee-review-user-meta {
  display: flex;
  flex-direction: column;
  gap: 2px;
  min-width: 0;
}
.shopee-review-avatar {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  object-fit: cover;
  border: 1.5px solid #e2e8f0;
  flex-shrink: 0;
  background: #f1f5f9;
}
.shopee-review-avatar-fallback {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: linear-gradient(135deg, #16a34a, #84cc16);
  color: #ffffff;
  font-weight: 700;
  font-size: 0.88rem;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  border: 1.5px solid #e2e8f0;
}
.shopee-review-username {
  font-size: 0.92rem;
  font-weight: 600;
  color: #1e293b;
  line-height: 1.25;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.shopee-review-date {
  font-size: 0.74rem;
  color: #94a3b8;
  white-space: nowrap;
  line-height: 1.2;
}
.shopee-review-user-right {
  display: flex;
  align-items: center;
  justify-content: flex-end;
  flex-shrink: 0;
}
.shopee-review-like-btn {
  background: none;
  border: none;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 4px;
  color: #94a3b8;
  font-size: 0.76rem;
  padding: 4px 6px;
  border-radius: 6px;
  transition: all 0.15s ease;
}
.shopee-review-like-btn:hover, .shopee-review-like-btn.liked {
  color: var(--primary-green);
  background: var(--soft-green);
}

/* Stars Rating */
.shopee-review-stars {
  display: flex;
  align-items: center;
  gap: 2px;
  margin-top: 1px;
}
.shopee-review-stars svg {
  width: 15px;
  height: 15px;
  fill: #ffaa00;
  stroke: #ffaa00;
}

/* Variasi Tag */
.shopee-review-variation {
  font-size: 0.78rem;
  color: #64748b;
  margin-top: 0;
  margin-bottom: 2px;
  line-height: 1.35;
}

/* Comment text */
.shopee-review-comment {
  font-size: 0.92rem;
  color: #1e293b;
  line-height: 1.55;
  margin: 2px 0 8px 0;
  word-break: break-word;
}

/* Media Gallery (Shopee Video & Photo Row) */
.shopee-review-media-gallery {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
  margin-top: 2px;
}

.shopee-media-thumb {
  width: 96px;
  height: 105px;
  border-radius: 8px;
  overflow: hidden;
  position: relative;
  cursor: pointer;
  border: 1px solid #e2e8f0;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
  background: #0f172a;
  transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s ease, border-color 0.2s ease;
  flex-shrink: 0;
}
.shopee-media-thumb:hover {
  transform: translateY(-2px) scale(1.03);
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
  border-color: var(--primary-green);
}
.shopee-media-thumb img,
.shopee-media-thumb video {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

/* Video specific elements */
.shopee-video-thumb .shopee-play-icon {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 32px;
  height: 32px;
  border-radius: 50%;
  background: rgba(0, 0, 0, 0.55);
  border: 1.5px solid rgba(255, 255, 255, 0.85);
  color: #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: transform 0.2s ease, background 0.2s ease;
  pointer-events: none;
}
.shopee-video-thumb:hover .shopee-play-icon {
  transform: translate(-50%, -50%) scale(1.15);
  background: rgba(22, 101, 52, 0.85);
  border-color: #ffffff;
}

.shopee-video-bar {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  height: 28px;
  background: linear-gradient(to top, rgba(0, 0, 0, 0.85) 0%, rgba(0, 0, 0, 0.5) 70%, transparent 100%);
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 8px;
  color: #ffffff;
  pointer-events: none;
}
.shopee-eq-bars {
  display: inline-flex;
  align-items: flex-end;
  gap: 2px;
  height: 12px;
}
.shopee-eq-bars span {
  display: inline-block;
  width: 2.5px;
  background-color: #ffffff;
  border-radius: 1px;
}
.shopee-eq-bars span:nth-child(1) { height: 6px; }
.shopee-eq-bars span:nth-child(2) { height: 11px; }
.shopee-eq-bars span:nth-child(3) { height: 7px; }

.shopee-video-duration {
  font-size: 0.72rem;
  font-weight: 700;
  color: #ffffff;
  letter-spacing: 0.5px;
}

/* Admin Reply Box */
.shopee-admin-reply-box {
  background: #f8fafc;
  border-left: 3px solid #16a34a;
  border-radius: 0 8px 8px 0;
  padding: 10px 14px;
  font-size: 0.82rem;
  color: #334155;
  line-height: 1.45;
  margin-top: 6px;
}
.shopee-admin-reply-title {
  font-weight: 700;
  color: #166534;
  margin-bottom: 3px;
  display: flex;
  align-items: center;
  gap: 5px;
}
.promo-banner-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 24px;
}
@media (max-width: 640px) {
  .promo-banner-grid {
    grid-template-columns: 1fr;
    gap: 16px;
  }
}
</style>
@endsection

@section('content')
<!-- ============== HERO SECTION ============== -->
<section class="hero">
  <div class="container">
    <div class="hero-copy">
      <h1>Belanja Sembako Jadi Lebih Mudah</h1>
      <p>Belanja kebutuhan pokok sehari-hari secara praktis dengan harga terjangkau dan informasi stok yang selalu terupdate.</p>
      <div class="hero-cta">
        <a href="{{ url('/produk') }}" class="btn btn--primary">Belanja Sekarang</a>
        <a href="{{ url('/produk') }}" class="btn btn--outline">Lihat Produk</a>
      </div>
      <div style="margin-top:26px;" class="hero-stat">
        <span>500+</span> produk sembako siap dipesan hari ini
      </div>
    </div>

    <div class="hero-visual">
      <div class="hero-grid">
        <div class="hero-image-card">
          <img src="{{ asset('images/hero/hero-1.png') }}" alt="Toko Beras & Sembako Cap Dua Arwana">
        </div>
        <div class="hero-image-card hero-image-card--offset">
          <img src="{{ asset('images/hero/hero-2.png') }}" alt="Paket Sembako Lengkap">
        </div>
        <div class="hero-image-card hero-image-card--bottom">
          <img src="{{ asset('images/hero/hero-3.png') }}" alt="Kebutuhan Dapur & Bahan Pokok">
        </div>
        <div class="hero-image-card hero-image-card--negative">
          <img src="{{ asset('images/hero/hero-4.png') }}" alt="Grosir Toko Kelontong Sembako">
        </div>
      </div>
      <div class="hero-float hero-float--tl"><span class="dot"></span> Stok selalu update</div>
      <div class="hero-float hero-float--br"><span class="dot"></span> 3.400+ pelanggan puas</div>
    </div>
  </div>
</section>

<!-- ============== PROMO BANNER (Sales of the month) ============== -->
<section class="section section--tight">
  <div class="container promo-banner-grid">
    <div style="background:var(--dark-green);border-radius:var(--radius-lg);padding:40px;color:var(--white);display:flex;flex-direction:column;justify-content:center;align-items:flex-start;min-height:220px;box-shadow:var(--shadow-sm);">
      <span class="eyebrow" style="background:rgba(255,255,255,0.15);color:var(--light-lime);margin-bottom:16px;">Promo Bulan Ini</span>
      <h3 style="font-family:var(--font-display);font-size:1.6rem;line-height:1.3;margin-bottom:24px;">Diskon Sembako <br>Hingga 20%</h3>
      <a href="{{ url('/produk') }}" class="btn btn--lime btn--sm" style="margin-top:auto;">Belanja Sekarang</a>
    </div>
    <div style="background:var(--light-green);border-radius:var(--radius-lg);padding:40px;color:var(--dark-green);display:flex;flex-direction:column;justify-content:center;align-items:flex-start;min-height:220px;box-shadow:var(--shadow-sm);">
      <span class="eyebrow" style="background:var(--white);color:var(--primary-green);margin-bottom:16px;border:1px solid rgba(46,125,50,0.1);">Kualitas Terjamin</span>
      <h3 style="font-family:var(--font-display);font-size:1.6rem;line-height:1.3;margin-bottom:24px;">Beras &amp; Bahan Pokok<br>Segar Setiap Hari</h3>
      <a href="{{ url('/produk') }}" class="btn btn--primary btn--sm" style="margin-top:auto;">Lihat Produk</a>
    </div>
  </div>
</section>

<!-- ============== SECTION KATEGORI ============== -->
<section class="section" id="kategori">
  <div class="container">
    <div class="section-head">
      <div>
        <h2 class="section-title">Kategori Populer</h2>
      </div>
      <a href="{{ url('/produk') }}" class="btn btn--ghost btn--sm">Lihat Semua</a>
    </div>

    <div class="category-grid">
      <a href="{{ url('/produk') }}" class="category-card"><div class="category-icon" style="overflow:hidden;"><img src="{{ config('products.data.beras_premium_5_kg.image') }}" style="width:100%;height:100%;object-fit:cover;" alt="Beras"></div><h3>Beras</h3><p>24 Produk</p></a>
      <a href="{{ url('/produk') }}" class="category-card"><div class="category-icon" style="overflow:hidden;"><img src="{{ config('products.data.minyak_goreng_1_liter.image') }}" style="width:100%;height:100%;object-fit:cover;" alt="Minyak"></div><h3>Minyak</h3><p>16 Produk</p></a>
      <a href="{{ url('/produk') }}" class="category-card"><div class="category-icon" style="overflow:hidden;"><img src="{{ config('products.data.gula_pasir_1_kg.image') }}" style="width:100%;height:100%;object-fit:cover;" alt="Gula"></div><h3>Gula</h3><p>12 Produk</p></a>
      <a href="{{ url('/produk') }}" class="category-card"><div class="category-icon" style="overflow:hidden;"><img src="{{ config('products.data.telur_ayam_1_kg.image') }}" style="width:100%;height:100%;object-fit:cover;" alt="Telur"></div><h3>Telur</h3><p>9 Produk</p></a>
      <a href="{{ url('/produk') }}" class="category-card"><div class="category-icon" style="overflow:hidden;"><img src="{{ config('products.data.mie_instan_goreng.image') }}" style="width:100%;height:100%;object-fit:cover;" alt="Mie Instan"></div><h3>Mie Instan</h3><p>32 Produk</p></a>
      <a href="{{ url('/produk') }}" class="category-card"><div class="category-icon" style="overflow:hidden;"><img src="{{ config('products.data.sirup_jeruk.image') }}" style="width:100%;height:100%;object-fit:cover;" alt="Minuman"></div><h3>Minuman</h3><p>27 Produk</p></a>
      <a href="{{ url('/produk') }}" class="category-card"><div class="category-icon" style="overflow:hidden;"><img src="{{ config('products.data.kecap_asin.image') }}" style="width:100%;height:100%;object-fit:cover;" alt="Bumbu Dapur"></div><h3>Bumbu Dapur</h3><p>21 Produk</p></a>
      <a href="{{ url('/produk') }}" class="category-card"><div class="category-icon" style="overflow:hidden;"><img src="{{ asset('images/kebutuhan_rumah.png') }}" style="width:100%;height:100%;object-fit:cover;" alt="Kebutuhan Rumah"></div><h3>Kebutuhan Rumah</h3><p>18 Produk</p></a>
    </div>
  </div>
</section>

<!-- ============== PRODUK TERLARIS ============== -->
<section class="section section--soft">
  <div class="container">
    <div class="section-head">
      <div>
        <h2 class="section-title">Produk Terlaris</h2>
        <p class="section-sub">Kebutuhan pokok paling banyak dipesan pelanggan SembakoKu minggu ini.</p>
      </div>
      <div class="pill-tabs" id="terlarisTabs">
        <button type="button" class="pill-tab active" data-filter="all">Semua</button>
        <button type="button" class="pill-tab" data-filter="beras">Beras</button>
        <button type="button" class="pill-tab" data-filter="minyak">Minyak</button>
        <button type="button" class="pill-tab" data-filter="sembako">Sembako</button>
      </div>
    </div>

    <div class="product-grid" id="homeProductGrid">
      <p style="text-align:center; grid-column:1/-1;">Memuat produk...</p>
    </div>
  </div>
</section>

<!-- ============== SECTION KEUNGGULAN ============== -->
<section class="section" id="tentang">
  <div class="container">
    <div class="section-head">
      <div>
        <h2 class="section-title">Keunggulan Belanja di SembakoKu</h2>
      </div>
    </div>
    <div class="feature-grid">
      <div class="feature-card">
        <div class="feature-icon" style="display:flex;align-items:center;justify-content:center;"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg></div>
        <h3>Belanja Mudah</h3>
        <p>Belanja kebutuhan sehari-hari tanpa harus datang langsung ke toko.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon" style="display:flex;align-items:center;justify-content:center;"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg></div>
        <h3>Stok Terupdate</h3>
        <p>Informasi ketersediaan produk selalu ditampilkan secara real-time.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon" style="display:flex;align-items:center;justify-content:center;"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg></div>
        <h3>Harga Terjangkau</h3>
        <p>Harga produk dapat dilihat dengan jelas tanpa biaya tersembunyi.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon" style="display:flex;align-items:center;justify-content:center;"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg></div>
        <h3>Pembayaran Mudah</h3>
        <p>Proses pembayaran dibuat sederhana, praktis, dan aman.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============== SECTION ULASAN ============== -->
<section class="section section--soft" id="section-ulasan">
  <div class="container">
    <div class="section-head">
      <div>
        <h2 class="section-title">Ulasan Pelanggan</h2>
        <p class="section-subtitle" style="color:var(--text-gray);margin-top:4px;">Pengalaman nyata berbelanja sembako hemat, cepat, dan terpercaya</p>
      </div>
    </div>
    <div class="product-grid" id="ulasanGrid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
      <!-- Generated dynamically by JS -->
    </div>
  </div>
</section>

<!-- ============== CTA SECTION ============== -->
<section class="section">
  <div class="cta-section">
    <h2>Belanja Kebutuhan Harian Lebih Praktis</h2>
    <p>Ribuan produk sembako pilihan, harga jelas, stok selalu update. Yuk mulai belanja sekarang bersama SembakoKu.</p>
    <a href="{{ url('/produk') }}" class="btn btn--lime">Mulai Belanja</a>
  </div>
</section>

<!-- MODAL PEMUTAR VIDEO REVIEW (BERANDA) -->
<div id="homeVideoModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.85);backdrop-filter:blur(4px);z-index:999999;align-items:center;justify-content:center;padding:16px;">
  <div style="background:#0f172a;color:#fff;border-radius:16px;padding:16px;width:95%;max-width:560px;position:relative;box-shadow:0 25px 50px -12px rgba(0,0,0,0.5);">
    <button type="button" onclick="window.closeHomeVideo()" style="position:absolute;top:-12px;right:-12px;width:34px;height:34px;border-radius:50%;background:#ffffff;border:none;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 4px 12px rgba(0,0,0,0.3);z-index:10;">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#222" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
    </button>
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
      <span style="font-size:0.72rem;font-weight:700;text-transform:uppercase;background:#ea580c;color:#fff;padding:3px 8px;border-radius:4px;">▶ Video Ulasan</span>
      <span id="homeVideoTitle" style="font-size:0.88rem;font-weight:600;color:#e2e8f0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">Video Ulasan Pelanggan</span>
    </div>
    <video id="homeVideoPlayer" controls playsinline style="width:100%;max-height:65vh;border-radius:10px;background:#000;outline:none;display:block;"></video>
  </div>
</div>

<!-- MODAL LIGHTBOX FOTO REVIEW (BERANDA) -->
<div id="homePhotoModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.88);backdrop-filter:blur(4px);z-index:999999;align-items:center;justify-content:center;padding:16px;">
  <div style="position:relative;max-width:90vw;max-height:85vh;display:flex;flex-direction:column;align-items:center;">
    <button type="button" onclick="window.closeHomePhoto()" style="position:absolute;top:-14px;right:-14px;width:34px;height:34px;border-radius:50%;background:#ffffff;border:none;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 4px 12px rgba(0,0,0,0.3);z-index:10;">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#222" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
    </button>
    <img id="homePhotoImg" src="" alt="Foto Ulasan Pelanggan" style="max-width:100%;max-height:80vh;border-radius:12px;object-fit:contain;box-shadow:0 25px 50px -12px rgba(0,0,0,0.5);">
    <div id="homePhotoCaption" style="margin-top:10px;color:#f8fafc;font-size:0.88rem;font-weight:600;text-align:center;">Foto Ulasan</div>
  </div>
</div>

<!-- ============== FOOTER ============== -->
@endsection

@section('scripts')
<script>
// Modal Video & Foto Controls
window.playHomeVideo = function(videoUrl, customerName) {
  const modal = document.getElementById('homeVideoModal');
  const player = document.getElementById('homeVideoPlayer');
  const title = document.getElementById('homeVideoTitle');
  if (!modal || !player) return;

  if (title) {
    title.textContent = customerName ? `Ulasan dari ${customerName}` : 'Video Ulasan Pelanggan';
  }
  player.src = videoUrl;
  modal.style.display = 'flex';
  player.play().catch(() => {});
};

window.closeHomeVideo = function() {
  const modal = document.getElementById('homeVideoModal');
  const player = document.getElementById('homeVideoPlayer');
  if (player) {
    player.pause();
    player.currentTime = 0;
    player.src = '';
  }
  if (modal) modal.style.display = 'none';
};

window.viewHomePhoto = function(photoUrl, customerName) {
  const modal = document.getElementById('homePhotoModal');
  const img = document.getElementById('homePhotoImg');
  const caption = document.getElementById('homePhotoCaption');
  if (!modal || !img) return;

  img.src = photoUrl;
  if (caption) caption.textContent = customerName ? `Foto ulasan dari ${customerName}` : 'Foto Ulasan Pelanggan';
  modal.style.display = 'flex';
};

window.closeHomePhoto = function() {
  const modal = document.getElementById('homePhotoModal');
  const img = document.getElementById('homePhotoImg');
  if (img) img.src = '';
  if (modal) modal.style.display = 'none';
};

document.addEventListener('DOMContentLoaded', async () => {
    // Backdrop click listeners for modals
    document.getElementById('homeVideoModal')?.addEventListener('click', (e) => {
      if (e.target.id === 'homeVideoModal') window.closeHomeVideo();
    });
    document.getElementById('homePhotoModal')?.addEventListener('click', (e) => {
      if (e.target.id === 'homePhotoModal') window.closeHomePhoto();
    });

    // 1. Fetch & Render Home Products
    const grid = document.getElementById('homeProductGrid');
    if(grid) {
        try {
            const res = await window.apiFetch('/products?limit=8');
            const products = res.data.data || res.data;
            const formatRp = (num) => 'Rp' + Number(num).toLocaleString('id-ID');

            grid.innerHTML = '';
            products.forEach(p => {
                const isOut = p.stock <= 0;
                const imgUrl = p.image_url || 'https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';
                const promoBadge = p.discount ? '<span class="badge badge--promo">Promo</span>' : '';
                
                grid.innerHTML += `
                    <a href="/produk/${p.slug || p.id}" class="product-card" ${isOut ? 'style="opacity:0.6"' : ''}>
                        <div class="product-thumb">
                            <img src="${imgUrl}" alt="${p.name}" style="width:100%;aspect-ratio:1/1;object-fit:contain;" loading="lazy">
                            <button class="wish-btn" data-product-id="${p.id}" aria-label="Favorit" title="Tambah ke Favorit" type="button">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                            </button>
                            ${promoBadge}
                        </div>
                        <div class="product-body">
                            <span class="product-category">${p.category ? p.category.name : '-'}</span>
                            <h3 class="product-name">${p.name}</h3>
                            <span class="product-stock ${isOut ? 'low' : ''}" style="${isOut ? 'color:var(--danger)' : ''}">${isOut ? 'Stok Habis' : 'Stok: ' + p.stock}</span>
                            <div class="product-price-row">
                                <span class="product-price">${formatRp(p.price)}</span>
                                <button class="add-cart-btn" data-id="${p.id}" ${isOut ? 'disabled style="background:#ccc;cursor:not-allowed;"' : ''}>
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                </button>
                            </div>
                        </div>
                    </a>
                `;
            });

            if (window.initWishlistButtons) window.initWishlistButtons();

            // Add to cart event
            grid.querySelectorAll('.add-cart-btn').forEach(btn => {
                btn.addEventListener('click', async (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    try {
                        const id = btn.getAttribute('data-id');
                        const res2 = await window.apiFetch('/cart/add', {
                            method: 'POST',
                            body: JSON.stringify({ product_id: id, qty: 1 })
                        });
                        showToast(res2.message || 'Berhasil ditambahkan ke keranjang!');
                        if(window.updateCartBadge) window.updateCartBadge();
                    } catch(err) {
                        showToast(err.message || 'Gagal menambahkan ke keranjang', 'error');
                        if(err.status === 401) window.location.href = '/login';
                    }
                });
            });
        } catch(err) {
            grid.innerHTML = '<p style="text-align:center; grid-column:1/-1; color:red;">Gagal memuat produk. Silakan coba lagi.</p>';
        }
    }

    // 2. Fetch & Render Dynamic Reviews from Database
    const ulasanGrid = document.getElementById('ulasanGrid');
    if (ulasanGrid) {
      function getInitials(name) {
        if (!name) return 'U';
        const parts = name.trim().split(/\s+/);
        if (parts.length >= 2) return (parts[0][0] + parts[1][0]).toUpperCase();
        return name.substring(0, 2).toUpperCase();
      }

      function renderStars(rating) {
        let starsHtml = '';
        for (let s = 1; s <= 5; s++) {
          starsHtml += s <= rating 
            ? '<svg width="15" height="15" viewBox="0 0 24 24" fill="#F59E0B" stroke="#F59E0B" stroke-width="1" style="vertical-align:middle;margin-right:2px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>'
            : '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#CBD5E1" stroke-width="1.5" style="vertical-align:middle;margin-right:2px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>';
        }
        return starsHtml;
      }

      try {
        const res = await window.apiFetch('/reviews?per_page=6');
        const apiReviews = (res.data && res.data.data) ? res.data.data : (res.data || []);

        const fallbackReviews = [
          { 
            customer_name: 'ferry.1791', 
            user_avatar: 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100&auto=format&fit=crop&q=80',
            rating: 5, 
            formatted_date: '2026-09-18 14:20', 
            variation: 'Beras Premium 5 Kg, Sak',
            comment: "Barang datang sesuai deskripsi... Cocok dipakai sehari2. Berasnya pulen wangi dan sangat bersih!",
            video_url: '/storage/reviews/videos/OKWplJc323lNKXRhTk6SgRfrR6ol0fyg8sTmwjh6.mp4',
            video_duration: '0:03',
            photo_url: '/images/products/beras_premium_5_kg.jpg',
            likes: 6
          },
          { 
            customer_name: 'dewi.anggraini', 
            user_avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&auto=format&fit=crop&q=80',
            rating: 5, 
            formatted_date: '2026-09-19 11:35', 
            variation: 'Minyak Goreng, 1 Liter Pouch',
            comment: "Minyaknya jernih banget, kemasan rapat tidak ada rembesan sedikit pun. Pengiriman cuma 1 jam sampai!",
            video_url: '/storage/reviews/videos/OKWplJc323lNKXRhTk6SgRfrR6ol0fyg8sTmwjh6.mp4',
            video_duration: '0:03',
            photo_url: '/images/products/minyak_goreng_1_liter.jpg',
            likes: 14
          },
          { 
            customer_name: 'budi.santoso', 
            user_avatar: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&auto=format&fit=crop&q=80',
            rating: 5, 
            formatted_date: '2026-09-20 08:45', 
            variation: 'Telur Ayam Segar, 1 Kg Pack',
            comment: "Packing kardus tebal dan ada tray telur, sampai aman tanpa ada yang retak/pecah. Puas banget belanja di SembakoKu!",
            photo_url: '/images/products/telur_ayam_1_kg.jpg',
            admin_reply: 'Terima kasih banyak kak Budi atas ulasan bintang 5 dan kepercayaannya! Ditunggu pesanan berikutnya 🙏',
            likes: 4
          },
          { 
            customer_name: 'siti.rahmawati', 
            user_avatar: 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&auto=format&fit=crop&q=80',
            rating: 5, 
            formatted_date: '2026-09-20 15:10', 
            variation: 'Gula Pasir Kristal Putih, 1 Kg',
            comment: "Gula pasir putih butiran bersih dan manis alami. Harga jauh lebih murah dari supermarket.",
            photo_url: '/images/products/gula_pasir_1_kg.jpg',
            likes: 8
          }
        ];

        const list = (Array.isArray(apiReviews) && apiReviews.length > 0) ? apiReviews : fallbackReviews;

        ulasanGrid.innerHTML = list.map((r) => {
          const rawName = r.customer_name || r.name || 'Pelanggan';
          const name = rawName.includes('.') ? rawName : rawName.toLowerCase().replace(/\s+/g, '.');
          const initials = getInitials(rawName);
          const date = r.formatted_date || r.date || '2026-09-20 14:20';
          const comment = r.comment || r.text || '-';
          const variation = r.variation || (r.product ? (r.product.name + (r.product.unit ? ', ' + r.product.unit : '')) : (r.order && r.order.items && r.order.items[0] ? r.order.items[0].product_name : 'Kemasan 1 Kg'));
          const avatarUrl = r.user_avatar || r.avatar || null;
          const likes = r.likes || Math.floor(Math.random() * 8) + 1;

          // Media (Photo & Video Shopee style)
          let mediaHtml = '';
          if (r.photo_url || r.video_url) {
            mediaHtml = '<div class="shopee-review-media-gallery">';
            
            // Video Thumbnail
            if (r.video_url) {
              const safeVideo = r.video_url.replace(/"/g, '&quot;');
              const safeName = rawName.replace(/'/g, "\\'");
              const duration = r.video_duration || '0:03';
              mediaHtml += `
                <div class="shopee-media-thumb shopee-video-thumb" onclick="window.playHomeVideo('${safeVideo}', '${safeName}')" title="Klik untuk memutar video ulasan">
                  <video src="${safeVideo}#t=0.1" preload="metadata" muted playsinline></video>
                  <div class="shopee-play-icon">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
                  </div>
                  <div class="shopee-video-bar">
                    <div class="shopee-eq-bars" title="Audio">
                      <span></span><span></span><span></span>
                    </div>
                    <span class="shopee-video-duration">${duration}</span>
                  </div>
                </div>
              `;
            }

            // Photo Thumbnail
            if (r.photo_url) {
              const safePhoto = r.photo_url.replace(/"/g, '&quot;');
              const safeName = rawName.replace(/'/g, "\\'");
              mediaHtml += `
                <div class="shopee-media-thumb shopee-photo-thumb" onclick="window.viewHomePhoto('${safePhoto}', '${safeName}')" title="Klik untuk melihat foto ulasan">
                  <img src="${safePhoto}" alt="Foto Ulasan ${safeName}" loading="lazy" onerror="this.onerror=null; this.src='/images/products/telur_ayam_1_kg.jpg';">
                </div>
              `;
            }

            mediaHtml += '</div>';
          }

          // Official admin reply
          let replyHtml = '';
          if (r.admin_reply) {
            replyHtml = `
              <div class="shopee-admin-reply-box">
                <div class="shopee-admin-reply-title">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                  Respon Penjual:
                </div>
                <div>${r.admin_reply}</div>
              </div>
            `;
          }

          const avatarElement = avatarUrl 
            ? `<img src="${avatarUrl}" class="shopee-review-avatar" alt="${name}" onerror="this.outerHTML='<div class=\\'shopee-review-avatar-fallback\\'>${initials}</div>'">`
            : `<div class="shopee-review-avatar-fallback">${initials}</div>`;

          return `
            <div class="review-card-item card-fade-in">
              <!-- Top Row: User Avatar, Name, Date, Options/Like -->
              <div class="shopee-review-user-row">
                <div class="shopee-review-user-left">
                  ${avatarElement}
                  <div class="shopee-review-user-meta">
                    <span class="shopee-review-username" title="${name}">${name}</span>
                    <span class="shopee-review-date">${date}</span>
                  </div>
                </div>
                <div class="shopee-review-user-right">
                  <button type="button" class="shopee-review-like-btn" onclick="this.classList.toggle('liked'); const c=this.querySelector('.like-cnt'); c.textContent=parseInt(c.textContent)+(this.classList.contains('liked')?1:-1);" title="Ulasan ini membantu">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"></path></svg>
                    <span class="like-cnt">${likes}</span>
                  </button>
                </div>
              </div>

              <!-- Row 2: Gold Stars -->
              <div class="shopee-review-stars">
                ${renderStars(r.rating || 5)}
              </div>

              <!-- Row 3: Variation tag -->
              <div class="shopee-review-variation">
                Variasi: ${variation}
              </div>

              <!-- Row 4: Review text -->
              <div class="shopee-review-comment">
                ${comment}
              </div>

              <!-- Row 5: Media Attachments (Video with 0:03 duration & Photo side by side) -->
              ${mediaHtml}

              <!-- Row 6: Admin Store Response if any -->
              ${replyHtml}
            </div>
          `;
        }).join('');
      } catch(err) {
        console.error('Error loading reviews:', err);
      }
    }
});
</script>
@endsection
