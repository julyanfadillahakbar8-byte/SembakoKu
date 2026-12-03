<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WishlistController extends Controller
{
    use ApiResponse;

    /**
     * Display customer's wishlisted products.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user() ?? auth('sanctum')->user();

        if (!$user) {
            return $this->errorResponse('Silakan login terlebih dahulu untuk melihat wishlist.', 401);
        }

        $wishlists = Wishlist::with(['product.category'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate($request->get('per_page', 12));

        return $this->successResponse($wishlists, 'Daftar produk favorit Anda.');
    }

    /**
     * Get list of wishlisted product IDs for active user.
     */
    public function ids(Request $request): JsonResponse
    {
        $user = $request->user() ?? auth('sanctum')->user();

        if (!$user) {
            return $this->successResponse([], 'Daftar ID produk favorit kosong.');
        }

        $productIds = Wishlist::where('user_id', $user->id)
            ->pluck('product_id')
            ->toArray();

        return $this->successResponse($productIds, 'Daftar ID produk favorit.');
    }

    /**
     * Toggle product in wishlist (add or remove).
     */
    public function toggle(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required',
        ], [
            'product_id.required' => 'ID produk wajib disertakan.',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal', 422, $validator->errors());
        }

        $user = $request->user() ?? auth('sanctum')->user();

        if (!$user) {
            return $this->errorResponse('Silakan login terlebih dahulu untuk menyimpan ke favorit.', 401);
        }
        $productId = $request->product_id;

        // Find product by id or slug
        $product = Product::where('id', $productId)
            ->orWhere('slug', $productId)
            ->first();

        if (!$product) {
            return $this->errorResponse('Produk tidak ditemukan.', 404);
        }

        $existing = Wishlist::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return $this->successResponse([
                'product_id'  => $product->id,
                'is_favorite' => false,
            ], "'{$product->name}' dihapus dari daftar favorit.");
        }

        $wishlist = Wishlist::create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
        ]);

        return $this->successResponse([
            'product_id'  => $product->id,
            'is_favorite' => true,
        ], "'{$product->name}' berhasil ditambahkan ke daftar favorit!");
    }
}
