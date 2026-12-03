<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Review;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    use ApiResponse;

    /**
     * Customer / Storefront submits a review for an order.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exists:orders,id',
            'rating'   => 'required|integer|between:1,5',
            'comment'  => 'required|string|min:5|max:1000',
            'tags'     => 'nullable',
            'photo'    => 'nullable|file|mimes:jpeg,png,jpg,webp|max:5120',
            'video'    => 'nullable|file|mimes:mp4,webm,ogg,quicktime|max:30720',
        ], [
            'order_id.required' => 'ID pesanan wajib disertakan.',
            'order_id.exists'   => 'Pesanan tidak ditemukan.',
            'rating.required'   => 'Silakan berikan rating bintang 1 hingga 5.',
            'rating.between'    => 'Rating harus bernilai antara 1 dan 5 bintang.',
            'comment.required'  => 'Ulasan wajib diisi minimal 5 karakter.',
            'comment.min'       => 'Ulasan terlalu pendek (minimal 5 karakter).',
            'comment.max'       => 'Ulasan maksimal 1000 karakter.',
            'photo.mimes'       => 'Foto harus berformat JPG, PNG, atau WebP.',
            'photo.max'         => 'Ukuran foto maksimal 5MB.',
            'video.mimes'       => 'Video harus berformat MP4, WebM, atau MOV.',
            'video.max'         => 'Ukuran video maksimal 30MB.',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi ulasan gagal.', 422, $validator->errors());
        }

        $order = Order::with('items')->find($request->input('order_id'));
        if (!$order) {
            return $this->errorResponse('Pesanan tidak ditemukan.', 404);
        }

        // Check if this order already has a review
        $existingReview = Review::where('order_id', $order->id)->first();
        if ($existingReview) {
            return $this->errorResponse('Pesanan ini sudah pernah Anda beri ulasan.', 422);
        }

        // Determine user and customer name
        $user = $request->user() ?? auth('sanctum')->user();
        $userId = $user ? $user->id : $order->user_id;
        $customerName = $user ? $user->name : ($order->customer_name ?? 'Pelanggan SembakoKu');

        // Target product (first item from order)
        $productId = $order->items->first()?->product_id;

        // Parse tags if provided
        $tags = $request->input('tags');
        if (is_string($tags)) {
            $decoded = json_decode($tags, true);
            $tags = is_array($decoded) ? $decoded : array_filter(array_map('trim', explode(',', $tags)));
        }

        // Handle Photo Upload
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('reviews/photos', 'public');
        }

        // Handle Video Upload
        $videoPath = null;
        if ($request->hasFile('video')) {
            $videoPath = $request->file('video')->store('reviews/videos', 'public');
        }

        $review = Review::create([
            'order_id'      => $order->id,
            'user_id'       => $userId,
            'product_id'    => $productId,
            'customer_name' => $customerName,
            'rating'        => (int) $request->input('rating'),
            'comment'       => trim($request->input('comment')),
            'tags'          => $tags,
            'photo_path'    => $photoPath,
            'video_path'    => $videoPath,
            'status'        => 'published',
        ]);

        return $this->successResponse($review, 'Terima kasih! Ulasan Anda berhasil dikirim.', 201);
    }

    /**
     * Public list of reviews.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Review::with(['product', 'order.items.product', 'user'])
            ->where('status', 'published')
            ->latest();

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->input('product_id'));
        }

        if ($request->filled('rating') && $request->input('rating') !== 'all') {
            $query->where('rating', (int) $request->input('rating'));
        }

        $reviews = $query->paginate($request->input('per_page', 15));

        return $this->successResponse($reviews, 'Daftar ulasan produk.');
    }

    /**
     * Admin list of reviews with search and rating filter.
     */
    public function adminIndex(Request $request): JsonResponse
    {
        $query = Review::with(['product', 'order.items.product'])
            ->latest();

        if ($request->filled('search')) {
            $s = trim($request->input('search'));
            $query->where(function ($q) use ($s) {
                $q->where('customer_name', 'like', "%{$s}%")
                  ->orWhere('comment', 'like', "%{$s}%")
                  ->orWhereHas('order', function ($oq) use ($s) {
                      $oq->where('order_code', 'like', "%{$s}%");
                  })
                  ->orWhereHas('product', function ($pq) use ($s) {
                      $pq->where('name', 'like', "%{$s}%");
                  });
            });
        }

        if ($request->filled('rating') && $request->input('rating') !== 'all') {
            $r = (int) $request->input('rating');
            if ($r <= 3) {
                $query->where('rating', '<=', 3);
            } else {
                $query->where('rating', $r);
            }
        }

        if ($request->filled('status') && $request->input('status') !== 'all') {
            $st = $request->input('status');
            if ($st === 'replied') {
                $query->whereNotNull('admin_reply')->where('admin_reply', '!=', '');
            } elseif ($st === 'pending') {
                $query->where(function ($sq) {
                    $sq->whereNull('admin_reply')->orWhere('admin_reply', '');
                });
            }
        }

        $reviews = $query->paginate($request->input('per_page', 20));

        return $this->successResponse($reviews, 'Daftar ulasan untuk admin.');
    }

    /**
     * Admin replies to a customer review.
     */
    public function reply(Request $request, int $id): JsonResponse
    {
        $review = Review::find($id);
        if (!$review) {
            return $this->errorResponse('Ulasan tidak ditemukan.', 404);
        }

        $validator = Validator::make($request->all(), [
            'admin_reply' => 'required|string|max:1000',
        ], [
            'admin_reply.required' => 'Teks balasan ulasan tidak boleh kosong.',
            'admin_reply.max'      => 'Teks balasan maksimal 1000 karakter.',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal.', 422, $validator->errors());
        }

        $review->admin_reply = trim($request->input('admin_reply'));
        $review->admin_reply_at = now();
        $review->save();

        return $this->successResponse($review, 'Balasan ulasan berhasil disimpan.');
    }

    /**
     * Admin deletes a review.
     */
    public function destroy(int $id): JsonResponse
    {
        $review = Review::find($id);
        if (!$review) {
            return $this->errorResponse('Ulasan tidak ditemukan.', 404);
        }

        if ($review->photo_path) {
            Storage::disk('public')->delete($review->photo_path);
        }

        if ($review->video_path) {
            Storage::disk('public')->delete($review->video_path);
        }

        $review->delete();

        return $this->successResponse(null, 'Ulasan berhasil dihapus.');
    }
}
