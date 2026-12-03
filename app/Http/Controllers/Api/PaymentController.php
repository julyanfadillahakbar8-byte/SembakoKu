<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\NotificationService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PaymentController extends Controller
{
    use ApiResponse;

    /**
     * Upload proof of payment / transfer receipt (Customer or Public with order_code).
     */
    public function uploadReceipt(Request $request, string|int $orderId): JsonResponse
    {
        $clean = preg_replace('/[^a-zA-Z0-9\-_~.]/', '', (string) $orderId);

        $order = Order::where('id', $orderId)
            ->orWhere('order_code', $orderId)
            ->orWhere('order_code', '#' . $clean)
            ->orWhere('order_code', $clean)
            ->first();

        if (!$order) {
            return $this->errorResponse('Pesanan tidak ditemukan.', 404);
        }

        if ($order->isExpired()) {
            $order->cancelDueToTimeout();
            return $this->errorResponse('Batas waktu pembayaran (2 jam) telah berakhir. Pesanan Anda otomatis dibatalkan.', 422);
        }

        if (str_contains(strtolower($order->order_status), 'batal')) {
            return $this->errorResponse('Pesanan ini telah dibatalkan dan tidak dapat menerima bukti pembayaran.', 422);
        }

        $validator = Validator::make($request->all(), [
            'receipt' => 'required_without:image|file|mimes:jpeg,png,jpg,pdf,webp|max:3072',
            'image'   => 'required_without:receipt|file|mimes:jpeg,png,jpg,pdf,webp|max:3072',
        ], [
            'receipt.required_without' => 'Bukti transfer wajib diunggah.',
            'image.required_without'   => 'Bukti transfer wajib diunggah.',
            'receipt.mimes'            => 'File harus berformat JPG, PNG, atau PDF.',
            'image.mimes'              => 'File harus berformat JPG, PNG, atau PDF.',
            'receipt.max'              => 'Ukuran file maksimal 3MB.',
            'image.max'                => 'Ukuran file maksimal 3MB.',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi file gagal', 422, $validator->errors());
        }

        $file = $request->file('receipt') ?? $request->file('image');

        // Delete previous receipt if exists
        if ($order->payment_receipt_image && Storage::disk('public')->exists($order->payment_receipt_image)) {
            Storage::disk('public')->delete($order->payment_receipt_image);
        }

        $path = $file->store('receipts', 'public');

        $order->payment_receipt_image = $path;
        // If order was waiting for payment, update status
        if ($order->order_status === 'Menunggu Pembayaran') {
            $order->order_status = 'Diproses';
        }
        $order->save();

        return $this->successResponse([
            'order_id'    => $order->id,
            'order_code'  => $order->order_code,
            'receipt_url' => $order->receipt_url,
            'status'      => $order->order_status,
        ], 'Bukti transfer berhasil diunggah! Pembayaran Anda akan segera diverifikasi oleh tim kami.');
    }

    /**
     * Cancel an order if it has passed the 2-hour payment window.
     */
    public function cancelExpired(string|int $orderId): JsonResponse
    {
        $clean = preg_replace('/[^a-zA-Z0-9\-_~.]/', '', (string) $orderId);

        $order = Order::with('items.product')
            ->where('id', $orderId)
            ->orWhere('order_code', $orderId)
            ->orWhere('order_code', '#' . $clean)
            ->orWhere('order_code', $clean)
            ->first();

        if (!$order) {
            return $this->errorResponse('Pesanan tidak ditemukan.', 404);
        }

        if ($order->isExpired()) {
            $order->cancelDueToTimeout();
            $order->refresh();
        }

        return $this->successResponse($order, 'Status pesanan berhasil diperiksa.');
    }

    /**
     * Admin verifies payment.
     */
    public function verifyPayment(Request $request, string|int $orderId): JsonResponse
    {
        $clean = preg_replace('/[^a-zA-Z0-9\-_~.]/', '', (string) $orderId);

        $order = Order::where('id', $orderId)
            ->orWhere('order_code', $orderId)
            ->orWhere('order_code', '#' . $clean)
            ->orWhere('order_code', $clean)
            ->first();

        if (!$order) {
            return $this->errorResponse('Pesanan tidak ditemukan.', 404);
        }

        $order->payment_status = 'paid';
        $order->order_status = 'Dibayar';
        $order->save();

        app(NotificationService::class)->notifyOrderEvent($order, 'payment_verified');

        return $this->successResponse([
            'order_id'       => $order->id,
            'order_code'     => $order->order_code,
            'payment_status' => $order->payment_status,
            'order_status'   => $order->order_status,
        ], "Pembayaran untuk pesanan '{$order->order_code}' berhasil diverifikasi.");
    }

    /**
     * Get or create Midtrans Snap Token for an Order.
     */
    public function getSnapToken(Request $request, string|int $orderId): JsonResponse
    {
        $clean = preg_replace('/[^a-zA-Z0-9\-_~.]/', '', (string) $orderId);

        $order = Order::where('id', $orderId)
            ->orWhere('order_code', $orderId)
            ->orWhere('order_code', '#' . $clean)
            ->orWhere('order_code', $clean)
            ->first();

        if (!$order) {
            return $this->errorResponse('Pesanan tidak ditemukan.', 404);
        }

        if ($order->isExpired()) {
            $order->cancelDueToTimeout();
            return $this->errorResponse('Pesanan telah dibatalkan karena batas waktu pembayaran berakhir.', 422);
        }

        if ($order->payment_status === 'paid' || $order->order_status === 'Dibayar') {
            return $this->errorResponse('Pesanan ini sudah dibayar.', 400);
        }

        try {
            $midtransService = app(\App\Services\MidtransService::class);
            $snapToken = $midtransService->createSnapToken($order);

            return $this->successResponse([
                'order_id'   => $order->id,
                'order_code' => $order->order_code,
                'snap_token' => $snapToken,
                'client_key' => config('services.midtrans.client_key'),
            ], 'Snap token berhasil diambil.');
        } catch (\Exception $e) {
            return $this->errorResponse('Gagal membuat Snap token: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Find order by ID or order_code (supporting sanitized Midtrans retry IDs).
     */
    public static function findOrder(string|int $query): ?Order
    {
        $raw = (string) $query;
        $clean = preg_replace('/[^a-zA-Z0-9\-_~.]/', '', $raw);

        $order = Order::where('order_code', $raw)
            ->orWhere('order_code', '#' . $clean)
            ->orWhere('order_code', $clean)
            ->orWhere('id', $raw)
            ->first();

        if ($order) {
            return $order;
        }

        $base = preg_replace('/-[0-9]{6,}$/', '', $clean);
        if ($base !== $clean) {
            return Order::where('order_code', $base)
                ->orWhere('order_code', '#' . $base)
                ->first();
        }

        return null;
    }

    /**
     * Change payment method for an existing order (e.g. switch between Online Midtrans and COD).
     */
    public function changePaymentMethod(Request $request, string|int $orderId): JsonResponse
    {
        $order = self::findOrder($orderId);

        if (!$order) {
            return $this->errorResponse('Pesanan tidak ditemukan.', 404);
        }

        if ($order->payment_status === 'paid' || $order->order_status === 'Dibayar') {
            return $this->errorResponse('Pesanan sudah dibayar dan tidak dapat diubah metodenya.', 422);
        }

        if (str_contains(strtolower($order->order_status), 'batal') || $order->isExpired()) {
            return $this->errorResponse('Pesanan telah dibatalkan.', 422);
        }

        $newMethod = $request->input('payment_method');
        if (empty($newMethod)) {
            return $this->errorResponse('Pilih metode pembayaran yang valid.', 422);
        }

        $order->payment_method = $newMethod;

        if (str_contains(strtolower($newMethod), 'cod')) {
            $order->order_status = 'Diproses';
            $order->payment_bank = null;
        } else {
            $order->order_status = 'Menunggu Pembayaran';
            // Generate or reuse Snap token for Midtrans
            try {
                $midtransService = app(\App\Services\MidtransService::class);
                $snapToken = $midtransService->createSnapToken($order);
                $order->snap_token = $snapToken;
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Gagal generate Snap token saat ubah metode: ' . $e->getMessage());
            }
        }

        $order->save();

        return $this->successResponse([
            'order_id'       => $order->id,
            'order_code'     => $order->order_code,
            'payment_method' => $order->payment_method,
            'order_status'   => $order->order_status,
            'snap_token'     => $order->snap_token,
        ], 'Metode pembayaran berhasil diubah.');
    }

    /**
     * Check transaction status directly against Midtrans API (useful for testing on localhost).
     */
    public function checkMidtransStatus(Request $request, string|int $orderId): JsonResponse
    {
        $clean = preg_replace('/[^a-zA-Z0-9\-_~.]/', '', (string) $orderId);

        $order = Order::with('items.product')
            ->where('id', $orderId)
            ->orWhere('order_code', $orderId)
            ->orWhere('order_code', '#' . $clean)
            ->orWhere('order_code', $clean)
            ->first();

        if (!$order) {
            return $this->errorResponse('Pesanan tidak ditemukan.', 404);
        }

        // If already paid
        if ($order->payment_status === 'paid' || $order->order_status === 'Dibayar') {
            return $this->successResponse($order, 'Pesanan sudah berstatus Dibayar.');
        }

        try {
            $midtransService = app(\App\Services\MidtransService::class);
            $queryCode = $request->input('midtrans_order_id') ?? $order->order_code;
            $statusObj = $midtransService->checkTransactionStatus($queryCode, $order->id);

            if ($statusObj) {
                $transactionStatus = $statusObj->transaction_status ?? null;
                $fraudStatus = $statusObj->fraud_status ?? null;
                $paymentType = $statusObj->payment_type ?? null;

                $this->applyMidtransStatusToOrder($order, $transactionStatus, $fraudStatus, $paymentType);
                $order->refresh();
            }

            return $this->successResponse($order, 'Status pembayaran berhasil diperiksa.');
        } catch (\Exception $e) {
            return $this->errorResponse('Gagal memeriksa status ke Midtrans: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Webhook notification handler for Midtrans.
     */
    public function webhook(Request $request): JsonResponse
    {
        $orderCode = $request->input('order_id') ?? $request->input('order_code');

        if (!$orderCode) {
            return $this->errorResponse('order_id wajib disertakan.', 400);
        }

        $clean = preg_replace('/[^a-zA-Z0-9\-_~.]/', '', (string) $orderCode);

        $order = Order::where('order_code', $orderCode)
            ->orWhere('order_code', '#' . $clean)
            ->orWhere('order_code', $clean)
            ->orWhere('id', $orderCode)
            ->first();

        if (!$order) {
            return $this->errorResponse('Pesanan tidak ditemukan.', 404);
        }

        $statusCode = (string) $request->input('status_code');
        $grossAmount = (string) $request->input('gross_amount');
        $signatureKey = (string) $request->input('signature_key');
        $transactionStatus = $request->input('transaction_status') ?? $request->input('status', 'paid');
        $fraudStatus = $request->input('fraud_status');
        $paymentType = $request->input('payment_type') ?? null;

        // Verify signature if provided by Midtrans
        if (!empty($signatureKey)) {
            $midtransService = app(\App\Services\MidtransService::class);
            if (!$midtransService->verifySignature($orderCode, $statusCode, $grossAmount, $signatureKey)) {
                return $this->errorResponse('Invalid signature key.', 403);
            }
        }

        $this->applyMidtransStatusToOrder($order, $transactionStatus, $fraudStatus, $paymentType);

        return $this->successResponse([
            'order_code'     => $order->order_code,
            'payment_status' => $order->payment_status,
            'order_status'   => $order->order_status,
        ], 'Webhook Midtrans berhasil diproses.');
    }

    /**
     * Apply Midtrans transaction status to Order.
     */
    private function applyMidtransStatusToOrder(Order $order, ?string $transactionStatus, ?string $fraudStatus = null, ?string $paymentType = null): void
    {
        if (empty($transactionStatus)) {
            return;
        }

        $previousPaymentStatus = $order->payment_status;
        $previousOrderStatus = $order->order_status;
        $status = strtolower($transactionStatus);

        if ($status === 'capture') {
            if ($fraudStatus === 'challenge') {
                $order->payment_status = 'unpaid';
                $order->order_status = 'Menunggu Pembayaran';
            } elseif ($fraudStatus === 'accept' || empty($fraudStatus)) {
                $order->payment_status = 'paid';
                $order->order_status = 'Dibayar';
            }
        } elseif ($status === 'settlement' || $status === 'paid') {
            $order->payment_status = 'paid';
            $order->order_status = 'Dibayar';
        } elseif ($status === 'pending') {
            $order->payment_status = 'unpaid';
            $order->order_status = 'Menunggu Pembayaran';
        } elseif (in_array($status, ['deny', 'expire', 'cancel'])) {
            if ($order->order_status !== 'Dibatalkan') {
                $order->loadMissing('items.product');
                foreach ($order->items as $item) {
                    if ($item->product) {
                        $item->product->increment('stock', $item->qty);
                    }
                }
            }
            $order->payment_status = 'failed';
            $order->order_status = 'Dibatalkan';
        }

        if ($paymentType) {
            $order->payment_method = 'Midtrans (' . strtoupper($paymentType) . ')';
        }

        $order->save();

        if ($order->payment_status === 'paid' && $previousPaymentStatus !== 'paid') {
            app(NotificationService::class)->notifyOrderEvent($order, 'payment_verified');
        } elseif ($order->order_status !== $previousOrderStatus) {
            app(NotificationService::class)->notifyOrderEvent($order, 'status_updated', [
                'old_status' => $previousOrderStatus,
            ]);
        }
    }
}
