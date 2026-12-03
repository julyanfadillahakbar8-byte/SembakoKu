<?php

use App\Models\Order;
use App\Models\User;
use App\Services\NotificationService;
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

Artisan::command('notifications:send-promo {--title=} {--message=}', function () {
    $service = app(NotificationService::class);
    $sent = 0;
    User::where('role', 'customer')->chunkById(100, function ($users) use ($service, &$sent) {
        foreach ($users as $user) {
            if ($service->sendPromoNotification($user, $this->option('title') ?: null, $this->option('message') ?: null)) {
                $sent++;
            }
        }
    });
    $this->info("Notifikasi promo terkirim ke {$sent} pelanggan dengan preferensi promo aktif.");
})->purpose('Kirim notifikasi promo ke pelanggan yang mengaktifkan notif_promo');

Artisan::command('notifications:send-reminder {--title=} {--message=}', function () {
    $service = app(NotificationService::class);
    $sent = 0;
    User::where('role', 'customer')->chunkById(100, function ($users) use ($service, &$sent) {
        foreach ($users as $user) {
            if ($service->sendReminderNotification($user, $this->option('title') ?: null, $this->option('message') ?: null)) {
                $sent++;
            }
        }
    });
    $this->info("Notifikasi pengingat belanja terkirim ke {$sent} pelanggan dengan preferensi pengingat aktif.");
})->purpose('Kirim notifikasi pengingat belanja ke pelanggan yang mengaktifkan notif_reminder');

Schedule::command('orders:cancel-expired')->everyMinute();

