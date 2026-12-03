<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Voucher;
use App\Services\NotificationService;
use App\Services\ShippingService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CheckoutController extends Controller
{
    use ApiResponse;

    /**
     * Process checkout with DB::transaction and lockForUpdate stock concurrency control.
     */
    public function checkout(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name'           => 'required|string|max:255',
            'phone'          => 'required|string|max:25',
            'address'        => 'required|string',
            'city'           => 'nullable|string|max:100',
            'postal_code'    => 'nullable|string|max:10',
            'notes'          => 'nullable|string|max:500',
            'payment_method' => 'required|string', // 'Transfer Bank', 'QRIS All Payment', 'COD (Bayar di Tempat)'
            'bank_sub'       => 'nullable|string|max:20', // 'BCA', 'Mandiri', 'BRI', 'BNI'
            'items'          => 'nullable|array',
            'items.*.id'     => 'nullable|integer',
            'items.*.product_id' => 'nullable|integer',
            'items.*.qty'    => 'nullable|integer|min:1',
            'shipping_lat'   => 'nullable|required_with:shipping_lng|numeric|between:-90,90',
            'shipping_lng'   => 'nullable|required_with:shipping_lat|numeric|between:-180,180',
            'shipping_distance_km' => 'nullable|numeric|min:0',
            'shipping_fee'   => 'nullable|numeric|min:0',
            'voucher_code'   => 'nullable|string|max:50',
        ], [
            'name.required'           => 'Nama penerima wajib diisi.',
            'phone.required'          => 'Nomor telepon wajib diisi.',
            'address.required'        => 'Alamat lengkap pengiriman wajib diisi.',
            'payment_method.required' => 'Pilih metode pembayaran terlebih dahulu.',
            'shipping_lat.required_with' => 'Koordinat latitude pengiriman tidak lengkap.',
            'shipping_lng.required_with' => 'Koordinat longitude pengiriman tidak lengkap.',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi data checkout gagal', 422, $validator->errors());
        }

        $user = $request->user() ?? auth('sanctum')->user();

        if (!$user) {
            return $this->errorResponse('Silakan login terlebih dahulu untuk melakukan checkout.', 401);
        }

        $shippingService = app(ShippingService::class);
        $shippingLat = null;
        $shippingLng = null;

        if ($request->filled('shipping_lat') && $request->filled('shipping_lng')) {
            $shippingLat = (float) $request->input('shipping_lat');
            $shippingLng = (float) $request->input('shipping_lng');
            $shippingDistanceKm = $shippingService->distanceFromStoreKm($shippingLat, $shippingLng);
        } elseif ($request->filled('shipping_distance_km')) {
            $shippingDistanceKm = round((float) $request->input('shipping_distance_km'), 2);
        } else {
            $shippingDistanceKm = 0.0;
        }

        if (!$shippingService->isWithinMaxDistance($shippingDistanceKm)) {
            $maxKm = $shippingService->getMaxDistanceKm();
            return $this->errorResponse(
                "Jarak pengiriman ({$shippingDistanceKm} km) melebihi batas maksimal pengantaran lokal ({$maxKm} km).",
                422,
                ['shipping_distance_km' => ["Maksimal jarak pengiriman adalah {$maxKm} km."]]
            );
        }

        $shippingFee = $shippingService->calculateFee($shippingDistanceKm);

        try {
            $order = DB::transaction(function () use ($request, $user, $shippingFee, $shippingDistanceKm, $shippingLat, $shippingLng) {
                // 1. Gather checkout items (either from DB cart or direct request payload)
                $itemsToProcess = [];

                if ($request->has('items') && is_array($request->items) && count($request->items) > 0) {
                    // Direct items from request payload
                    foreach ($request->items as $item) {
                        $pId = $item['product_id'] ?? $item['id'] ?? null;
                        $q = (int) ($item['qty'] ?? 1);
                        if ($pId && $q > 0) {
                            $itemsToProcess[] = ['product_id' => $pId, 'qty' => $q];
                        }
                    }
                } else {
                    // DB Cart
                    $cart = Cart::where('user_id', $user->id)->first();

                    // If user cart is empty, check if guest cart exists with X-Session-Id and transfer
                    if (!$cart || $cart->items()->count() === 0) {
                        $sessionId = $request->header('X-Session-Id') ?? $request->get('session_id') ?? session()->getId();
                        $guestCart = Cart::where('session_id', $sessionId)->first();
                        if ($guestCart && $guestCart->items()->count() > 0) {
                            $cart = Cart::firstOrCreate(['user_id' => $user->id]);
                            foreach ($guestCart->items as $guestItem) {
                                $existing = CartItem::where('cart_id', $cart->id)
                                    ->where('product_id', $guestItem->product_id)
                                    ->first();
                                if ($existing) {
                                    $existing->qty += $guestItem->qty;
                                    $existing->save();
                                } else {
                                    $guestItem->cart_id = $cart->id;
                                    $guestItem->save();
                                }
                            }
                            $guestCart->delete();
                        }
                    }

                    if ($cart) {
                        $cart->load('items');
                        foreach ($cart->items as $cItem) {
                            $itemsToProcess[] = ['product_id' => $cItem->product_id, 'qty' => $cItem->qty];
                        }
                    }
                }

                if (empty($itemsToProcess)) {
                    throw new Exception('Keranjang belanja Anda kosong. Silakan pilih produk sembako terlebih dahulu.', 400);
                }

                // 2. Extract product IDs and lock rows FOR UPDATE to prevent race condition
                $productIds = array_column($itemsToProcess, 'product_id');
                $lockedProducts = Product::whereIn('id', $productIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                // 3. Verify stock availability and calculate subtotal
                $subtotal = 0;
                $orderItemsData = [];

                foreach ($itemsToProcess as $entry) {
                    $pid = $entry['product_id'];
                    $qty = $entry['qty'];

                    if (!isset($lockedProducts[$pid])) {
                        throw new Exception("Produk dengan ID #{$pid} tidak ditemukan di database.", 404);
                    }

                    /** @var Product $product */
                    $product = $lockedProducts[$pid];

                    if (!$product->is_active) {
                        throw new Exception("Produk '{$product->name}' sedang tidak tersedia.", 422);
                    }

                    if ($product->stock < $qty) {
                        throw new Exception("Stok produk '{$product->name}' tidak mencukupi. Sisa stok: {$product->stock}, permintaan: {$qty}.", 422);
                    }

                    // Decrement stock
                    $product->decrement('stock', $qty);

                    $itemSubtotal = $product->price * $qty;
                    $subtotal += $itemSubtotal;

                    $orderItemsData[] = [
                        'product_id'   => $product->id,
                        'product_name' => $product->name,
                        'price'        => $product->price,
                        'qty'          => $qty,
                        'subtotal'     => $itemSubtotal,
                        'created_at'   => now(),
                        'updated_at'   => now(),
                    ];
                }

                // Calculate voucher discount if provided
                $discountAmount = 0;
                $appliedVoucherCode = null;

                if ($request->filled('voucher_code')) {
                    $voucher = Voucher::where('code', strtoupper(trim($request->voucher_code)))->first();
                    if ($voucher) {
                        $vCheck = $voucher->validateForSubtotal($subtotal);
                        if ($vCheck['valid']) {
                            $discountAmount = $voucher->calculateDiscount($subtotal);
                            $appliedVoucherCode = $voucher->code;
                        }
                    }
                }

                $grandTotal = max(0, $subtotal - $discountAmount + $shippingFee);

                // 4. Generate unique order code & tracking resi
                $todayDateStr = date('Ymd');
                $randomSuffix = str_pad((string) random_int(100, 999), 3, '0', STR_PAD_LEFT);
                $orderCode = "SBK-{$todayDateStr}-{$randomSuffix}";

                // Ensure unique order_code
                while (Order::where('order_code', $orderCode)->orWhere('order_code', '#' . $orderCode)->exists()) {
                    $randomSuffix = str_pad((string) random_int(100, 999), 3, '0', STR_PAD_LEFT);
                    $orderCode = "SBK-{$todayDateStr}-{$randomSuffix}";
                }

                $trackingResi = "SBKX{$todayDateStr}{$randomSuffix}ID";

                // Determine initial status based on payment method
                $paymentMethod = $request->payment_method;
                $paymentBank = $request->bank_sub ?? ($paymentMethod === 'Transfer Bank' ? 'BCA' : null);

                $initialOrderStatus = 'Menunggu Pembayaran';
                $initialPaymentStatus = 'unpaid';

                if (str_contains(strtolower($paymentMethod), 'cod')) {
                    $initialOrderStatus = 'Diproses';
                    $initialPaymentStatus = 'unpaid';
                }

                // 5. Create Order
                $order = Order::create([
                    'user_id'              => $user ? $user->id : null,
                    'order_code'           => $orderCode,
                    'customer_name'        => $request->name,
                    'customer_phone'       => $request->phone,
                    'shipping_address'     => $request->address,
                    'shipping_city'        => $request->city ?? 'Malang',
                    'shipping_postal_code' => $request->postal_code ?? '',
                    'notes'                => $request->notes ?? '',
                    'subtotal'             => $subtotal,
                    'shipping_fee'         => $shippingFee,
                    'shipping_distance_km' => $shippingDistanceKm,
                    'shipping_lat'         => $shippingLat,
                    'shipping_lng'         => $shippingLng,
                    'discount_amount'      => $discountAmount,
                    'voucher_code'         => $appliedVoucherCode,
                    'grand_total'          => $grandTotal,
                    'payment_method'       => $paymentMethod,
                    'payment_bank'         => $paymentBank,
                    'payment_status'       => $initialPaymentStatus,
                    'order_status'         => $initialOrderStatus,
                    'tracking_number'      => $trackingResi,
                    'courier_service'      => 'SembakoExpress Instant',
                    'courier_name'         => 'Budi Santoso',
                    'courier_phone'        => '081298452211',
                    'courier_vehicle'      => 'Honda Vario 125 (B 4821 SKA)',
                    'estimated_delivery'   => 'Hari ini, sebelum 17:00 WIB',
                ]);

                // 6. Create Order Items
                foreach ($orderItemsData as $itemData) {
                    $itemData['order_id'] = $order->id;
                    OrderItem::create($itemData);
                }

                // 7. Clear the cart if DB cart was used
                if ($user && $user->cart) {
                    $user->cart->items()->delete();
                } else {
                    $sessionId = $request->header('X-Session-Id') ?? $request->get('session_id') ?? session()->getId();
                    $cart = Cart::where('session_id', $sessionId)->first();
                    if ($cart) {
                        $cart->items()->delete();
                    }
                }

                return $order;
            });

            // Generate Midtrans Snap Token if online payment
            if (!str_contains(strtolower($order->payment_method), 'cod')) {
                try {
                    $midtransService = app(\App\Services\MidtransService::class);
                    $snapToken = $midtransService->createSnapToken($order);
                    $order->snap_token = $snapToken;
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning('Midtrans Snap Token generation error: ' . $e->getMessage());
                }
            }

            // Add payment instructions to response data
            $responseData = $order->toArray();
            $responseData['snap_token'] = $order->snap_token;
            $responseData['client_key'] = config('services.midtrans.client_key');

            // Bank VA Virtual details
            $bankVaNumbers = [
                'BCA'     => '88012 0812 9845 2211',
                'Mandiri' => '89608 0812 9845 2211',
                'BRI'     => '12800 0812 9845 2211',
                'BNI'     => '82770 0812 9845 2211',
            ];

            $selectedBank = $order->payment_bank ?? 'BCA';
            $responseData['va_number'] = $bankVaNumbers[$selectedBank] ?? $bankVaNumbers['BCA'];
            $responseData['qris_image'] = asset('images/qris.png');

            app(NotificationService::class)->notifyOrderEvent($order, 'checkout');

            return $this->successResponse($responseData, 'Pesanan Anda berhasil dibuat!', 201);

        } catch (Exception $e) {
            $code = $e->getCode();
            if ($code < 400 || $code > 500) {
                $code = 400;
            }
            return $this->errorResponse($e->getMessage(), $code);
        }
    }
}
