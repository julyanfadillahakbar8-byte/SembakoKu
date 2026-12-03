<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserNotification;
use App\Services\NotificationService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    use ApiResponse;

    public function __construct(private NotificationService $notificationService)
    {
    }

    /**
     * List authenticated user's notification history.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = UserNotification::where('user_id', $user->id)
            ->latest('id');

        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }

        if ($request->boolean('unread_only')) {
            $query->where('is_read', false);
        }

        $limit = min(max((int) $request->input('limit', 30), 1), 100);
        $items = $query->limit($limit)->get();
        $unreadCount = UserNotification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        return $this->successResponse([
            'items'        => $items,
            'unread_count' => $unreadCount,
            'preferences'  => [
                'notif_order'    => (bool) $user->notif_order,
                'notif_promo'    => (bool) $user->notif_promo,
                'notif_reminder' => (bool) $user->notif_reminder,
                'notif_wa_email' => (bool) $user->notif_wa_email,
            ],
        ], 'Riwayat notifikasi pengguna.');
    }

    /**
     * Mark all unread notifications for the user as read.
     */
    public function readAll(Request $request): JsonResponse
    {
        $user = $request->user();

        $updated = UserNotification::where('user_id', $user->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return $this->successResponse([
            'updated_count' => $updated,
            'unread_count'  => 0,
        ], 'Semua notifikasi ditandai sudah dibaca.');
    }

    /**
     * Mark a single notification as read.
     */
    public function markAsRead(Request $request, int $id): JsonResponse
    {
        $user = $request->user();

        $notification = UserNotification::where('user_id', $user->id)
            ->where('id', $id)
            ->first();

        if (!$notification) {
            return $this->errorResponse('Notifikasi tidak ditemukan.', 404);
        }

        if (!$notification->is_read) {
            $notification->is_read = true;
            $notification->read_at = now();
            $notification->save();
        }

        $unreadCount = UserNotification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        return $this->successResponse([
            'notification' => $notification,
            'unread_count' => $unreadCount,
        ], 'Notifikasi ditandai sudah dibaca.');
    }

    /**
     * Simulate sending notifications matching the user's currently active toggles.
     */
    public function test(Request $request): JsonResponse
    {
        $user = $request->user()->fresh();
        $onlyType = $request->input('type');

        if ($onlyType && !in_array($onlyType, [
            UserNotification::TYPE_ORDER,
            UserNotification::TYPE_PROMO,
            UserNotification::TYPE_REMINDER,
            UserNotification::TYPE_WA_EMAIL,
        ], true)) {
            return $this->errorResponse('Jenis notifikasi tidak valid.', 422);
        }

        $result = $this->notificationService->sendTestNotifications($user, $onlyType);
        $sent = $result['sent'];
        $skipped = $result['skipped'];

        $sentCount = count($sent);
        $message = $sentCount > 0
            ? "Berhasil mengirim {$sentCount} notifikasi tes sesuai preferensi aktif."
            : 'Tidak ada notifikasi yang dikirim karena seluruh toggle terkait sedang nonaktif.';

        return $this->successResponse([
            'sent_count'    => $sentCount,
            'sent'          => $sent,
            'skipped_types' => $skipped,
        ], $message);
    }
}
