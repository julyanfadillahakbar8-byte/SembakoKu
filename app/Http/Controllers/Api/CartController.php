<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    use ApiResponse;

    /**
     * Get or create active cart for user or session.
     */
    protected function getOrCreateCart(Request $request): Cart
    {
        $user = $request->user() ?? auth('sanctum')->user();

        if ($user) {
            return Cart::firstOrCreate(['user_id' => $user->id]);
        }

        $sessionId = $request->header('X-Session-Id') ?? $request->get('session_id') ?? session()->getId();
        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }

    /**
     * Format cart response to be fully compatible with frontend expectations.
     */
    protected function formatCartResponse(Cart $cart): array
    {
        $cart->load(['items.product.category']);

        $baseRate = (int) config('shipping.rate_per_block', 14000);
        $blockKm = (float) config('shipping.block_size_km', 2);
        $subtotal = 0;
        $items = [];

        foreach ($cart->items as $item) {
            $product = $item->product;
            if (!$product) continue;

            $itemSubtotal = $product->price * $item->qty;
            $subtotal += $itemSubtotal;

            $items[] = [
                'id'                 => $item->id,
                'product_id'         => $product->id,
                'name'               => $product->name,
                'nama'               => $product->name,
                'category'           => $product->category_name,
                'kategori'           => $product->category_name,
                'price'              => (float) $product->price,
                'harga'              => (float) $product->price,
                'formatted_price'    => $product->formatted_price,
                'qty'                => (int) $item->qty,
                'stock'              => (int) $product->stock,
                'unit'               => $product->unit,
                'image'              => $product->image_url,
                'gambar'             => $product->image_url,
                'subtotal'           => (float) $itemSubtotal,
                'formatted_subtotal' => 'Rp' . number_format($itemSubtotal, 0, ',', '.'),
            ];
        }

        $total = $subtotal;

        return [
            'cart_id'            => $cart->id,
            'items'              => $items,
            'items_count'        => count($items),
            'total_qty'          => (int) array_sum(array_column($items, 'qty')),
            'subtotal'           => (float) $subtotal,
            'shipping'           => null,
            'shipping_fee'       => null,
            'shipping_base_rate' => $baseRate,
            'shipping_note'      => 'Dihitung sesuai jarak saat checkout (mulai Rp' . number_format($baseRate, 0, ',', '.') . ' / ' . $blockKm . ' km)',
            'total'              => (float) $total,
            'grand_total'        => (float) $total,
            'formatted_subtotal' => 'Rp' . number_format($subtotal, 0, ',', '.'),
            'formatted_shipping' => 'Dihitung saat checkout',
            'formatted_total'    => 'Rp' . number_format($total, 0, ',', '.'),
        ];
    }

    /**
     * Display the contents of the cart.
     */
    public function index(Request $request): JsonResponse
    {
        $cart = $this->getOrCreateCart($request);
        return $this->successResponse($this->formatCartResponse($cart), 'Data keranjang belanja.');
    }

    /**
     * Add an item to the cart.
     */
    public function add(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'qty'        => 'nullable|integer|min:1',
        ], [
            'product_id.required' => 'ID produk wajib diisi.',
            'product_id.exists'   => 'Produk tidak ditemukan.',
            'qty.min'             => 'Jumlah minimal 1.',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal', 422, $validator->errors());
        }

        $qty = (int) $request->get('qty', 1);
        $product = Product::findOrFail($request->product_id);

        if (!$product->is_active) {
            return $this->errorResponse("Produk '{$product->name}' sedang tidak aktif.", 400);
        }

        $cart = $this->getOrCreateCart($request);
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        $existingQty = $cartItem ? $cartItem->qty : 0;
        $targetQty = $existingQty + $qty;

        // Check stock availability
        if ($targetQty > $product->stock) {
            return $this->errorResponse(
                "Stok '{$product->name}' tidak mencukupi. Sisa stok: {$product->stock}.",
                422,
                ['stock' => $product->stock]
            );
        }

        if ($cartItem) {
            $cartItem->qty = $targetQty;
            $cartItem->save();
        } else {
            $cartItem = CartItem::create([
                'cart_id'    => $cart->id,
                'product_id' => $product->id,
                'qty'        => $qty,
            ]);
        }

        return $this->successResponse($this->formatCartResponse($cart), "'{$product->name}' berhasil ditambahkan ke keranjang.");
    }

    /**
     * Update quantity of a cart item.
     */
    public function update(Request $request, int $itemId): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'qty' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal', 422, $validator->errors());
        }

        $cart = $this->getOrCreateCart($request);
        $cartItem = CartItem::where('cart_id', $cart->id)->where('id', $itemId)->first();

        if (!$cartItem) {
            return $this->errorResponse('Item keranjang tidak ditemukan.', 404);
        }

        $qty = (int) $request->qty;

        if ($qty <= 0) {
            $cartItem->delete();
            return $this->successResponse($this->formatCartResponse($cart), 'Item berhasil dihapus dari keranjang.');
        }

        // Check product stock
        $product = $cartItem->product;
        if ($qty > $product->stock) {
            return $this->errorResponse(
                "Stok '{$product->name}' tidak mencukupi. Sisa stok: {$product->stock}.",
                422,
                ['stock' => $product->stock]
            );
        }

        $cartItem->qty = $qty;
        $cartItem->save();

        return $this->successResponse($this->formatCartResponse($cart), 'Jumlah produk di keranjang berhasil diperbarui.');
    }

    /**
     * Remove an item from the cart.
     */
    public function remove(Request $request, int $itemId): JsonResponse
    {
        $cart = $this->getOrCreateCart($request);
        $cartItem = CartItem::where('cart_id', $cart->id)->where('id', $itemId)->first();

        if (!$cartItem) {
            return $this->errorResponse('Item keranjang tidak ditemukan.', 404);
        }

        $cartItem->delete();

        return $this->successResponse($this->formatCartResponse($cart), 'Item berhasil dihapus dari keranjang.');
    }

    /**
     * Clear all items in the cart.
     */
    public function clear(Request $request): JsonResponse
    {
        $cart = $this->getOrCreateCart($request);
        $cart->items()->delete();

        return $this->successResponse($this->formatCartResponse($cart), 'Keranjang belanja berhasil dikosongkan.');
    }
}
