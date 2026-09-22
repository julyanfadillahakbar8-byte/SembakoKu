<?php

use App\Models\Order;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('orders:cancel-expired', function () {
    $count = Order::cancelExpiredOrders();
    $this->info("Berhasil membatalkan {$count} pesanan yang telah melewati batas waktu pembayaran 2 jam.");
})->purpose('Batalkan otomatis pesanan yang belum dibayar lebih dari 2 jam');

Schedule::command('orders:cancel-expired')->everyMinute();

