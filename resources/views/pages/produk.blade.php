@extends('layouts.app')

@section('title', 'Produk — SembakoKu')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/produk.css') }}?v={{ file_exists(public_path('css/produk.css')) ? filemtime(public_path('css/produk.css')) : '1.0' }}">
@endsection

@section('content')
<div class="breadcrumb">
  <div class="container">
    <a href="{{ url('/') }}">Beranda</a><span>/</span>Produk
  </div>
</div>

<section class="section section--tight">
  <div class="container">
    <div class="produk-layout">

      <!-- FILTER SIDEBAR -->
      <aside class="filter-box">
        <h3>Kategori</h3>
        <div class="filter-group">
          <label class="filter-option"><input type="checkbox" id="cat-semua" value="semua" checked> Semua Kategori</label>
          <label class="filter-option"><input type="checkbox" class="cat-checkbox" value="Beras"> Beras</label>
          <label class="filter-option"><input type="checkbox" class="cat-checkbox" value="Minyak"> Minyak</label>
          <label class="filter-option"><input type="checkbox" class="cat-checkbox" value="Gula"> Gula</label>
          <label class="filter-option"><input type="checkbox" class="cat-checkbox" value="Telur"> Telur</label>
          <label class="filter-option"><input type="checkbox" class="cat-checkbox" value="Mie Instan"> Mie Instan</label>
          <label class="filter-option"><input type="checkbox" class="cat-checkbox" value="Minuman"> Minuman</label>
          <label class="filter-option"><input type="checkbox" class="cat-checkbox" value="Bumbu Dapur"> Bumbu Dapur</label>
          <label class="filter-option"><input type="checkbox" class="cat-checkbox" value="Kebutuhan Rumah Tangga"> Kebutuhan Rumah Tangga</label>
        </div>

        <h3>Rentang Harga</h3>
        <div class="filter-group">
          <label class="filter-option"><input type="radio" name="harga" class="price-radio" value="Di bawah Rp15.000"> Di bawah Rp15.000</label>
          <label class="filter-option"><input type="radio" name="harga" class="price-radio" value="Rp15.000 – Rp40.000"> Rp15.000 – Rp40.000</label>
          <label class="filter-option"><input type="radio" name="harga" class="price-radio" value="Rp40.000 – Rp100.000"> Rp40.000 – Rp100.000</label>
          <label class="filter-option"><input type="radio" name="harga" class="price-radio" value="Di atas Rp100.000"> Di atas Rp100.000</label>
        </div>

        <h3>Ketersediaan</h3>
        <div class="filter-group">
          <label class="filter-option"><input type="checkbox" id="stock-tersedia" value="tersedia"> Tersedia</label>
          <label class="filter-option"><input type="checkbox" id="stock-menipis" value="menipis"> Stok Menipis</label>
        </div>

        <button id="btnApplyFilter" type="button" class="btn btn--primary btn--full btn--sm">Terapkan Filter</button>
      </aside>

      <!-- PRODUCT LIST -->
      <div>
        <div class="toolbar">
          <span class="result-count">Menampilkan 12 dari 84 produk</span>
          <select id="sortSelect" aria-label="Urutkan">
            <option>Urutkan: Terbaru</option>
            <option>Harga Terendah</option>
            <option>Harga Tertinggi</option>
            <option>Terlaris</option>
          </select>
        </div>

        <div class="pill-tabs" style="margin-bottom:22px;">
          <button class="pill-tab active">Semua</button>
          <button class="pill-tab">Beras</button>
          <button class="pill-tab">Minyak</button>
          <button class="pill-tab">Gula</button>
          <button class="pill-tab">Telur</button>
          <button class="pill-tab">Mie Instan</button>
          <button class="pill-tab">Minuman</button>
        </div>

        <div class="product-grid" id="productGrid">
            <!-- Produk akan dirender oleh produk.js via API -->
        </div>

        <div class="pagination" id="paginationContainer">
          <!-- Pagination buttons will be rendered here via JS -->
        </div>
      </div>

    </div>
  </div>
</section>
@endsection

@section('scripts')
  <script src="{{ asset('js/produk.js') }}?v={{ file_exists(public_path('js/produk.js')) ? filemtime(public_path('js/produk.js')) : '1.0' }}"></script>
@endsection
