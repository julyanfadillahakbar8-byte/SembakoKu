<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Voucher;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VoucherController extends Controller
{
    use ApiResponse;

    /**
     * Get active vouchers list.
     */
    public function index(): JsonResponse
    {
        $vouchers = Voucher::where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->orderBy('min_spend', 'asc')
            ->get();

        return $this->successResponse($vouchers, 'Daftar voucher promo aktif berhasil dimuat.');
    }

    /**
     * Apply and validate promo voucher code.
     */
    public function apply(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'code'     => 'required|string|max:50',
            'subtotal' => 'nullable|numeric|min:0',
        ], [
            'code.required' => 'Masukkan kode promo terlebih dahulu.',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi kode promo gagal', 422, $validator->errors());
        }

        $code = strtoupper(trim($request->code));
        $voucher = Voucher::where('code', $code)->first();

        if (!$voucher) {
            return $this->errorResponse("Kode promo '{$code}' tidak valid atau tidak ditemukan.", 404);
        }

        // Determine subtotal from request or user cart
        $subtotal = 0;
        if ($request->filled('subtotal') && (float) $request->subtotal > 0) {
            $subtotal = (float) $request->subtotal;
        } else {
            $user = $request->user() ?? auth('sanctum')->user();
            if ($user) {
                $cart = Cart::where('user_id', $user->id)->with('items.product')->first();
                if ($cart) {
                    foreach ($cart->items as $item) {
                        $price = $item->product ? (float) $item->product->price : 0;
                        $subtotal += $price * $item->qty;
                    }
                }
            } else {
                $sessionId = $request->header('X-Session-Id') ?? session()->getId();
                $cart = Cart::where('session_id', $sessionId)->with('items.product')->first();
                if ($cart) {
                    foreach ($cart->items as $item) {
                        $price = $item->product ? (float) $item->product->price : 0;
                        $subtotal += $price * $item->qty;
                    }
                }
            }
        }

        if ($subtotal <= 0) {
            return $this->errorResponse('Keranjang belanja masih kosong untuk menggunakan promo.', 400);
        }

        // Validate voucher against subtotal
        $validation = $voucher->validateForSubtotal($subtotal);
        if (!$validation['valid']) {
            return $this->errorResponse($validation['message'], 422);
        }

        $discount = $voucher->calculateDiscount($subtotal);

        return $this->successResponse([
            'code'            => $voucher->code,
            'name'            => $voucher->name,
            'discount_type'   => $voucher->discount_type,
            'discount_value'  => $voucher->discount_value,
            'discount_amount' => $discount,
            'min_spend'       => $voucher->min_spend,
            'max_discount'    => $voucher->max_discount,
            'subtotal'        => $subtotal,
            'final_subtotal'  => max(0, $subtotal - $discount),
        ], $validation['message']);
    }
}
