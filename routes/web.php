<?php

use App\Http\Controllers\Auth\GoogleAuthController;
use Illuminate\Support\Facades\Route;

// Google OAuth 2.0
Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirectToGoogle'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

Route::group(['middleware' => function ($request, $next) {
    if (auth()->check() && auth()->user()->role !== 'admin') {
        return redirect('/?error=' . urlencode('Akses ditolak. Halaman khusus Administrator.'));
    }
    return $next($request);
}], function () {
    Route::get('/admin-dashboard', function () { return view('admin.admin-dashboard'); });
    Route::get('/admin-laporan', function () { return view('admin.admin-laporan'); });
    Route::get('/admin-pelanggan', function () { return view('admin.admin-pelanggan'); });
    Route::get('/admin-pesanan', function () { return view('admin.admin-pesanan'); });
    Route::get('/admin-produk', function () { return view('admin.admin-produk'); });
    Route::get('/admin-stok', function () { return view('admin.admin-stok'); });
    Route::get('/admin-ulasan', function () { return view('admin.admin-ulasan'); });
});
Route::get('/checkout', function () { return view('pages.checkout'); });
Route::get('/produk/{slug}', function () { return view('pages.detail-produk'); });
Route::get('/', function () { return view('pages.index'); });
Route::get('/keranjang', function () { return view('pages.keranjang'); });
Route::get('/login', function () { return view('pages.login'); });
Route::get('/register', function () { return view('pages.register'); });
Route::get('/pembayaran', function () { return view('pages.pembayaran'); });
Route::get('/produk', function () { return view('pages.produk'); });
Route::get('/produk-2', function () { return view('pages.produk-2'); });
Route::get('/produk-3', function () { return view('pages.produk-3'); });
Route::get('/profil', function () { return view('pages.profil'); });
Route::get('/pengaturan-akun', function () { return view('pages.pengaturan-akun'); });
Route::get('/wishlist', function () { return view('pages.wishlist'); });
Route::get('/riwayat-pesanan', function () { return view('pages.riwayat-pesanan'); });
Route::get('/lacak-pesanan', function () { return view('pages.lacak-pesanan'); });
Route::get('/forgot-password', function () { return view('pages.forgot-password'); });
Route::get('/reset-password/{token}', function ($token) { return view('pages.reset-password', ['token' => $token]); });
Route::get('/syarat-ketentuan', function () { return view('pages.syarat-ketentuan'); });
Route::get('/hubungi-kami', function () { return view('pages.hubungi-kami'); });