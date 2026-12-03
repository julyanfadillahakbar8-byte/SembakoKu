/* GLOBAL SCRIPT */
document.addEventListener('DOMContentLoaded', function () {
/* ---------- 1. MOBILE NAVBAR (hamburger) ---------- */
  var hamburger = document.querySelector('.hamburger');
  var navLinks = document.querySelector('.nav-links');
  if (hamburger && navLinks) {
    hamburger.addEventListener('click', function () {
      hamburger.classList.toggle('is-active');
      navLinks.classList.toggle('mobile-open');
    });
  }

  /* ---------- 2. TOAST NOTIFICATION ---------- */
  var toastEl = document.getElementById('toast');
  window.showToast = function (message) {
    if (!toastEl) return;
    toastEl.innerHTML = message;
    toastEl.classList.add('is-visible');
    clearTimeout(window.__toastTimer);
    window.__toastTimer = setTimeout(function () {
      toastEl.classList.remove('is-visible');
    }, 2200);
  };

  /* ---------- 3. SHOPPING CART SYSTEM (dynamic badge) ---------- */
  window.updateCartBadge = async function () {
    try {
      const response = await window.apiFetch('/cart');
      const cart = response.data && response.data.items ? response.data.items : [];
      const totalCount = cart.reduce(function (sum, item) {
        return sum + (parseInt(item.qty, 10) || 1);
      }, 0);

      localStorage.setItem('sembakoku_cart_count', String(totalCount));

      var badges = document.querySelectorAll('.icon-badge[data-cart-count]');
      badges.forEach(function (badge) {
        if (totalCount > 0) {
          badge.textContent = totalCount;
          badge.style.display = 'inline-flex';
        } else {
          badge.style.display = 'none';
        }
      });
    } catch (e) {
      // Biarkan gagal diam-diam jika tidak login
    }
  };

  // Initial cart badge update on page load
  window.updateCartBadge();

  /* ---------- 3B. PROFILE NOTIFICATION UNREAD BADGE ---------- */
  window.updateNotifBadge = async function () {
    const badge = document.getElementById('navNotifBadge');
    const token = localStorage.getItem('sembakoku_token');
    if (!token) {
      localStorage.setItem('sembakoku_notif_unread_count', '0');
      if (badge) badge.style.display = 'none';
      return;
    }
    try {
      const res = await window.apiFetch('/notifications?limit=1');
      const unreadCount = parseInt((res.data && res.data.unread_count) || 0, 10) || 0;
      localStorage.setItem('sembakoku_notif_unread_count', String(unreadCount));
      if (badge) {
        if (unreadCount > 0) {
          badge.textContent = unreadCount > 99 ? '99+' : String(unreadCount);
          badge.style.display = 'inline-flex';
        } else {
          badge.style.display = 'none';
        }
      }
    } catch (e) {
      // Abaikan jika gagal mengambil notifikasi
    }
  };

  window.updateNotifBadge();

  /* ---------- 4. PILL / FILTER TABS ---------- */
  document.querySelectorAll('.pill-tabs').forEach(function (group) {
    group.querySelectorAll('.pill-tab').forEach(function (tab) {
      tab.addEventListener('click', function () {
        group.querySelectorAll('.pill-tab').forEach(function (t) { t.classList.remove('active'); });
        tab.classList.add('active');
      });
    });
  });

  /* ---------- 5. QUANTITY SELECTORS ---------- */
  document.querySelectorAll('.qty-selector').forEach(function (box) {
    var input = box.querySelector('input');
    var minus = box.querySelector('.qty-minus');
    var plus = box.querySelector('.qty-plus');
    var max = parseInt(input?.getAttribute('max') || '999', 10);
    if (minus) minus.addEventListener('click', function () {
      var val = Math.max(1, (parseInt(input.value, 10) || 1) - 1);
      input.value = val;
      input.dispatchEvent(new Event('change'));
    });
    if (plus) plus.addEventListener('click', function () {
      var val = Math.min(max, (parseInt(input.value, 10) || 1) + 1);
      input.value = val;
      input.dispatchEvent(new Event('change'));
    });
  });

  /* ---------- ADD TO CART FROM DETAIL PAGE ---------- */
  function addDetailProductToCart() {
    var detailInfo = document.querySelector('.detail-info');
    if (!detailInfo) return;
    
    var name = detailInfo.querySelector('h1').textContent.trim();
    var cat = detailInfo.querySelector('.product-category').textContent.trim();
    
    var priceEl = detailInfo.querySelector('.detail-price');
    var priceText = '0';
    if (priceEl) {
      var promoSpan = priceEl.querySelector('div span:last-child');
      priceText = promoSpan ? promoSpan.textContent : priceEl.textContent;
    }
    var price = parseInt(priceText.replace(/[^0-9]/g, ''), 10) || 0;
    
    var qtyInput = detailInfo.querySelector('.qty-selector input[type="number"]');
    var qty = qtyInput ? parseInt(qtyInput.value, 10) || 1 : 1;
    
    var imgEl = document.querySelector('.detail-gallery-main img');
    var imgUrl = imgEl ? imgEl.getAttribute('src') : '';

    if (typeof window.addToSembakokuCart === 'function') {
      window.addToSembakokuCart({
        id: name.toLowerCase().replace(/[^a-z0-9]+/g, '-'),
        name: name,
        category: cat,
        price: price,
        qty: qty,
        image: imgUrl
      });
    }
  }

  document.querySelectorAll('.add-cart-btn-detail').forEach(function(btn) {
    btn.removeAttribute('onclick'); // prevent static toast
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      addDetailProductToCart();
    });
  });

  var buyNowBtn = document.querySelector('.detail-actions a[href*="/checkout"]');
  if (buyNowBtn) {
    buyNowBtn.addEventListener('click', function(e) {
      e.preventDefault();
      var token = localStorage.getItem('sembakoku_token');
      if (!token) {
        sessionStorage.setItem('redirect_after_login', '/checkout');
        window.location.href = '/login?redirect=' + encodeURIComponent('/checkout') + '&notice=' + encodeURIComponent('Silakan login terlebih dahulu untuk melakukan checkout.');
        return;
      }
      addDetailProductToCart();
      window.location.href = buyNowBtn.getAttribute('href');
    });
  }

  /* ---------- 8B. GLOBAL CHECKOUT AUTH GUARD ---------- */
  document.addEventListener('click', function(e) {
    var checkoutTarget = e.target.closest('a[href*="/checkout"], #btnCheckoutKeranjang, .btn-checkout, [data-action="checkout"]');
    if (checkoutTarget) {
      var token = localStorage.getItem('sembakoku_token');
      if (!token) {
        e.preventDefault();
        e.stopPropagation();
        sessionStorage.setItem('redirect_after_login', '/checkout');
        window.location.href = '/login?redirect=' + encodeURIComponent('/checkout') + '&notice=' + encodeURIComponent('Silakan login terlebih dahulu untuk melakukan checkout.');
      }
    }
  }, true);

  /* ---------- 9. GENERIC FORM SUBMIT (demo — prevents real submit) ---------- */
  document.querySelectorAll('form[data-demo-form]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var message = form.getAttribute('data-demo-form') || 'Berhasil disimpan';
      showToast(message);
      var overlay = form.closest('.modal-overlay');
      if (overlay) overlay.classList.remove('is-open');
    });
  });

  /* ---------- 10. WISHLIST BUTTON TOGGLE & API SYNC ---------- */
  window.initWishlistButtons = async function() {
    let wishIds = [];
    const token = localStorage.getItem('sembakoku_token');
    if (token) {
      try {
        const res = await window.apiFetch('/wishlist/ids');
        if (res.data && Array.isArray(res.data)) {
          wishIds = res.data.map(id => String(id));
        }
      } catch(e) {}
    }

    document.querySelectorAll('.wish-btn').forEach(function (btn) {
      const pId = btn.getAttribute('data-product-id');
      if (pId && wishIds.includes(String(pId))) {
        btn.classList.add('active');
        btn.style.color = '#EF4444';
        const svg = btn.querySelector('svg');
        if (svg) svg.setAttribute('fill', '#EF4444');
      }

      if (!btn.__wishlistBound) {
        btn.__wishlistBound = true;
        btn.addEventListener('click', async function (e) {
          e.preventDefault();
          e.stopPropagation();

          const currentToken = localStorage.getItem('sembakoku_token');
          if (!currentToken) {
            if (typeof showToast === 'function') {
              showToast('Silakan login terlebih dahulu untuk menyimpan ke favorit!', 'warning');
            }
            return;
          }

          const targetId = btn.getAttribute('data-product-id');
          if (!targetId) return;

          btn.disabled = true;
          try {
            const res = await window.apiFetch('/wishlist/toggle', {
              method: 'POST',
              body: JSON.stringify({ product_id: targetId })
            });

            const isFav = res.data && res.data.is_favorite;
            if (isFav) {
              btn.classList.add('active');
              btn.style.color = '#EF4444';
              const svg = btn.querySelector('svg');
              if (svg) svg.setAttribute('fill', '#EF4444');
            } else {
              btn.classList.remove('active');
              btn.style.color = '';
              const svg = btn.querySelector('svg');
              if (svg) svg.setAttribute('fill', 'none');
            }

            if (typeof showToast === 'function') {
              showToast(res.message || 'Daftar favorit diperbarui');
            }
            if (typeof window.updateWishlistBadge === 'function') {
              window.updateWishlistBadge();
            }
          } catch(err) {
            if (typeof showToast === 'function') {
              showToast(err.message || 'Gagal memperbarui favorit', 'error');
            }
          } finally {
            btn.disabled = false;
          }
        });
      }
    });

    if (typeof window.updateWishlistBadge === 'function') {
      window.updateWishlistBadge();
    }
  };

  window.updateWishlistBadge = async function() {
    const badge = document.getElementById('navWishlistBadge');
    const token = localStorage.getItem('sembakoku_token');
    if (!token) {
      localStorage.setItem('sembakoku_wishlist_count', '0');
      if (badge) badge.style.display = 'none';
      return;
    }
    try {
      const res = await window.apiFetch('/wishlist/ids');
      if (res.data && Array.isArray(res.data)) {
        const count = res.data.length;
        localStorage.setItem('sembakoku_wishlist_count', String(count));
        if (badge) {
          if (count > 0) {
            badge.textContent = count;
            badge.style.display = 'inline-flex';
          } else {
            badge.style.display = 'none';
          }
        }
      }
    } catch(e) {}
  };

  window.initWishlistButtons();

  /* ---------- 11. GLOBAL MULTI-LANGUAGE SYSTEM (ID / EN) ---------- */
  var i18nDict = {
  "Beranda": "Home",
  "Produk": "Products",
  "Kategori": "Categories",
  "Tentang Kami": "About Us",
  "Keranjang": "Cart",
  "Profil": "Profile",
  "Profil Saya": "My Profile",
  "Profil Saya — SembakoKu": "My Profile — SembakoKu",
  "Akun Saya": "My Account",
  "Wishlist": "Wishlist",
  "Wishlist Saya": "My Wishlist",
  "Wishlist Saya — SembakoKu": "My Wishlist — SembakoKu",
  "Produk Favorit": "Favorite Products",
  "Produk Favorit Saya": "My Favorite Products",
  "Daftar kebutuhan sembako pilihan yang Anda simpan untuk dibeli nanti.": "List of selected grocery items you saved to buy later.",
  "Daftar kebutuhan sembako yang Anda simpan untuk dibeli nanti.": "List of grocery items you saved to buy later.",
  "Wishlist Anda Masih Kosong": "Your Wishlist is Empty",
  "Simpan produk sembako favorit Anda dengan menekan ikon hati pada kartu produk agar mudah dipesan kembali kapan saja.": "Save your favorite groceries by clicking the heart icon on product cards for easy reordering anytime.",
  "Memuat daftar favorit Anda...": "Loading your favorites...",
  "Hapus dari Favorit": "Remove from Favorites",
  "Dashboard Admin": "Admin Dashboard",
  "Pengaturan Akun": "Account Settings",
  "Masuk sebagai": "Signed in as",
  "Riwayat Pesanan": "Order History",
  "Riwayat Pesanan — SembakoKu": "Order History — SembakoKu",
  "Keluar": "Log Out",
  "Logout": "Log Out",
  "Login": "Login",
  "Login — SembakoKu": "Login — SembakoKu",
  "Daftar": "Register",
  "Daftar sekarang": "Register now",
  "Daftar — SembakoKu": "Register — SembakoKu",
  "Daftar Akun": "Register Account",
  "Masuk": "Login",
  "Menu": "Menu",
  "Aksi": "Action",
  "Aktif": "Active",
  "Batal": "Cancel",
  "Simpan": "Save",
  "Simpan Perubahan": "Save Changes",
  "Update": "Update",
  "Hapus": "Delete",
  "Edit": "Edit",
  "Detail": "Details",
  "Lihat Semua": "View All",
  "Lihat Semua Kategori": "View All Categories",
  "Lihat Semua Produk": "View All Products",
  "Lihat Produk": "View Products",
  "Belanja Sekarang": "Shop Now",
  "Beli Sekarang": "Buy Now",
  "Beli Lagi": "Buy Again",
  "Tambah ke Keranjang": "Add to Cart",
  "Bayar Sekarang": "Pay Now",
  "Bayar Nanti": "Pay Later",
  "Lanjut ke Pembayaran": "Proceed to Payment",
  "Lanjut ke Checkout": "Proceed to Checkout",
  "Terapkan": "Apply",
  "Salin": "Copy",
  "Kembali": "Back",
  "Tutup": "Close",
  "Cari beras, minyak, gula...": "Search rice, oil, sugar...",
  "Cari produk...": "Search products...",
  "Cari produk favorit Anda dengan cepat, aman, dan praktis di SembakoKu.": "Search your favorite products quickly, safely, and conveniently on SembakoKu.",
  "Cari ID / nama pelanggan": "Search customer ID / name",
  "Cari nama / email pelanggan...": "Search customer name / email...",
  "Masukkan kode promo": "Enter promo code",
  "Kode promo": "Promo code",
  "Catatan (opsional)": "Notes (optional)",
  "Contoh: Beras Premium 5 Kg": "Example: Premium Rice 5 Kg",
  "Contoh: titip di satpam / kurir hubungi dulu": "Example: leave with security / courier call first",
  "Minimal 8 karakter": "Min. 8 characters",
  "Ulangi password baru": "Repeat new password",
  "Fresh & Terpercaya": "Fresh & Trusted",
  "Belanja Sembako Jadi Lebih Mudah": "Grocery Shopping Made Easier",
  "Belanja kebutuhan pokok sehari-hari secara praktis dengan harga terjangkau dan informasi stok yang selalu terupdate.": "Shop for daily essentials conveniently at affordable prices with real-time stock updates.",
  "produk sembako siap dipesan hari ini": "grocery products ready to order today",
  "Stok selalu update": "Stock always updated",
  "3.400+ pelanggan puas": "3,400+ satisfied customers",
  "Promo Bulan Ini": "This Month's Promo",
  "Diskon Sembako": "Grocery Discount",
  "Hingga 20%": "Up to 20%",
  "Kualitas Terjamin": "Guaranteed Quality",
  "Beras & Bahan Pokok": "Rice & Staples",
  "Segar Setiap Hari": "Fresh Every Day",
  "Kategori Populer": "Popular Categories",
  "Pilihan Terbaik untuk Dapur Anda": "Best Choice for Your Kitchen",
  "Produk Pilihan": "Featured Products",
  "Pilihan produk sembako berkualitas dengan harga terbaik untuk kebutuhan harian Anda.": "Quality grocery products at the best prices for your daily needs.",
  "Kenapa Belanja di SembakoKu?": "Why Shop at SembakoKu?",
  "Pengiriman Cepat": "Fast Delivery",
  "Pesanan langsung diproses dan dikirim dengan aman ke alamat Anda.": "Orders processed immediately and delivered safely to your address.",
  "Harga Terjangkau": "Affordable Prices",
  "Dapatkan harga terbaik untuk berbagai kebutuhan pokok setiap hari.": "Get the best prices for daily essentials every day.",
  "Produk Lengkap": "Complete Products",
  "Tersedia berbagai pilihan sembako untuk memenuhi kebutuhan dapur Anda.": "Various grocery options available to meet your kitchen needs.",
  "Layanan Ramah": "Friendly Service",
  "Customer service kami siap membantu kendala dan pertanyaan belanja Anda.": "Our customer service is ready to help with your shopping inquiries.",
  "Siap Penuhi Kebutuhan Sembako Anda?": "Ready to Stock Your Groceries?",
  "Pesan sekarang dan nikmati kemudahan belanja sembako tanpa repot keluar rumah.": "Order now and enjoy hassle-free grocery shopping from home.",
  "Mulai Belanja": "Start Shopping",
  "Hubungi Kami": "Contact Us",
  "Beras": "Rice",
  "Minyak": "Cooking Oil",
  "Minyak Goreng": "Cooking Oil",
  "Gula": "Sugar",
  "Gula Pasir": "Granulated Sugar",
  "Telur": "Eggs",
  "Telur Ayam": "Chicken Eggs",
  "Bumbu": "Spices",
  "Bumbu Dapur": "Kitchen Spices",
  "Mie": "Noodles",
  "Mie Instan": "Instant Noodles",
  "Susu": "Milk",
  "Kopi": "Coffee",
  "Teh": "Tea",
  "Kopi & Teh": "Coffee & Tea",
  "Madu": "Honey",
  "Deterjen": "Detergent",
  "Sabun": "Soap",
  "Sabun Mandi": "Bath Soap",
  "Bawang": "Onion & Garlic",
  "Bawang Merah": "Shallots",
  "Bawang Putih": "Garlic",
  "Tepung": "Flour",
  "Tepung Terigu": "Wheat Flour",
  "Daftar Produk": "Product List",
  "Temukan berbagai produk sembako berkualitas untuk kebutuhan harian Anda.": "Find various quality grocery products for your daily needs.",
  "Semua Kategori": "All Categories",
  "Urutkan:": "Sort by:",
  "Paling Sesuai": "Most Relevant",
  "Harga Terendah": "Lowest Price",
  "Harga Tertinggi": "Highest Price",
  "Nama A-Z": "Name A-Z",
  "Nama Z-A": "Name Z-A",
  "Menampilkan": "Showing",
  "produk": "products",
  "Tidak ada produk ditemukan": "No products found",
  "Stok Tersedia": "In Stock",
  "Stok Habis": "Out of Stock",
  "Stok:": "Stock:",
  "Terjual": "Sold",
  "ulasan": "reviews",
  "Deskripsi": "Description",
  "Spesifikasi": "Specifications",
  "Berat": "Weight",
  "Kondisi": "Condition",
  "Baru": "New",
  "Jumlah": "Quantity",
  "Produk Terkait": "Related Products",
  "Kategori:": "Category:",
  "Keranjang Belanja": "Shopping Cart",
  "Keranjang Belanja — SembakoKu": "Shopping Cart — SembakoKu",
  "Ringkasan Pesanan": "Order Summary",
  "Ringkasan Belanja": "Order Summary",
  "Subtotal": "Subtotal",
  "Ongkos Kirim": "Shipping Fee",
  "Biaya Pengiriman": "Shipping Fee",
  "Diskon Promo": "Promo Discount",
  "Total Pembayaran": "Total Payment",
  "Total": "Total",
  "Keranjang belanja Anda masih kosong": "Your shopping cart is empty",
  "Mulai belanja dan temukan berbagai kebutuhan pokok favorit Anda di sini.": "Start shopping and discover your favorite daily essentials here.",
  "Checkout": "Checkout",
  "Checkout — SembakoKu": "Checkout — SembakoKu",
  "Informasi Pengiriman": "Shipping Information",
  "Nama Lengkap": "Full Name",
  "Nomor Telepon": "Phone Number",
  "Alamat Lengkap": "Full Address",
  "Alamat Utama": "Primary Address",
  "Kota": "City",
  "Kecamatan": "District",
  "Kode Pos": "Postal Code",
  "Catatan Pengiriman": "Delivery Notes",
  "Metode Pengiriman": "Delivery Method",
  "Reguler (1-2 hari)": "Regular (1-2 days)",
  "Express (Same Day)": "Express (Same Day)",
  "Metode Pembayaran": "Payment Method",
  "Transfer Bank (BCA / Mandiri / BRI)": "Bank Transfer (BCA / Mandiri / BRI)",
  "E-Wallet (GoPay / OVO / Dana / ShopeePay)": "E-Wallet (GoPay / OVO / Dana / ShopeePay)",
  "QRIS": "QRIS",
  "QRIS All Payment": "QRIS All Payment",
  "QRIS All Payment (GoPay / OVO / Dana / ShopeePay)": "QRIS All Payment (GoPay / OVO / Dana / ShopeePay)",
  "Bayar di Tempat (COD)": "Cash on Delivery (COD)",
  "Konfirmasi Pesanan": "Confirm Order",
  "Pembayaran": "Payment",
  "Pembayaran — SembakoKu": "Payment — SembakoKu",
  "Menunggu Pembayaran": "Waiting for Payment",
  "Selesaikan pembayaran sebelum batas waktu berakhir agar pesanan Anda segera diproses.": "Complete the payment before the deadline so your order can be processed promptly.",
  "Batas Waktu Pembayaran": "Payment Deadline",
  "Nomor Rekening / Virtual Account": "Account / Virtual Account Number",
  "Total yang Harus Dibayar": "Total Amount to Pay",
  "Petunjuk Pembayaran": "Payment Instructions",
  "Saya Sudah Membayar": "I Have Paid",
  "Cek Status Pembayaran": "Check Payment Status",
  "Data Diri": "Personal Information",
  "Email": "Email",
  "Tanggal Lahir": "Date of Birth",
  "Bahasa": "Language",
  "Bahasa Indonesia (ID)": "Bahasa Indonesia (ID)",
  "English (EN)": "English (EN)",
  "Ubah Password": "Change Password",
  "Password Saat Ini": "Current Password",
  "Password Baru": "New Password",
  "Konfirmasi Password Baru": "Confirm New Password",
  "Update Password": "Update Password",
  "Pantau status pemesanan dan riwayat belanja sembako Anda di sini.": "Track your order status and grocery purchase history here.",
  "Semua Status": "All Statuses",
  "Diproses": "In Process",
  "Sedang Diproses": "In Process",
  "Pengaturan Notifikasi": "Notification Settings",
  "Atur jenis pemberitahuan dan info pesanan yang ingin Anda terima.": "Manage the types of notifications and order info you want to receive.",
  "Status Pesanan & Pengiriman": "Order & Shipping Status",
  "Dapatkan pemberitahuan langsung saat pembayaran diterima, pesanan dikemas, dan kurir sedang menuju alamat Anda.": "Get direct notifications when payment is received, orders are packed, and the courier is on the way to your address.",
  "Promo & Diskon Spesial": "Special Promos & Discounts",
  "Info voucher cashback, harga khusus sembako bulanan, dan penawaran kilat (flash sale).": "Cashback voucher info, monthly special grocery prices, and flash sales.",
  "Pengingat Belanja Sembako": "Grocery Shopping Reminder",
  "Pengingat belanja rutin sesuai kebutuhan pokok harian dan estimasi habisnya beras atau minyak Anda.": "Routine shopping reminders based on daily staples and estimates of when your rice or cooking oil runs out.",
  "Notifikasi via WhatsApp & Email": "WhatsApp & Email Notifications",
  "Kirimkan bukti transaksi, invoice digital, dan update nomor resi ke nomor WhatsApp dan email terdaftar.": "Send transaction receipts, digital invoices, and receipt number updates to your registered WhatsApp number and email.",
  "Simpan Preferensi Notifikasi": "Save Notification Preferences",
  "Ubah Bahasa": "Change Language",
  "Pilih bahasa utama yang ingin Anda gunakan dalam antarmuka aplikasi SembakoKu.": "Choose the main language you want to use in the SembakoKu application interface.",
  "Pengaturan bahasa berhasil disimpan": "Language settings saved successfully",
  "Pengaturan notifikasi berhasil diperbarui": "Notification settings updated successfully",
  "Password berhasil diperbarui": "Password updated successfully",
  "Pengaturan Akun": "Account Settings",
  "Semua": "All",
  "Belum ada pesanan": "No orders yet",
  "Anda belum pernah melakukan pemesanan. Yuk, mulai belanja sekarang!": "You haven't made any orders yet. Let's start shopping now!",
  "Detail Pesanan": "Order Details",
  "Tanggal & Waktu": "Date & Time",
  "Jasa Pengiriman": "Shipping Service",
  "Alamat Pengiriman:": "Shipping Address:",
  "Daftar Produk:": "Product List:",
  "Subtotal Produk": "Product Subtotal",
  "Total Pembayaran": "Total Payment",
  "Tutup": "Close",
  "Beri Ulasan": "Leave a Review",
  "Dikirim": "Shipped",
  "Dalam Pengiriman": "In Delivery",
  "Selesai": "Completed",
  "Dibatalkan": "Cancelled",
  "Nomor Pesanan": "Order Number",
  "Tanggal Pesanan": "Order Date",
  "Status": "Status",
  "Total Pesanan": "Order Total",
  "Belum ada riwayat pesanan": "No order history yet",
  "Masuk ke Akun": "Login to Account",
  "Masuk ke Akun Anda": "Login to Your Account",
  "Selamat datang kembali! Silakan masuk untuk melanjutkan belanja.": "Welcome back! Please login to continue shopping.",
  "Password": "Password",
  "Ingat saya": "Remember me",
  "Lupa password?": "Forgot password?",
  "Belum punya akun?": "Don't have an account?",
  "Daftar di sini": "Register here",
  "Daftar Akun Baru": "Register New Account",
  "Buat Akun Baru": "Create New Account",
  "Buat akun gratis untuk mulai memesan sembako favorit, memantau stok, dan mendapatkan penawaran khusus.": "Create a free account to start ordering favorite groceries, track stock, and get special offers.",
  "Konfirmasi Password": "Confirm Password",
  "Sudah punya akun?": "Already have an account?",
  "Login di sini": "Login here",
  "Tentang SembakoKu": "About SembakoKu",
  "Tentang Kami — SembakoKu": "About Us — SembakoKu",
  "Solusi Belanja Sembako Modern & Terpercaya": "Modern & Trusted Grocery Shopping Solution",
  "SembakoKu hadir untuk memudahkan masyarakat dalam memenuhi kebutuhan sembako sehari-hari secara cepat, praktis, dan hemat.": "SembakoKu is here to make it easy for people to meet their daily grocery needs quickly, practically, and economically.",
  "Visi Kami": "Our Vision",
  "Menjadi platform belanja kebutuhan pokok terdepan dan terpercaya di Indonesia.": "To become the leading and most trusted basic food shopping platform in Indonesia.",
  "Misi Kami": "Our Mission",
  "Menyediakan produk sembako berkualitas dengan harga bersaing serta pengiriman yang tepat waktu.": "Providing quality grocery products at competitive prices and timely delivery.",
  "Mitra Petani & Distributor": "Farmer & Distributor Partners",
  "Pelanggan Terdaftar": "Registered Customers",
  "Produk Tersedia": "Available Products",
  "Navigasi": "Navigation",
  "Bantuan": "Help & Support",
  "FAQ": "FAQ",
  "Cara Belanja": "How to Shop",
  "Kontak": "Contact",
  "Website penjualan sembako online yang memudahkan pelanggan belanja kebutuhan pokok kapan saja, di mana saja.": "Online grocery store making it easy for customers to shop for daily essentials anytime, anywhere.",
  "Seluruh hak cipta dilindungi.": "All rights reserved.",
  "Hak Cipta Dilindungi": "All Rights Reserved",
  "(4.5 · 156 ulasan)": "(4.5 · 156 reviews)",
  "(4.6 · 287 ulasan)": "(4.6 · 287 reviews)",
  "(4.7 · 88 ulasan)": "(4.7 · 88 reviews)",
  "(4.8 · 245 ulasan)": "(4.8 · 245 reviews)",
  "(4.8 · 321 ulasan)": "(4.8 · 321 reviews)",
  "(4.8 · 94 ulasan)": "(4.8 · 94 reviews)",
  "(4.9 · 101 ulasan)": "(4.9 · 101 reviews)",
  "(4.9 · 116 ulasan)": "(4.9 · 116 reviews)",
  "(4.9 · 189 ulasan)": "(4.9 · 189 reviews)",
  "(5.0 · 128 ulasan)": "(5.0 · 128 reviews)",
  "(5.0 · 132 ulasan)": "(5.0 · 132 reviews)",
  "(5.0 · 412 ulasan)": "(5.0 · 412 reviews)",
  "+ Tambah Produk": "+ Tambah Products",
  "12 Produk": "12 Products",
  "142 terjual": "142 sold",
  "16 Produk": "16 Products",
  "18 Produk": "18 Products",
  "1?2 hari kerja": "1?2 business days",
  "1–2 hari kerja": "1–2 business days",
  "21 Produk": "21 Products",
  "24 Produk": "24 Products",
  "27 Produk": "27 Products",
  "310 terjual": "310 sold",
  "32 Produk": "32 Products",
  "86 terjual": "86 sold",
  "9 Produk": "9 Products",
  "98 terjual": "98 sold",
  "Gambar Produk": "Gambar Products",
  "Kategori Produk": "Kategori Products",
  "Kelola Produk": "Kelola Products",
  "Kode Produk": "Kode Products",
  "Nama Produk": "Nama Products",
  "Total Produk": "Total Products",
  "Ulasan": "Reviews",
  "Ulasan Pelanggan": "Customer Reviews",
  "Ulasan & Rating Pelanggan": "Customer Reviews & Ratings",
  "Ulasan & Rating": "Reviews & Ratings",
  "Tulis Ulasan Anda": "Write Your Review",
  "Kirim Ulasan Sekarang": "Submit Review Now",
  "Kirim Ulasan": "Submit Review",
  "Rating Kepuasan": "Satisfaction Rating",
  "Ulasan Anda": "Your Review",
  "Pembeli Terverifikasi": "Verified Buyer",
  "Semua Ulasan": "All Reviews",
  "5 Bintang": "5 Stars",
  "4 Bintang": "4 Stars",
  "3 Bintang": "3 Stars",
  "2 Bintang": "2 Stars",
  "1 Bintang": "1 Star",
  "Sangat Puas (5 Bintang)": "Very Satisfied (5 Stars)",
  "Puas (4 Bintang)": "Satisfied (4 Stars)",
  "Cukup Baik (3 Bintang)": "Fair (3 Stars)",
  "Kurang Puas (2 Bintang)": "Dissatisfied (2 Stars)",
  "Sangat Kecewa (1 Bintang)": "Very Dissatisfied (1 Star)",
  "100% Produk Asli & Segar": "100% Authentic & Fresh Products",
  "Pengiriman Cepat & Tepat Waktu": "Fast & On-time Delivery",
  "Kemasan Rapi & Higienis": "Neat & Hygienic Packaging",
  "Apakah ulasan ini membantu?": "Was this review helpful?",
  "Ulasan & Rating SembakoKu": "SembakoKu Reviews & Ratings",
  "Tulis Ulasan Baru": "Write New Review",
  "Skor Kepuasan Pelanggan": "Customer Satisfaction Score",
  "Distribusi Rating": "Rating Distribution",
  "Tulis Ulasan & Penilaian Anda": "Write Your Review & Rating",
  "Beri Rating Kepuasan": "Give Satisfaction Rating",
  "Semua Ulasan Pembeli": "All Customer Reviews",
  "Kepuasan Pelanggan": "Customer Satisfaction",
  "Berdasarkan": "Based on",
  "ulasan terverifikasi": "verified reviews",
  "Baru saja": "Just now",
  "2 hari lalu": "2 days ago",
  "3 hari lalu": "3 days ago",
  "5 hari lalu": "5 days ago",
  "1 minggu lalu": "1 week ago",
  "Keunggulan Belanja di SembakoKu": "Advantages of Shopping at SembakoKu",
  "Belanja Mudah": "Easy Shopping",
  "Belanja kebutuhan sehari-hari tanpa harus datang langsung ke toko.": "Shop for daily needs without having to visit the store.",
  "Stok Terupdate": "Updated Stock",
  "Informasi ketersediaan produk selalu ditampilkan secara real-time.": "Product availability information is always shown in real-time.",
  "Harga produk dapat dilihat dengan jelas tanpa biaya tersembunyi.": "Product prices can be seen clearly without hidden fees.",
  "Pembayaran Mudah": "Easy Payment",
  "Proses pembayaran dibuat sederhana, praktis, dan aman.": "The payment process is made simple, practical, and safe.",
  "Pengalaman nyata berbelanja sembako hemat, cepat, dan terpercaya": "Real experiences of shopping for groceries affordably, quickly, and reliably",
  "Belanja Kebutuhan Harian Lebih Praktis": "More Practical Daily Grocery Shopping",
  "Ribuan produk sembako pilihan, harga jelas, stok selalu update. Yuk mulai belanja sekarang bersama SembakoKu.": "Thousands of selected grocery products, clear prices, always updated stock. Let's start shopping now with SembakoKu.",
  "Mulai Belanja": "Start Shopping",
  "Video Ulasan": "Review Video",
  "Video Ulasan Pelanggan": "Customer Review Video",
  "Dashboard Admin": "Admin Dashboard",
  "Halaman Profil": "Profile Page",
  "Memuat produk...": "Loading products...",
  "Memuat keranjang...": "Loading cart...",
  "Silakan login terlebih dahulu!": "Please login first!",
  "Respon Penjual:": "Seller Response:",
  "Ulasan ini membantu": "This review is helpful",
  "Variasi:": "Variation:",
  "Susu Kental Manis": "Sweetened Condensed Milk",
  "Susu Bubuk": "Milk Powder",
  "Susu UHT 1 Liter": "UHT Milk 1 Liter",
  "Susu UHT": "UHT Milk",
  "Kopi Bubuk Sachet 10pcs": "Ground Coffee Sachet 10pcs",
  "Kopi Bubuk Sachet": "Ground Coffee Sachet",
  "Kopi Hitam 200g": "Black Coffee 200g",
  "Kopi Hitam": "Black Coffee",
  "Teh Celup": "Tea Bags",
  "Sirup Jeruk": "Orange Syrup",
  "Mie Instan Goreng": "Fried Instant Noodles",
  "Mie Goreng Spesial 1 Dus": "Special Fried Noodles 1 Carton",
  "Tepung Terigu 1 Kg": "Wheat Flour 1 Kg",
  "Tepung Terigu": "Wheat Flour",
  "Tepung Bumbu": "Seasoned Flour",
  "Minyak Goreng 1 Liter": "Cooking Oil 1 Liter",
  "Beras Premium 5 Kg": "Premium Rice 5 Kg",
  "Gula Pasir 1 Kg": "Granulated Sugar 1 Kg",
  "Telur Ayam 1 Kg": "Chicken Eggs 1 Kg",
  "Deterjen Bubuk 800g": "Powder Detergent 800g",
  "Deterjen Bubuk": "Powder Detergent",
  "Sabun Cuci Piring": "Dishwashing Liquid",
  "Pembersih Lantai": "Floor Cleaner",
  "Pelembut Pakaian": "Fabric Softener",
  "Sampo": "Shampoo",
  "Pasta Gigi": "Toothpaste",
  "Sikat Gigi": "Toothbrush",
  "Tisu Wajah": "Facial Tissue",
  "Saus Sambal": "Chili Sauce",
  "Kecap Manis": "Sweet Soy Sauce",
  "Kecap Asin": "Soy Sauce",
  "Margarin": "Margarine",
  "Garam Halus": "Fine Salt",
  "Madu Murni": "Pure Honey",
  "Kental Manis": "Sweetened Condensed",
  "Susu kental manis lezat dan bergizi.": "Delicious and nutritious sweetened condensed milk.",
  "Susu kental manis gurih cocok untuk campuran kopi, teh, dan roti.": "Delicious sweetened condensed milk, perfect for coffee, tea, and bread.",
  "Stok tersedia:": "Available stock:",
  "Stok tersedia": "Available stock",
  "Mungkin Anda Suka": "You May Also Like",
  "Kebutuhan Rumah": "Household Needs",
  "Kebutuhan Rumah Tangga": "Household Needs",
  "Estimasi Pengiriman": "Estimated Delivery",
  "hari kerja": "business days",
  "Tambahkan ke keranjang": "Add to cart",
  "ditambahkan ke keranjang": "added to cart",
  "Lacak": "Track",
  "Lacak Pesanan": "Track Order",
  "Lacak Pengiriman": "Track Delivery",
  "Lacak Pengiriman SembakoKu Express": "Track SembakoKu Express Delivery",
  "Lacak Paket": "Track Package",
  "Sudah Diulas": "Reviewed",
  "Pesan Lagi": "Order Again",
  "Beri Ulasan": "Leave a Review",
  "Beri Ulasan Produk": "Review Product",
  "Bagikan kepuasan belanja Anda untuk membantu pembeli lain": "Share your shopping satisfaction to help other buyers",
  "Bagaimana kualitas produk & pelayanan kami?": "How was the product quality & our service?",
  "Pilih hal yang paling Anda sukai (Opsional):": "Choose what you liked most (Optional):",
  "Kualitas produk segar & original.": "Fresh & original product quality.",
  "Pengiriman cepat & kurir ramah.": "Fast delivery & friendly courier.",
  "Kemasan rapi, aman, & higienis.": "Neat, safe, & hygienic packaging.",
  "Harga terjangkau & sesuai deskripsi.": "Affordable price & as described.",
  "Tuliskan ulasan Anda...": "Write your review...",
  "Tambahkan Foto": "Add Photo",
  "Tambahkan Video": "Add Video",
  "Format JPG, PNG, WEBP maks 5MB": "Format JPG, PNG, WEBP max 5MB",
  "Format MP4, MOV maks 30MB (maks 1 menit)": "Format MP4, MOV max 30MB (max 1 min)",
  "Kirim Ulasan Sekarang": "Submit Review Now",
  "Mengirim Ulasan...": "Submitting Review...",
  "Ulasan berhasil dikirim! Terima kasih atas feedback Anda.": "Review submitted successfully! Thank you for your feedback.",
  "Memuat pesanan...": "Loading orders...",
  "Gagal memuat pesanan.": "Failed to load orders.",
  "Penerima:": "Recipient:",
  "Catatan:": "Notes:",
  "Nomor Resi": "Tracking Number",
  "Nomor Resi atau Nomor Pesanan (#SBK...)": "Tracking Number or Order Number (#SBK...)",
  "Masukkan Nomor Resi atau Nomor Pesanan (#SBK...)": "Enter Tracking Number or Order Number (#SBK...)",
  "Pantau posisi kurir dan status perjalanan sembako Anda secara langsung dan akurat.": "Track the courier position and your grocery delivery status directly and accurately.",
  "Pesanan Dibuat": "Order Placed",
  "Pesanan diterima oleh sistem.": "Order received by the system.",
  "Pembayaran Dikonfirmasi": "Payment Confirmed",
  "Pembayaran telah berhasil diverifikasi.": "Payment has been successfully verified.",
  "Dikemas Penjual": "Packed by Seller",
  "Sedang Berlangsung": "In Progress",
  "Kurir sedang mengantar pesanan Anda.": "Courier is delivering your order.",
  "Pesanan Selesai": "Order Completed",
  "Pesanan telah diterima oleh pelanggan.": "Order has been received by customer.",
  "Sedang Diantar": "Out for Delivery",
  "Telah Diterima": "Delivered",
  "Sedang Dikemas": "Being Packed",
  "Pilihan Cepat Demo:": "Quick Demo Options:",
  "Memuat data tracking...": "Loading tracking data...",
  "Resi atau pesanan tidak ditemukan.": "Tracking number or order not found.",
  "Data tidak ditemukan": "Data not found",
  "Pesanan tidak ditemukan": "Order not found",
  "Tuliskan ulasan Anda minimal 5 karakter": "Write your review with at least 5 characters",
  "Ukuran foto maksimal 5MB": "Maximum photo size 5MB",
  "Ukuran video maksimal 30MB": "Maximum video size 30MB",
  "Puas & Sesuai": "Satisfied & Suitable",
  "Sangat Puas!": "Very Satisfied!",
  "Sangat Kecewa": "Very Dissatisfied",
  "Kurang Puas": "Dissatisfied",
  "Cukup Baik": "Fair",
  "Total:": "Total:",
  "Salin": "Copy",
  "Lihat Detail": "View Details",
  "← Lanjut Belanja": "← Continue Shopping",
  "Lanjut Belanja": "Continue Shopping",
  "Keranjang Anda kosong": "Your cart is empty",
  "Yuk mulai belanja kebutuhan sembako favorit Anda.": "Let's start shopping for your favorite groceries.",
  "Nama Penerima": "Recipient Name",
  "Nama lengkap": "Full name",
  "Alamat Lengkap": "Full Address",
  "Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan": "Street name, house number, RT/RW, sub-district, district",
  "Transfer Bank (Virtual Account)": "Bank Transfer (Virtual Account)",
  "Dicek Otomatis": "Auto-checked",
  "BCA Virtual Account (Dicek Otomatis)": "BCA Virtual Account (Auto-checked)",
  "Instan Scan": "Instant Scan",
  "Bayar di Tempat": "Cash on Delivery",
  "COD (Bayar di Tempat)": "COD (Cash on Delivery)",
  "Bayar tunai ke kurir saat sembako tiba di alamat Anda": "Pay cash to courier when groceries arrive at your address",
  "GoPay, OVO, DANA, LinkAja & Seluruh Mobile Banking": "GoPay, OVO, DANA, LinkAja & All Mobile Banking",
  "Bank BCA (Virtual Account)": "Bank BCA (Virtual Account)",
  "Bank Mandiri (Virtual Account)": "Bank Mandiri (Virtual Account)",
  "Bank BRI (BRIVA)": "Bank BRI (BRIVA)",
  "Bank BNI (Virtual Account)": "Bank BNI (Virtual Account)",
  "Kembali ke Beranda": "Back to Home",
  "Kembali ke Keranjang": "Back to Cart"
};

  // Generate reverse dictionary for clean bidirectional translation (EN -> ID)
  var reverseI18nDict = {};
  for (var idKey in i18nDict) {
    if (Object.prototype.hasOwnProperty.call(i18nDict, idKey)) {
      var enVal = i18nDict[idKey];
      if (idKey !== enVal) {
        if (!reverseI18nDict[enVal]) {
          reverseI18nDict[enVal] = idKey;
        }
      }
    }
  }
  // Common variants / edge cases
  reverseI18nDict["3,400+ satisfied customers"] = "3.400+ pelanggan puas";
  reverseI18nDict["3.400+ satisfied customers"] = "3.400+ pelanggan puas";

  var sortedPhraseKeys = Object.keys(i18nDict).sort(function (a, b) {
    return b.length - a.length;
  });
  var sortedReverseKeys = Object.keys(reverseI18nDict).sort(function (a, b) {
    return b.length - a.length;
  });

  function translateText(text, lang) {
    if (!text || typeof text !== 'string') return text;
    var dict = (lang === 'en') ? i18nDict : reverseI18nDict;
    var keys = (lang === 'en') ? sortedPhraseKeys : sortedReverseKeys;

    var trimmed = text.trim();
    if (dict[trimmed]) {
      var matchLeading = text.match(/^\s*/);
      var matchTrailing = text.match(/\s*$/);
      var leadingSpace = matchLeading ? matchLeading[0] : '';
      var trailingSpace = matchTrailing ? matchTrailing[0] : '';
      return leadingSpace + dict[trimmed] + trailingSpace;
    }

    var val = text;
    for (var i = 0; i < keys.length; i++) {
      var k = keys[i];
      if (val.indexOf(k) !== -1) {
        val = val.split(k).join(dict[k]);
      }
    }
    return val;
  }

  function translateDomNode(node, lang) {
    if (!node) return;

    if (node.nodeType === Node.TEXT_NODE) {
      var currentVal = node.nodeValue;
      if (!currentVal || !currentVal.trim()) return;

      var newVal = translateText(currentVal, lang);
      if (newVal !== currentVal) {
        node.nodeValue = newVal;
      }
      return;
    }

    if (node.nodeType === Node.ELEMENT_NODE) {
      if (node.tagName === 'SCRIPT' || node.tagName === 'STYLE') return;

      var attrs = ['placeholder', 'title', 'aria-label', 'data-demo-form'];
      for (var a = 0; a < attrs.length; a++) {
        var attrName = attrs[a];
        var attrVal = node.getAttribute(attrName);
        if (attrVal && attrVal.trim()) {
          var newAttrVal = translateText(attrVal, lang);
          if (newAttrVal !== attrVal) {
            node.setAttribute(attrName, newAttrVal);
          }
        }
      }

      if (node.tagName === 'INPUT' && (node.type === 'button' || node.type === 'submit')) {
        if (node.value && node.value.trim()) {
          var newInputValue = translateText(node.value, lang);
          if (newInputValue !== node.value) {
            node.value = newInputValue;
          }
        }
      }

      var children = node.childNodes;
      for (var c = 0; c < children.length; c++) {
        translateDomNode(children[c], lang);
      }
    }
  }

  function applyGlobalLanguage(lang, showNotification) {
    if (lang !== 'en' && lang !== 'id') lang = 'id';
    localStorage.setItem('sembakoku_lang', lang);
    document.cookie = "sembakoku_lang=" + encodeURIComponent(lang) + ";path=/;max-age=" + (365 * 24 * 3600) + ";SameSite=Lax";
    document.documentElement.lang = lang;

    if (document.title) {
      document.title = translateText(document.title, lang);
    }

    if (document.body) {
      translateDomNode(document.body, lang);
    }

    var langSelectEl = document.getElementById('languageSelect');
    if (langSelectEl) {
      langSelectEl.value = lang;
    }

    if (typeof updateLangBtnState === 'function') {
      updateLangBtnState(lang);
    }

    // Sync navbar toggle state
    syncNavLangToggle(lang);

    // Broadcast change for other listeners
    window.dispatchEvent(new CustomEvent('sembakoku:langchange', { detail: { lang: lang } }));

    if (showNotification && typeof window.showToast === 'function') {
      window.showToast(lang === 'en' ? 'Language switched to English <svg style="vertical-align: middle; margin-left:4px;" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1 4-10z"></path></svg>' : 'Bahasa diubah ke Bahasa Indonesia <svg style="vertical-align: middle; margin-left:4px;" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1 4-10z"></path></svg>');
    }
  }

  // Export globally for dynamic pages
  window.applyGlobalLanguage = applyGlobalLanguage;
  window.translateDomNode = translateDomNode;

  /* ---------- NAVBAR LANG TOGGLE SYNC ---------- */
  function syncNavLangToggle(lang) {
    var btnId = document.getElementById('navLangBtnId');
    var btnEn = document.getElementById('navLangBtnEn');
    var indicator = document.getElementById('navLangIndicator');
    if (btnId) {
      if (lang === 'id') { btnId.classList.add('is-active'); } else { btnId.classList.remove('is-active'); }
    }
    if (btnEn) {
      if (lang === 'en') { btnEn.classList.add('is-active'); } else { btnEn.classList.remove('is-active'); }
    }
    if (indicator) {
      if (lang === 'en') { indicator.classList.add('is-en'); } else { indicator.classList.remove('is-en'); }
    }
  }

  // Navbar toggle click handlers (INSTANT SWITCH WITHOUT RELOAD)
  var navLangToggle = document.getElementById('navLangToggle');
  if (navLangToggle) {
    navLangToggle.addEventListener('click', function (e) {
      var btn = e.target.closest('.lang-toggle__btn');
      if (btn) {
        var targetLang = btn.getAttribute('data-lang');
        if (targetLang) applyGlobalLanguage(targetLang, true);
      } else {
        var cur = localStorage.getItem('sembakoku_lang') || 'id';
        applyGlobalLanguage(cur === 'en' ? 'id' : 'en', true);
      }
    });
  }

  var navLangBtnId = document.getElementById('navLangBtnId');
  var navLangBtnEn = document.getElementById('navLangBtnEn');
  if (navLangBtnId && !navLangToggle) {
    navLangBtnId.addEventListener('click', function () {
      applyGlobalLanguage('id', true);
    });
  }
  if (navLangBtnEn && !navLangToggle) {
    navLangBtnEn.addEventListener('click', function () {
      applyGlobalLanguage('en', true);
    });
  }

  // Settings page select (if present)
  var langSelectEl = document.getElementById('languageSelect');
  if (langSelectEl) {
    langSelectEl.value = localStorage.getItem('sembakoku_lang') || 'id';
    langSelectEl.addEventListener('change', function () {
      applyGlobalLanguage(langSelectEl.value, true);
    });
  }

  window.addEventListener('storage', function (e) {
    if (e.key === 'sembakoku_lang' && e.newValue) {
      applyGlobalLanguage(e.newValue, false);
    }
  });

  var initialLang = localStorage.getItem('sembakoku_lang') || 'id';
  if (initialLang === 'en') {
    applyGlobalLanguage('en', false);
  } else {
    document.documentElement.lang = 'id';
    syncNavLangToggle('id');
    var langSelectInit = document.getElementById('languageSelect');
    if (langSelectInit) langSelectInit.value = 'id';
    if (typeof updateLangBtnState === 'function') updateLangBtnState('id');
  }

  /* ---------- PROMO STRIKETHROUGH FORMATTER ---------- */
  document.querySelectorAll('.product-card, .detail-info').forEach(container => {
    const nameEl = container.querySelector('.product-name, h1');
    const badgePromo = container.querySelector('.badge--promo');
    
    if (nameEl && (badgePromo || nameEl.textContent.trim() === 'Minyak Goreng 1 Liter' || nameEl.textContent.trim() === 'Sabun Cuci Piring')) {
      const priceEl = container.querySelector('.product-price, .detail-price');
      if (priceEl && !priceEl.dataset.promoApplied) {
        const text = priceEl.textContent.trim();
        if (text.includes('Rp20.000') || text.includes('Rp12.500')) {
          let oldPrice = text.includes('Rp20.000') ? 'Rp25.000' : 'Rp15.000';
          
          priceEl.innerHTML = `<div style="display:flex; flex-direction:column; line-height:1.1;">
            <span style="font-size:0.8rem; text-decoration:line-through; color:var(--text-gray); font-weight:500;">${oldPrice}</span>
            <span>${text}</span>
          </div>`;
          priceEl.dataset.promoApplied = "true";
        }
      }
    }
  });

    // 6. POPULATE PROFILE SIDEBAR IF EXISTS
    var sidebarName = document.getElementById('sidebarName');
    var sidebarEmail = document.getElementById('sidebarEmail');
    var sidebarAvatar = document.getElementById('sidebarAvatar');
    if(sidebarName || sidebarEmail || sidebarAvatar) {
        try {
            var userStr = localStorage.getItem('sembakoku_user');
            if(userStr) {
                var user = JSON.parse(userStr);
                if(sidebarName) sidebarName.textContent = user.name;
                if(sidebarEmail) sidebarEmail.textContent = user.email;
                if(sidebarAvatar) {
                    var initials = user.name.split(' ').map(function(n){ return n[0]; }).join('').substring(0,2).toUpperCase();
                    sidebarAvatar.textContent = initials;
                }
            }
        } catch(e) {}
    }

    /* ---------- AUTO TRANSLATE DYNAMIC CONTENT ---------- */
    var __isTranslating = false;
    var langObserver = new MutationObserver(function(mutations) {
      if (__isTranslating) return;
      var currentLang = localStorage.getItem('sembakoku_lang') || 'id';
      if (currentLang !== 'en') return;
      
      var shouldTranslate = false;
      for (var i = 0; i < mutations.length; i++) {
        if (mutations[i].addedNodes && mutations[i].addedNodes.length > 0) {
          shouldTranslate = true;
          break;
        }
      }
      
      if (shouldTranslate) {
        __isTranslating = true;
        setTimeout(function() {
          translateDomNode(document.body, currentLang);
          __isTranslating = false;
        }, 60);
      }
    });
    
    if (document.body) {
      langObserver.observe(document.body, { childList: true, subtree: true });
    }

});