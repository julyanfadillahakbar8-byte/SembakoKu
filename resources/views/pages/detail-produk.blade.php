@extends('layouts.app')

@section('title', 'Detail Produk — SembakoKu')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/produk.css') }}">
  <link rel="stylesheet" href="{{ asset('css/detail.css') }}">
@endsection

@section('content')
<div class="breadcrumb">
  <div class="container" id="breadcrumbContainer">
    <a href="{{ url('/') }}">Beranda</a><span>/</span><a href="{{ url('/produk') }}">Produk</a><span>/</span>...
  </div>
</div>

<section class="section section--tight">
  <div class="container" id="detailContainer">
    <p style="text-align:center;">Memuat produk...</p>
  </div>
</section>

<section class="section section--soft" id="relatedProductsSection" style="display:none;">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Produk Terkait</span>
        <h2 class="section-title">Mungkin Anda Suka</h2>
      </div>
    </div>
    <div class="product-grid" id="relatedProductsGrid">
      <!-- Related products rendered here -->
    </div>
  </div>
</section>
@endsection

@section('scripts')
  <script src="{{ asset('js/detail-produk.js') }}"></script>
@endsection
