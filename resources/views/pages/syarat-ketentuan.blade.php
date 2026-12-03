@extends('layouts.app')

@section('title', 'Syarat & Ketentuan — SembakoKu')

@section('styles')
<style>
  .legal-container {
    max-width: 860px;
    margin: 0 auto;
  }
  .legal-card {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid var(--border-color);
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    padding: 36px 40px;
    margin-bottom: 30px;
  }
  .legal-header {
    text-align: center;
    margin-bottom: 32px;
    padding-bottom: 24px;
    border-bottom: 1px solid var(--border-color);
  }
  .legal-header h1 {
    font-size: 1.85rem;
    font-weight: 800;
    color: var(--dark-green);
    margin-bottom: 10px;
  }
  .legal-header p {
    font-size: 0.95rem;
    color: var(--text-gray);
    margin: 0;
  }
  .legal-section {
    margin-bottom: 28px;
  }
  .legal-section h2 {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--primary-green);
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .legal-section p, .legal-section li {
    font-size: 0.95rem;
    color: #374151;
    line-height: 1.68;
    margin-bottom: 10px;
  }
  .legal-section ul {
    padding-left: 20px;
    margin-bottom: 14px;
  }
  .legal-section li {
    margin-bottom: 6px;
  }
  .legal-badge-date {
    display: inline-block;
    background: #ecfdf5;
    color: var(--primary-green);
    font-weight: 600;
    font-size: 0.8rem;
    padding: 4px 12px;
    border-radius: 9999px;
    margin-top: 8px;
  }
  @media (max-width: 640px) {
    .legal-card {
      padding: 24px 20px;
    }
    .legal-header h1 {
      font-size: 1.5rem;
    }
  }
</style>
@endsection

@section('content')
<div class="breadcrumb">
  <div class="container">
    <a href="{{ url('/') }}">Beranda</a><span>/</span>
    Syarat &amp; Ketentuan
  </div>
</div>

