<?php

namespace App\Services;

use App\Mail\OrderNotificationMail;
use App\Models\Order;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    /**
     * Map notification types to their boolean column on the users table.
     */
    private const PREFERENCE_COLUMNS = [
        UserNotification::TYPE_ORDER    => 'notif_order',
        UserNotification::TYPE_PROMO    => 'notif_promo',
        UserNotification::TYPE_REMINDER => 'notif_reminder',
        UserNotification::TYPE_WA_EMAIL => 'notif_wa_email',
    ];

    /**
     * Check whether the user has enabled a notification type.
     */
    public function isPreferenceEnabled(User $user, string $type): bool
    {
        $column = self::PREFERENCE_COLUMNS[$type] ?? null;

        if (!$column) {
            return false;
        }

        $value = $user->{$column};

        return is_null($value) ? true : (bool) $value;
    }

    /**
     * Create and optionally dispatch a notification if user preference allows it.
     */
    public function send(
        User $user,
        string $type,
        string $title,
        string $message,
        string $channel = UserNotification::CHANNEL_IN_APP,
        array $meta = []
    ): ?UserNotification {
        if (!$this->isPreferenceEnabled($user, $type)) {
            return null;
        }

        return UserNotification::create([
            'user_id' => $user->id,
            'type'    => $type,
            'title'   => $title,
            'message' => $message,
            'channel' => $channel,
            'meta'    => $meta,
            'is_read' => false,
        ]);
    }

    /**
     * Notify user on real order lifecycle events (checkout, payment verified, status updated).
     *
     * @return array<int, UserNotification>
     */
    public function notifyOrderEvent(Order $order, string $eventType, array $context = []): array
    {
        $user = $order->user ?? ($order->user_id ? User::find($order->user_id) : null);

        if (!$user) {
            return [];
        }

        [$title, $message] = $this->buildOrderCopy($order, $eventType, $context);
        $meta = array_merge([
            'event'           => $eventType,
            'order_id'        => $order->id,
            'order_code'      => $order->order_code,
            'order_status'    => $order->order_status,
            'payment_status'  => $order->payment_status,
            'tracking_number' => $order->tracking_number,
        ], $context);

        $created = [];

        $inApp = $this->send(
            $user,
            UserNotification::TYPE_ORDER,
            $title,
            $message,
            UserNotification::CHANNEL_IN_APP,
            $meta
        );

        if ($inApp) {
            $created[] = $inApp;
        }

        if ($this->isPreferenceEnabled($user, UserNotification::TYPE_WA_EMAIL)) {
            $created = array_merge(
                $created,
                $this->dispatchWaAndEmail($user, $title, $message, $order, $meta)
            );
        }

        return $created;
    }

    /**
     * Send a promo notification if notif_promo is enabled.
     */
    public function sendPromoNotification(User $user, ?string $title = null, ?string $message = null, array $meta = []): ?UserNotification
    {
        return $this->send(
            $user,
            UserNotification::TYPE_PROMO,
            $title ?? 'Promo Spesial SembakoKu!',
            $message ?? 'Dapatkan cashback dan harga khusus sembako bulanan hari ini. Gunakan kode promo di halaman checkout!',
            UserNotification::CHANNEL_IN_APP,
            $meta
        );
    }

    /**
     * Send a grocery restock reminder if notif_reminder is enabled.
     */
    public function sendReminderNotification(User $user, ?string $title = null, ?string $message = null, array $meta = []): ?UserNotification
    {
        return $this->send(
            $user,
            UserNotification::TYPE_REMINDER,
            $title ?? 'Pengingat Belanja Sembako Rutin',
            $message ?? 'Stok beras, minyak goreng, atau gula di rumah mungkin mulai menipis. Yuk cek kebutuhan pokok Anda di SembakoKu!',
            UserNotification::CHANNEL_IN_APP,
            $meta
        );
    }

    /**
     * Simulate sending notifications according to the user's currently active toggles.
     *
     * @return array{sent: array<int, UserNotification>, skipped: array<int, string>}
     */
    public function sendTestNotifications(User $user, ?string $onlyType = null): array
    {
        $sent = [];
        $skipped = [];

        $typesToRun = $onlyType
            ? [$onlyType]
            : [
                UserNotification::TYPE_ORDER,
                UserNotification::TYPE_PROMO,
                UserNotification::TYPE_REMINDER,
                UserNotification::TYPE_WA_EMAIL,
            ];

        foreach ($typesToRun as $type) {
            if (!$this->isPreferenceEnabled($user, $type)) {
                $skipped[] = $type;
                continue;
            }

            if ($type === UserNotification::TYPE_ORDER) {
                $notif = $this->send(
                    $user,
                    UserNotification::TYPE_ORDER,
                    'Tes Notifikasi Status Pesanan',
                    'Simulasi pemberitahuan pesanan: Pembayaran diterima dan kurir SembakoExpress siap mengantar pesanan Anda.',
                    UserNotification::CHANNEL_IN_APP,
                    ['is_test' => true]
                );
                if ($notif) {
                    $sent[] = $notif;
                }
            } elseif ($type === UserNotification::TYPE_PROMO) {
                $notif = $this->sendPromoNotification(
                    $user,
                    'Tes Promo & Diskon Spesial',
                    'Simulasi promo: Klaim voucher cashback sembako bulanan hingga Rp25.000 untuk belanja berikutnya!',
                    ['is_test' => true]
                );
                if ($notif) {
                    $sent[] = $notif;
                }
            } elseif ($type === UserNotification::TYPE_REMINDER) {
                $notif = $this->sendReminderNotification(
                    $user,
                    'Tes Pengingat Belanja Sembako',
                    'Simulasi pengingat: Waktunya restok beras 5kg dan minyak goreng 2L sesuai jadwal belanja rutin Anda.',
                    ['is_test' => true]
                );
                if ($notif) {
                    $sent[] = $notif;
                }
            } elseif ($type === UserNotification::TYPE_WA_EMAIL) {
                $waEmailNotifs = $this->dispatchWaAndEmail(
                    $user,
                    'Tes Notifikasi WhatsApp & Email',
                    'Simulasi pengiriman invoice digital dan update nomor resi ke email serta WhatsApp terdaftar Anda.',
                    null,
                    ['is_test' => true]
                );
                $sent = array_merge($sent, $waEmailNotifs);
            }
        }

        return [
            'sent'    => $sent,
            'skipped' => $skipped,
        ];
    }

    /**
     * Dispatch email via Laravel Mail and record simulated WhatsApp delivery.
     *
     * @return array<int, UserNotification>
     */
    private function dispatchWaAndEmail(User $user, string $title, string $message, ?Order $order = null, array $meta = []): array
    {
        $created = [];

        // 1. Email channel via Laravel Mail (works with MAIL_MAILER=log, array, or SMTP)
        $emailDispatched = false;
        $emailError = null;

        if (!empty($user->email)) {
            try {
                Mail::to($user->email)->send(new OrderNotificationMail($user, $title, $message, $order));
                $emailDispatched = true;
            } catch (\Throwable $e) {
                $emailError = $e->getMessage();
                Log::warning('Gagal mengirim email notifikasi SembakoKu: ' . $e->getMessage(), [
                    'user_id' => $user->id,
                    'email'   => $user->email,
                ]);
            }
        }

        $emailNotif = $this->send(
            $user,
            UserNotification::TYPE_WA_EMAIL,
            $title . ' (Email)',
            $message . ($user->email ? " [Dikirim ke {$user->email}]" : ''),
            UserNotification::CHANNEL_EMAIL,
            array_merge($meta, [
                'recipient_email' => $user->email,
                'mail_sent'       => $emailDispatched,
                'mail_error'      => $emailError,
                'mailer'          => config('mail.default'),
            ])
        );
        if ($emailNotif) {
            $created[] = $emailNotif;
        }

        // 2. WhatsApp channel simulation logged to Laravel log & notification history
        $phone = $order?->customer_phone ?: ($user->phone ?: 'belum diisi');
        Log::info('[WhatsApp Simulation] Notifikasi SembakoKu', [
            'user_id'    => $user->id,
            'phone'      => $phone,
            'title'      => $title,
            'message'    => $message,
            'order_code' => $order?->order_code,
        ]);

        $waNotif = $this->send(
            $user,
            UserNotification::TYPE_WA_EMAIL,
            $title . ' (WhatsApp)',
            $message . " [Simulasi WA ke {$phone}]",
            UserNotification::CHANNEL_WHATSAPP,
            array_merge($meta, [
                'recipient_phone' => $phone,
                'simulated'       => true,
            ])
        );
        if ($waNotif) {
            $created[] = $waNotif;
        }

        return $created;
    }

    /**
     * Build notification title & body for an order lifecycle event.
     *
     * @return array{0: string, 1: string}
     */
    private function buildOrderCopy(Order $order, string $eventType, array $context = []): array
    {
        $totalFormatted = 'Rp' . number_format((float) $order->grand_total, 0, ',', '.');
        $code = $order->order_code;

        if ($eventType === 'checkout') {
            $isCod = str_contains(strtolower((string) $order->payment_method), 'cod');
            $detail = $isCod
                ? "Pesanan {$code} senilai {$totalFormatted} dengan metode COD sedang diproses oleh tim kami."
                : "Pesanan {$code} senilai {$totalFormatted} berhasil dibuat. Silakan selesaikan pembayaran melalui {$order->payment_method}.";

            return ["Pesanan {$code} Berhasil Dibuat", $detail];
        }

        if ($eventType === 'payment_verified') {
            return [
                "Pembayaran Pesanan {$code} Lunas",
                "Pembayaran sebesar {$totalFormatted} untuk pesanan {$code} telah terverifikasi. Pesanan Anda segera kami siapkan.",
            ];
        }

        $status = (string) $order->order_status;
        $detail = match ($status) {
            'Dibayar' => "Pembayaran untuk pesanan {$code} telah diterima. Pesanan akan segera dikemas.",
            'Diproses' => "Pesanan {$code} sedang dikemas dan diperiksa kualitasnya oleh tim gudang SembakoKu.",
            'Dikirim' => "Kurir {$order->courier_name} ({$order->courier_service}) sedang menuju alamat Anda untuk pesanan {$code}. Resi: {$order->tracking_number}.",
            'Selesai' => "Pesanan {$code} telah selesai diterima. Terima kasih telah berbelanja di SembakoKu!",
            'Dibatalkan' => "Pesanan {$code} telah dibatalkan.",
            default => "Status pesanan {$code} diperbarui menjadi {$status}.",
        };

        return ["Status Pesanan {$code}: {$status}", $detail];
    }
}
