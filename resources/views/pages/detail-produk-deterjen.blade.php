@extends('layouts.app')

@section('title', 'Deterjen Bubuk — SembakoKu')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/detail.css') }}">
@endsection

@section('content')
<div class="breadcrumb">
  <div class="container">
    <a href="{{ url('/') }}">Beranda</a><span>/</span><a href="{{ url('/produk') }}">Produk</a><span>/</span>Deterjen Bubuk
  </div>
</div>

<section class="section section--tight">
  <div class="container">
    <div class="detail-layout">

      <div>
        <div class="detail-gallery-main"><img src="{{ config('products.data.deterjen_bubuk.image') }}" alt="Deterjen Bubuk" onerror="this.onerror=null; this.src='https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';" style="width:100%;aspect-ratio:1/1;object-fit:contain;" loading="eager"></div>
      </div>

      <div class="detail-info">
        <span class="product-category">Kebutuhan Rumah</span>
        <h1>Deterjen Bubuk</h1>
        <div class="detail-rating">⭐⭐⭐⭐<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:#D1D5DB; margin-right:1px; vertical-align:middle;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg> <span>(4.6 · 287 ulasan)</span></div>
        <div class="detail-price-box">
          <span class="detail-price">Rp22.000</span>
        </div>
        <span class="detail-stock"> Stok tersedia: 37</span>
        <p class="detail-desc">Produk berkualitas tinggi dengan garansi kepuasan pelanggan. Dipilih khusus untuk memenuhi kebutuhan sehari-hari keluarga Indonesia.</p>

        <div class="qty-selector">
          <button class="qty-minus" type="button">-</button>
          <input type="number" value="1" min="1" max="37">
          <button class="qty-plus" type="button">+</button>
        </div>

        <div class="detail-actions">
          <button class="btn btn--outline add-cart-btn-detail" onclick="showToast('Deterjen Bubuk ditambahkan ke keranjang')">Tambah ke Keranjang</button>
          <a href="{{ url('/checkout') }}" class="btn btn--primary">Beli Sekarang</a>
        </div>

        <ul class="detail-meta-list">
          <li><span>Kategori</span><strong>Kebutuhan Rumah</strong></li>
          <li><span>Berat</span><strong>1000 gram</strong></li>
          <li><span>Ketersediaan</span><strong>Tersedia</strong></li>
          <li><span>Estimasi Pengiriman</span><strong>1–2 hari kerja</strong></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="section section--soft">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Produk Terkait</span>
        <h2 class="section-title">Mungkin Anda Suka</h2>
      </div>
    </div>
    <div class="product-grid">
      <a href="{{ url('/detail-produk-sabun') }}" class="product-card">
        <div class="product-thumb"><img src="{{ config('products.data.sabun_cuci_piring.image') }}" alt="Sabun Cuci Piring" onerror="this.onerror=null; this.src='https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';" style="width:100%;aspect-ratio:1/1;object-fit:contain;" loading="lazy"><span class="badge badge--promo">Promo</span></div>
        <div class="product-body"><span class="product-category">Kebutuhan Rumah</span><h3 class="product-name">Sabun Cuci Piring</h3><span class="product-stock">Stok: 33</span>
          <div class="product-price-row"><span class="product-price">Rp12.500</span><button class="add-cart-btn" onclick="event.preventDefault()"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></button></div>
        </div>
      </a>
      <a href="{{ url('/detail-produk-kopi') }}" class="product-card">
        <div class="product-thumb"><img src="{{ config('products.data.kopi_bubuk_sachet_10pcs.image') }}" alt="Kopi Bubuk Sachet 10pcs" onerror="this.onerror=null; this.src='https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';" style="width:100%;aspect-ratio:1/1;object-fit:contain;" loading="lazy"></div>
        <div class="product-body"><span class="product-category">Minuman</span><h3 class="product-name">Kopi Bubuk Sachet 10pcs</h3><span class="product-stock">Stok: 70</span>
          <div class="product-price-row"><span class="product-price">Rp15.000</span><button class="add-cart-btn" onclick="event.preventDefault()"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></button></div>
        </div>
      </a>
      <a href="{{ url('/detail-produk-kecap-asin') }}" class="product-card">
        <div class="product-thumb"><img src="{{ config('products.data.kecap_asin.image') }}" alt="Kecap Asin" onerror="this.onerror=null; this.src='https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';" style="width:100%;aspect-ratio:1/1;object-fit:contain;" loading="lazy"></div>
        <div class="product-body"><span class="product-category">Bumbu Dapur</span><h3 class="product-name">Kecap Asin</h3><span class="product-stock">Stok: 44</span>
          <div class="product-price-row"><span class="product-price">Rp32.000</span><button class="add-cart-btn" onclick="event.preventDefault()"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></button></div>
        </div>
      </a>
      <a href="{{ url('/detail-produk-madu') }}" class="product-card">
        <div class="product-thumb"><img src="{{ config('products.data.madu_murni.image') }}" alt="Madu Murni" onerror="this.onerror=null; this.src='https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';" style="width:100%;aspect-ratio:1/1;object-fit:contain;" loading="lazy"></div>
        <div class="product-body"><span class="product-category">Sembako</span><h3 class="product-name">Madu Murni</h3><span class="product-stock">Stok: 19</span>
          <div class="product-price-row"><span class="product-price">Rp45.000</span><button class="add-cart-btn" onclick="event.preventDefault()"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></button></div>
        </div>
      </a>
    </div>
  </div>
</section>
@endsection

@section('scripts')
@endsection