<section class="section section--tight">
  <div class="container legal-container">
    <div class="legal-card">
      <div class="legal-header">
        <h1>Syarat &amp; Ketentuan Layanan</h1>
        <p>Harap membaca syarat dan ketentuan berikut dengan seksama sebelum menggunakan platform SembakoKu.</p>
        <span class="legal-badge-date">Terakhir diperbarui: 25 November 2026</span>
      </div>

      <div class="legal-section">
        <h2>1. Ketentuan Umum</h2>
        <p>Selamat datang di <strong>SembakoKu</strong>. Layanan ini dioperasikan untuk mempermudah masyarakat dalam memenuhi kebutuhan sembako dan bahan pangan pokok secara online, cepat, dan transparan. Dengan mendaftar, mengakses, atau bertransaksi di situs web ini, Anda menyatakan setuju untuk terikat oleh Syarat dan Ketentuan yang berlaku.</p>
      </div>

      <div class="legal-section">
        <h2>2. Akun &amp; Keamanan Pengguna</h2>
        <ul>
          <li>Pengguna wajib memberikan informasi identitas yang benar, akurat, dan dapat dihubungi (nama lengkap, nomor telepon aktif, dan alamat pengiriman).</li>
          <li>Pengguna bertanggung jawab penuh atas kerahasiaan kata sandi akun dan setiap aktivitas yang terjadi di bawah akun tersebut.</li>
          <li>SembakoKu berhak menonaktifkan atau menangguhkan akun jika ditemukan indikasi penyalahgunaan, kecurangan, atau data palsu.</li>
        </ul>
      </div>

      <div class="legal-section">
        <h2>3. Pemesanan &amp; Ketersediaan Stok</h2>
        <ul>
          <li>Seluruh pemesanan sembako bergantung pada ketersediaan stok fisik di gudang kami pada saat pesanan dikonfirmasi.</li>
          <li>Kami menerapkan sistem kontrol konkurensi stok (real-time concurrency lock) untuk memastikan pesanan Anda mendapatkan alokasi barang yang sah.</li>
          <li>Jika terjadi kondisi di mana barang mengalami kerusakan sebelum dikirim atau stok tidak mencukupi, tim kami akan segera menghubungi pelanggan untuk konfirmasi pergantian item atau pengembalian dana penuh.</li>
        </ul>
      </div>

      <div class="legal-section">
        <h2>4. Harga &amp; Metode Pembayaran</h2>
        <ul>
          <li>Harga produk yang tertera adalah harga resmi dalam Rupiah (IDR). Kami berhak memperbarui harga sewaktu-waktu sesuai perkembangan pasar komoditas sembako.</li>
          <li>Metode pembayaran resmi yang tersedia mencakup:
            <ul>
              <li><strong>Transfer Bank &amp; Virtual Account</strong> (BCA, Mandiri, BRI, BNI) dengan verifikasi otomatis atau unggah bukti transfer manual.</li>
              <li><strong>QRIS All Payment</strong> (GoPay, OVO, DANA, ShopeePay, LinkAja, dan seluruh aplikasi Mobile Banking berstandar QRIS).</li>
              <li><strong>Bayar di Tempat (COD)</strong> bagi area jangkauan pengiriman ekspres yang memenuhi syarat.</li>
            </ul>
          </li>
          <li>Pesanan dengan metode transfer wajib diselesaikan pembayarannya dalam batas waktu 24 jam sebelum sistem membatalkan pesanan secara otomatis demi melepaskan reservasi stok.</li>
        </ul>
      </div>

      <div class="legal-section">
        <h2>5. Pengiriman &amp; SembakoKu Express</h2>
        <ul>
          <li>Pengiriman diproses melalui armada internal <strong>SembakoKu Express Instant</strong> atau kurir mitra terpercaya.</li>
          <li>Estimasi pengiriman untuk pesanan sebelum pukul 15.00 WIB adalah Same Day (Tiba Hari Ini). Pesanan setelah batas waktu tersebut dapat dikirimkan pada pagi hari berikutnya.</li>
          <li>Pelanggan dapat melacak status perjalanan kurir dan nomor resi pengiriman secara real-time melalui menu <a href="{{ url('/lacak-pesanan') }}" style="color:var(--primary-green);font-weight:600;">Lacak Pesanan</a>.</li>
        </ul>
      </div>

      <div class="legal-section">
        <h2>6. Kebijakan Pengembalian &amp; Garansi Kesegaran</h2>
        <ul>
          <li>Kami menjamin kualitas dan kesegaran seluruh produk sembako (beras, minyak, telur, gula, bumbu, dan lainnya).</li>
          <li>Apabila barang yang diterima rusak, cacat, atau tidak sesuai pesanan, pelanggan dapat mengajukan klaim penggantian dalam waktu maksimal 1x24 jam sejak paket diterima dengan menyertakan bukti foto atau video saat membuka kemasan.</li>
        </ul>
      </div>

      <div class="legal-section">
        <h2>7. Privasi &amp; Perlindungan Data</h2>
        <p>SembakoKu menghargai dan melindungi privasi data pribadi Anda. Data nama, nomor WhatsApp, dan alamat pengiriman hanya digunakan untuk keperluan pemrosesan pesanan, komunikasi pengiriman, dan peningkatan layanan. Kami tidak pernah membagikan atau menjual data Anda kepada pihak ketiga tanpa persetujuan.</p>
      </div>

      <div style="margin-top: 36px; padding-top: 20px; border-top: 1px solid var(--border-color); text-align: center;">
        <p style="font-size:0.9rem; color:var(--text-gray); margin-bottom:14px;">Ada pertanyaan terkait syarat dan ketentuan layanan kami?</p>
        <a href="{{ url('/hubungi-kami') }}" class="btn btn--primary" style="display:inline-block; padding:10px 24px;">Hubungi Tim Dukungan Pelanggan</a>
      </div>
    </div>
  </div>
</section>
@endsection
