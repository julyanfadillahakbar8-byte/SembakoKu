<!-- ============== FOOTER ============== -->
<footer class="footer">
  <div class="container">
    <div class="footer-brand">
      <a href="{{ url('/') }}" class="logo">
        <img src="{{ asset('images/logo-white.png') }}" alt="SembakoKu" class="logo-img" style="height:38px;">
      </a>
      <p>Website penjualan sembako online yang memudahkan pelanggan belanja kebutuhan pokok kapan saja, di mana saja.</p>
      <div class="social-row">
        <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" style="display:flex;align-items:center;justify-content:center;">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.888-.788-1.489-1.761-1.663-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a5.8 5.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.015-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.437-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.82 9.82 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.052 0C5.495 0 .16 5.333.158 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.88 11.88 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.332 11.893-11.893a11.82 11.82 0 0 0-3.48-8.412"/>
          </svg>
        </a>
        <a href="#" aria-label="Instagram" style="display:flex;align-items:center;justify-content:center;" onclick="showToast('Membuka Instagram...'); return false;">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
        </a>
        <a href="#" aria-label="Threads" style="display:flex;align-items:center;justify-content:center;" onclick="showToast('Membuka Threads...'); return false;">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"></circle><path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-3.92 7.94"></path></svg>
        </a>
      </div>
    </div>
    <div>
      <h4>Navigasi</h4>
      <ul>
        <li><a href="{{ url('/') }}">Beranda</a></li>
        <li><a href="{{ url('/produk') }}">Produk</a></li>
        <li><a href="{{ url('/riwayat-pesanan') }}">Riwayat Pesanan</a></li>
        <li><a href="{{ url('/wishlist') }}">Wishlist Saya</a></li>
      </ul>
    </div>
    <div>
      <h4>Bantuan &amp; Legal</h4>
      <ul>
        <li><a href="{{ url('/hubungi-kami') }}">Hubungi Kami</a></li>
        <li><a href="{{ url('/syarat-ketentuan') }}">Syarat &amp; Ketentuan</a></li>
      </ul>
    </div>
    <div>
      <h4>Kontak</h4>
      <ul>
        <li><a href="mailto:halo@sembakoku.id">halo@sembakoku.id</a></li>
        <li><a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer">+62 812-3456-7890</a></li>
        <li><a href="#" onclick="showToast('Membuka Peta Lokasi...'); return false;">Jl. Pasar Segar No. 10, Jakarta</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">&copy; 2026 SembakoKu. Seluruh hak cipta dilindungi.</div>
</footer>