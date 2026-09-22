@extends('layouts.app')

@section('title', 'Mie Instan Goreng — SembakoKu')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/detail.css') }}">
@endsection

@section('content')
<div class="breadcrumb"><div class="container"><a href="{{ url('/') }}">Beranda</a><span>/</span><a href="{{ url('/produk') }}">Produk</a><span>/</span>Mie Instan Goreng</div></div>
<section class="section section--tight"><div class="container"><div class="detail-layout">
  <div>
    <div class="detail-gallery-main"><img src="{{ config('products.data.mie_instan_goreng.image') }}" alt="Mie Instan Goreng" onerror="this.onerror=null; this.src='https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';" style="width:100%;aspect-ratio:1/1;object-fit:contain;" loading="eager"></div>
  </div>
  <div class="detail-info">
    <span class="product-category">Mie Instan</span>
    <h1>Mie Instan Goreng</h1>
    <div class="detail-rating">⭐⭐⭐⭐⭐ <span>(4.7 · 88 ulasan)</span></div>
    <div class="detail-price-box"><span class="detail-price">Rp3.500</span></div>
    <span class="detail-stock"> Stok tersedia: 120</span>
    <p class="detail-desc">Mie instan goreng dengan rasa yang familiar dan praktis untuk hidangan cepat saat Anda ingin makan tanpa repot. Cocok untuk stok di rumah dan kebutuhan siang hari.</p>
    <div class="qty-selector"><button class="qty-minus" type="button">-</button><input type="number" value="1" min="1" max="120"><button class="qty-plus" type="button">+</button></div>
    <div class="detail-actions"><button class="btn btn--outline add-cart-btn-detail" onclick="showToast('Mie Instan Goreng ditambahkan ke keranjang')">Tambah ke Keranjang</button><a href="{{ url('/checkout') }}" class="btn btn--primary">Beli Sekarang</a></div>
    <ul class="detail-meta-list"><li><span>Kategori</span><strong>Mie Instan</strong></li><li><span>Berat</span><strong>85 g</strong></li><li><span>Kode Produk</span><strong>SBK-0005</strong></li><li><span>Estimasi Pengiriman</span><strong>1–2 hari kerja</strong></li></ul>
  </div>
</div></div></section>
<section class="section section--soft"><div class="container"><div class="section-head"><div><span class="eyebrow">Produk Terkait</span><h2 class="section-title">Mungkin Anda Suka</h2></div></div>
<div class="product-grid">
  <a href="{{ url('/detail-produk-minyak') }}" class="product-card"><div class="product-thumb"><img src="{{ config('products.data.minyak_goreng_1_liter.image') }}" alt="Minyak Goreng 1 Liter" onerror="this.onerror=null; this.src='https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';" style="width:100%;aspect-ratio:1/1;object-fit:contain;" loading="lazy"></div><div class="product-body"><span class="product-category">Minyak</span><h3 class="product-name">Minyak Goreng 1 Liter</h3><span class="product-stock">Stok: 65</span><div class="product-price-row"><span class="product-price">Rp20.000</span><button class="add-cart-btn" onclick="event.preventDefault()"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></button></div></div></a>
  <a href="{{ url('/detail-produk-gula') }}" class="product-card"><div class="product-thumb"><img src="{{ config('products.data.gula_pasir_1_kg.image') }}" alt="Gula Pasir 1 Kg" onerror="this.onerror=null; this.src='https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';" style="width:100%;aspect-ratio:1/1;object-fit:contain;" loading="lazy"></div><div class="product-body"><span class="product-category">Gula</span><h3 class="product-name">Gula Pasir 1 Kg</h3><span class="product-stock">Stok: 40</span><div class="product-price-row"><span class="product-price">Rp18.000</span><button class="add-cart-btn" onclick="event.preventDefault()"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></button></div></div></a>
  <a href="{{ url('/detail-produk-telur') }}" class="product-card"><div class="product-thumb"><img src="{{ config('products.data.telur_ayam_1_kg.image') }}" alt="Telur Ayam 1 Kg" onerror="this.onerror=null; this.src='https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';" style="width:100%;aspect-ratio:1/1;object-fit:contain;" loading="lazy"></div><div class="product-body"><span class="product-category">Telur</span><h3 class="product-name">Telur Ayam 1 Kg</h3><span class="product-stock">Stok: 6</span><div class="product-price-row"><span class="product-price">Rp30.000</span><button class="add-cart-btn" onclick="event.preventDefault()"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></button></div></div></a>
  <a href="{{ url('/detail-produk-bumbu') }}" class="product-card"><div class="product-thumb"><img src="{{ config('products.data.tepung_terigu_1_kg.image') }}" alt="Tepung Terigu 1 Kg" onerror="this.onerror=null; this.src='https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';" style="width:100%;aspect-ratio:1/1;object-fit:contain;" loading="lazy"></div><div class="product-body"><span class="product-category">Bumbu Dapur</span><h3 class="product-name">Tepung Terigu 1 Kg</h3><span class="product-stock">Stok: 54</span><div class="product-price-row"><span class="product-price">Rp14.000</span><button class="add-cart-btn" onclick="event.preventDefault()"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></button></div></div></a>
</div></div></section>
@endsection

@section('scripts')
@endsection
