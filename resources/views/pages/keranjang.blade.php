@extends('layouts.app')

@section('title', 'Keranjang Belanja — SembakoKu')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/keranjang.css') }}">
@endsection

@section('content')
<div class="breadcrumb"><div class="container"><a href="{{ url('/') }}">Beranda</a><span>/</span>Keranjang Belanja</div></div>

<section class="section section--tight">
  <div class="container">
    <h1 class="section-title" style="margin-bottom:26px;">Keranjang Belanja</h1>

    <div class="cart-layout" id="cart-layout" style="display:none;">
      <div class="cart-list">
        <div id="cart-items-container">
          <!-- Item keranjang dirender secara dinamis melalui JavaScript -->
        </div>

        <a href="{{ url('/produk') }}" class="btn btn--ghost" style="margin-top:8px;width:fit-content;">← Lanjut Belanja</a>
      </div>

      <div class="summary-box">
        <h3>Ringkasan Pesanan</h3>
        <div class="summary-row"><span>Subtotal</span><strong id="cart-subtotal">Rp0</strong></div>
        <div class="summary-row"><span>Ongkos Kirim</span><strong id="cart-shipping">Rp0</strong></div>
        <div class="summary-total"><span>Total</span><span id="cart-total">Rp0</span></div>
        <a href="{{ url('/checkout') }}" id="btnCheckoutKeranjang" class="btn btn--primary btn--full" style="margin-top:18px;">Checkout</a>
      </div>
    </div>

    <div class="empty-state" id="cart-empty" style="display:none;">
      <div class="empty-icon" style="margin-bottom:18px;">
        <svg width="72" height="72" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--text-gray);margin:0 auto;display:block;"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
      </div>
      <h3>Keranjang Anda kosong</h3>
      <p>Yuk mulai belanja kebutuhan sembako favorit Anda.</p>
      <a href="{{ url('/produk') }}" class="btn btn--primary" style="margin-top:18px;">Belanja Sekarang</a>
    </div>
  </div>
</section>
@endsection

@section('scripts')
  <script src="{{ asset('js/keranjang.js') }}"></script>
@endsection
