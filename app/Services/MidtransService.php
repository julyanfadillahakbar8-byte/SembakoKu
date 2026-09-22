<?php

namespace App\Services;

use App\Models\Order;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    /**
     * Configure Midtrans settings from config/services.php
     */
    public static function init(): void
    {
        Config::$serverKey = (string) config('services.midtrans.server_key');
        Config::$clientKey = (string) config('services.midtrans.client_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production', false);
        Config::$isSanitized = (bool) config('services.midtrans.is_sanitized', true);
        Config::$is3ds = (bool) config('services.midtrans.is_3ds', true);
    }

    /**
     * Ensure order_id only contains alphanumeric characters, and - _ ~ .
     * Strips disallowed characters like '#' which cause Midtrans 400 validation error.
     */
    public static function formatMidtransOrderId(string $orderCode): string
    {
        $clean = preg_replace('/[^a-zA-Z0-9\-_~.]/', '', $orderCode);
        return !empty($clean) ? $clean : 'ORDER-' . time();
    }

    /**
     * Generate or return existing Midtrans Snap Token for an Order.
     *
     * @throws Exception
     */
    public function createSnapToken(Order $order): string
    {
        // If snap token already exists and order still waiting for payment, reuse it
        if (!empty($order->snap_token) && $order->order_status === 'Menunggu Pembayaran') {
            return $order->snap_token;
        }

        self::init();

        if (empty(Config::$serverKey)) {
            throw new Exception('Midtrans Server Key belum dikonfigurasi di file .env.');
        }

        $grossAmount = (int) round($order->grand_total);
        if ($grossAmount <= 0) {
            throw new Exception('Total pembayaran tidak valid.');
        }

        $midtransOrderId = self::formatMidtransOrderId($order->order_code);

        // Prepare item details
        $itemDetails = [];
        $order->loadMissing('items');

        $idx = 1;
        foreach ($order->items as $item) {
            $itemId = preg_replace('/[^a-zA-Z0-9\-_~.]/', '', (string) ($item->product_id ?? $item->id)) ?: 'ITEM-' . $idx;
            $itemName = mb_substr(preg_replace('/[^a-zA-Z0-9\s\-_.,()]/', '', (string) $item->product_name), 0, 50) ?: 'Produk Sembako';

            $itemDetails[] = [
                'id'       => $itemId,
                'price'    => (int) round($item->price),
                'quantity' => (int) $item->qty,
                'name'     => $itemName,
            ];
            $idx++;
        }

        // Shipping fee as item
        if ((float) $order->shipping_fee > 0) {
            $itemDetails[] = [
                'id'       => 'SHIPPING-FEE',
                'price'    => (int) round($order->shipping_fee),
                'quantity' => 1,
                'name'     => 'Ongkos Kirim (' . ($order->courier_service ?? 'SembakoExpress') . ')',
            ];
        }

        // Reconcile items total with gross amount to prevent Midtrans validation error
        $itemsSum = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $itemDetails));
        if ($itemsSum !== $grossAmount) {
            $itemDetails = [
                [
                    'id'       => $midtransOrderId,
                    'price'    => $grossAmount,
                    'quantity' => 1,
                    'name'     => 'Belanja di SembakoKu ' . $midtransOrderId,
                ]
            ];
        }

        // Customer details
        $customerEmail = $order->user?->email;
        if (empty($customerEmail)) {
            // Fallback safe dummy email for guest checkout
            $phoneClean = preg_replace('/[^0-9]/', '', $order->customer_phone);
            $customerEmail = 'cust.' . ($phoneClean ?: 'user') . '@sembakoku.id';
        }

        $customerDetails = [
            'first_name'       => $order->customer_name,
            'phone'            => $order->customer_phone,
            'email'            => $customerEmail,
            'billing_address'  => [
                'first_name'   => $order->customer_name,
                'phone'        => $order->customer_phone,
                'address'      => $order->shipping_address,
                'city'         => $order->shipping_city ?? 'Jakarta',
                'postal_code'  => $order->shipping_postal_code ?? '12345',
            ],
            'shipping_address' => [
                'first_name'   => $order->customer_name,
                'phone'        => $order->customer_phone,
                'address'      => $order->shipping_address,
                'city'         => $order->shipping_city ?? 'Jakarta',
                'postal_code'  => $order->shipping_postal_code ?? '12345',
            ],
        ];

        // Specific payment methods preference if user selected a specific one
        $enabledPayments = [];
        $paymentMethod = strtolower($order->payment_method ?? '');
        $paymentBank = strtolower($order->payment_bank ?? '');

        if (str_contains($paymentMethod, 'bank') || str_contains($paymentMethod, 'va')) {
            if ($paymentBank === 'bca') {
                $enabledPayments = ['bca_va', 'other_va', 'echannel'];
            } elseif ($paymentBank === 'mandiri') {
                $enabledPayments = ['echannel', 'bca_va', 'other_va'];
            } elseif ($paymentBank === 'bri') {
                $enabledPayments = ['bri_va', 'other_va'];
            } elseif ($paymentBank === 'bni') {
                $enabledPayments = ['bni_va', 'other_va'];
            } else {
                $enabledPayments = ['bca_va', 'bni_va', 'bri_va', 'echannel', 'permata_va', 'other_va'];
            }
        } elseif (str_contains($paymentMethod, 'qris')) {
            $enabledPayments = ['gopay', 'shopeepay', 'qris', 'other_qris'];
        }

        $params = [
            'transaction_details' => [
                'order_id'     => $midtransOrderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details'    => $customerDetails,
            'item_details'        => $itemDetails,
        ];

        if (!empty($enabledPayments)) {
            $params['enabled_payments'] = $enabledPayments;
        }

        try {
            $snapToken = Snap::getSnapToken($params);
            \Illuminate\Support\Facades\Cache::put("midtrans_order_id_{$order->id}", $midtransOrderId, now()->addDays(7));
        } catch (Exception $e) {
            // If Midtrans says order_id has already been taken, retry with a unique timestamp suffix
            if (str_contains(strtolower($e->getMessage()), 'already been taken') || str_contains(strtolower($e->getMessage()), 'already taken')) {
                $retryOrderId = $midtransOrderId . '-' . time();
                $params['transaction_details']['order_id'] = $retryOrderId;
                if (!empty($params['item_details']) && count($params['item_details']) === 1 && $params['item_details'][0]['id'] === $midtransOrderId) {
                    $params['item_details'][0]['id'] = $retryOrderId;
                }
                $snapToken = Snap::getSnapToken($params);
                $midtransOrderId = $retryOrderId;
                \Illuminate\Support\Facades\Cache::put("midtrans_order_id_{$order->id}", $retryOrderId, now()->addDays(7));
            } else {
                Log::error('Gagal generate Snap Token Midtrans: ' . $e->getMessage(), [
                    'order_code'        => $order->order_code,
                    'midtrans_order_id' => $midtransOrderId,
                    'params'            => $params,
                ]);
                throw $e;
            }
        }

        try {
            if (Schema::hasColumn('orders', 'snap_token')) {
                $order->snap_token = $snapToken;
                $order->save();
            }
        } catch (\Throwable $dbEx) {
            Log::info('Kolom snap_token belum ada di database atau koneksi tertunda: ' . $dbEx->getMessage());
        }

        return $snapToken;
    }

    /**
     * Query Midtrans API directly for the latest transaction status.
     * Useful for local development or when webhook hasn't fired yet.
     */
    public function checkTransactionStatus(string $orderCode, ?int $orderId = null): ?object
    {
        self::init();

        $midtransOrderId = self::formatMidtransOrderId($orderCode);

        // Check if there's a cached retry ID
        if ($orderId) {
            $cachedId = \Illuminate\Support\Facades\Cache::get("midtrans_order_id_{$orderId}");
            if ($cachedId) {
                $midtransOrderId = $cachedId;
            }
        }

        try {
            $status = Transaction::status($midtransOrderId);
            return is_object($status) ? $status : (object) $status;
        } catch (Exception $e) {
            // If checking with retry ID failed, try the base order_id
            $baseId = preg_replace('/-[0-9]{6,}$/', '', $midtransOrderId);
            if ($baseId !== $midtransOrderId) {
                try {
                    $status = Transaction::status($baseId);
                    return is_object($status) ? $status : (object) $status;
                } catch (Exception $ignored) {}
            }

            Log::warning('Midtrans Transaction::status query failed for ' . $midtransOrderId . ': ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Verify Midtrans webhook notification signature.
     * signature_key = SHA512(order_id + status_code + gross_amount + ServerKey)
     */
    public function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        $serverKey = (string) config('services.midtrans.server_key');
        $expectedSignature1 = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        $cleanOrderId = self::formatMidtransOrderId($orderId);
        $expectedSignature2 = hash('sha512', $cleanOrderId . $statusCode . $grossAmount . $serverKey);

        $baseOrderId = preg_replace('/-[0-9]{6,}$/', '', $cleanOrderId);
        $expectedSignature3 = hash('sha512', $baseOrderId . $statusCode . $grossAmount . $serverKey);

        return hash_equals($expectedSignature1, $signatureKey) || 
               hash_equals($expectedSignature2, $signatureKey) || 
               hash_equals($expectedSignature3, $signatureKey);
    }
}
