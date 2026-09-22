@extends('layouts.app')

@section('title', 'Produk — SembakoKu')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/produk.css') }}">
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
          <a href="{{ url('/detail-produk-teh') }}" class="product-card js-product-item">
            <div class="product-thumb"><img src="{{ config('products.data.teh_celup.image') }}" alt="Teh Celup" onerror="this.onerror=null; this.src='https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';" style="width:100%;aspect-ratio:1/1;object-fit:contain;" loading="lazy"></div>
            <div class="product-body">
              <span class="product-category">Minuman</span>
              <h3 class="product-name">Teh Celup</h3>
              <span class="product-stock">Stok: 50</span>
              <div class="product-price-row"><span class="product-price">Rp6.500</span>
                <button class="add-cart-btn" onclick="event.preventDefault()"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></button>
              </div>
            </div>
          </a>
          <a href="{{ url('/detail-produk-saus') }}" class="product-card js-product-item">
            <div class="product-thumb"><img src="{{ config('products.data.saus_sambal.image') }}" alt="Saus Sambal" onerror="this.onerror=null; this.src='https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';" style="width:100%;aspect-ratio:1/1;object-fit:contain;" loading="lazy"></div>
            <div class="product-body">
              <span class="product-category">Bumbu Dapur</span>
              <h3 class="product-name">Saus Sambal</h3>
              <span class="product-stock">Stok: 30</span>
              <div class="product-price-row"><span class="product-price">Rp16.000</span>
                <button class="add-cart-btn" onclick="event.preventDefault()"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></button>
              </div>
            </div>
          </a>
          <a href="{{ url('/detail-produk-kecap') }}" class="product-card js-product-item">
            <div class="product-thumb"><img src="{{ config('products.data.kecap_manis.image') }}" alt="Kecap Manis" onerror="this.onerror=null; this.src='https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';" style="width:100%;aspect-ratio:1/1;object-fit:contain;" loading="lazy"><span class="badge badge--terlaris">Terlaris</span></div>
            <div class="product-body">
              <span class="product-category">Bumbu Dapur</span>
              <h3 class="product-name">Kecap Manis</h3>
              <span class="product-stock">Stok: 45</span>
              <div class="product-price-row"><span class="product-price">Rp21.000</span>
                <button class="add-cart-btn" onclick="event.preventDefault()"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></button>
              </div>
            </div>
          </a>
          <a href="{{ url('/detail-produk-margarin') }}" class="product-card js-product-item">
            <div class="product-thumb"><img src="{{ config('products.data.margarin.image') }}" alt="Margarin" onerror="this.onerror=null; this.src='https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';" style="width:100%;aspect-ratio:1/1;object-fit:contain;" loading="lazy"></div>
            <div class="product-body">
              <span class="product-category">Sembako</span>
              <h3 class="product-name">Margarin</h3>
              <span class="product-stock">Stok: 60</span>
              <div class="product-price-row"><span class="product-price">Rp8.000</span>
                <button class="add-cart-btn" onclick="event.preventDefault()"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></button>
              </div>
            </div>
          </a>
          <a href="{{ url('/detail-produk-susu-kental') }}" class="product-card js-product-item">
            <div class="product-thumb"><img src="{{ config('products.data.susu_kental_manis.image') }}" alt="Susu Kental Manis" onerror="this.onerror=null; this.src='https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';" style="width:100%;aspect-ratio:1/1;object-fit:contain;" loading="lazy"></div>
            <div class="product-body">
              <span class="product-category">Minuman</span>
              <h3 class="product-name">Susu Kental Manis</h3>
              <span class="product-stock">Stok: 40</span>
              <div class="product-price-row"><span class="product-price">Rp12.000</span>
                <button class="add-cart-btn" onclick="event.preventDefault()"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></button>
              </div>
            </div>
          </a>
          <a href="{{ url('/detail-produk-garam') }}" class="product-card js-product-item">
            <div class="product-thumb"><img src="{{ config('products.data.garam_halus.image') }}" alt="Garam Halus" onerror="this.onerror=null; this.src='https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';" style="width:100%;aspect-ratio:1/1;object-fit:contain;" loading="lazy"></div>
            <div class="product-body">
              <span class="product-category">Bumbu Dapur</span>
              <h3 class="product-name">Garam Halus</h3>
              <span class="product-stock">Stok: 80</span>
              <div class="product-price-row"><span class="product-price">Rp4.000</span>
                <button class="add-cart-btn" onclick="event.preventDefault()"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></button>
              </div>
            </div>
          </a>
          <a href="{{ url('/detail-produk-tepung-bumbu') }}" class="product-card js-product-item">
            <div class="product-thumb"><img src="{{ config('products.data.tepung_bumbu.image') }}" alt="Tepung Bumbu" onerror="this.onerror=null; this.src='https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';" style="width:100%;aspect-ratio:1/1;object-fit:contain;" loading="lazy"></div>
            <div class="product-body">
              <span class="product-category">Bumbu Dapur</span>
              <h3 class="product-name">Tepung Bumbu</h3>
              <span class="product-stock">Stok: 55</span>
              <div class="product-price-row"><span class="product-price">Rp6.000</span>
                <button class="add-cart-btn" onclick="event.preventDefault()"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></button>
              </div>
            </div>
          </a>
          <a href="{{ url('/detail-produk-kopi-hitam') }}" class="product-card js-product-item">
            <div class="product-thumb"><img src="{{ config('products.data.kopi_hitam.image') }}" alt="Kopi Hitam" onerror="this.onerror=null; this.src='https://placehold.co/400x300/e2e8f0/475569?text=Image+Not+Found';" style="width:100%;aspect-ratio:1/1;object-fit:contain;" loading="lazy"></div>
            <div class="product-body">
              <span class="product-category">Minuman</span>
              <h3 class="product-name">Kopi Hitam</h3>
              <span class="product-stock">Stok: 35</span>
              <div class="product-price-row"><span class="product-price">Rp15.000</span>
                <button class="add-cart-btn" onclick="event.preventDefault()"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></button>
              </div>
            </div>
          </a>
</div>
        <div class="pagination">
          <button aria-label="Sebelumnya" onclick="window.location.href='{{ url('/produk') }}'">‹</button>
          <button onclick="window.location.href='{{ url('/produk') }}'">1</button>
          <button class="active" onclick="window.location.href='{{ url('/produk-2') }}'">2</button>
          <button onclick="window.location.href='{{ url('/produk-3') }}'">3</button>
          <button aria-label="Selanjutnya" onclick="window.location.href='{{ url('/produk-3') }}'">›</button>
        </div>
      </div>

    </div>
  </div>
</section>
@endsection

@section('scripts')
  <script src="{{ asset('js/produk.js') }}"></script>
@endsection
