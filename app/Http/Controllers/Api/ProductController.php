<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of products (Public).
     */
    public function index(Request $request): JsonResponse
    {
        $query = Product::with('category');

        // Admin can request inactive products too; public sees only active
        if (!$request->boolean('include_inactive')) {
            $query->active();
        }

        // Search
        if ($request->filled('q') || $request->filled('search')) {
            $term = $request->get('q') ?? $request->get('search');
            $query->search($term);
        }

        // Category filter
        if ($request->filled('category') || $request->filled('category_id')) {
            $cat = $request->get('category') ?? $request->get('category_id');
            $query->byCategory($cat);
        }

        // Price range filter
        if ($request->filled('min_price') || $request->filled('max_price')) {
            $query->priceRange(
                $request->filled('min_price') ? (float) $request->min_price : null,
                $request->filled('max_price') ? (float) $request->max_price : null
            );
        }

        // Stock status filter
        if ($request->filled('stock_status')) {
            $query->stockStatus($request->stock_status);
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_asc':
            case 'termurah':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
            case 'termahal':
                $query->orderBy('price', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'stock_asc':
                $query->orderBy('stock', 'asc');
                break;
            case 'stock_desc':
                $query->orderBy('stock', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        // Check if unpaginated list requested
        if ($request->boolean('all')) {
            $products = $query->get();
            return $this->successResponse($products, 'Seluruh produk sembako.');
        }

        $perPage = (int) $request->get('per_page', 12);
        $products = $query->paginate($perPage);

        return $this->successResponse($products, 'Daftar produk sembako.');
    }

    /**
     * Display the specified product.
     */
    public function show(string|int $idOrSlug): JsonResponse
    {
        $product = Product::with('category')
            ->where('id', $idOrSlug)
            ->orWhere('slug', $idOrSlug)
            ->first();

        if (!$product) {
            return $this->errorResponse('Produk tidak ditemukan.', 404);
        }

        // Get related products in same category
        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return $this->successResponse([
            'product'          => $product,
            'related_products' => $relatedProducts,
        ], 'Detail produk sembako.');
    }

    /**
     * Store a newly created product (Admin).
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'unit'        => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
            'is_active'   => 'nullable|boolean',
        ], [
            'name.required'  => 'Nama produk wajib diisi.',
            'price.required' => 'Harga produk wajib diisi.',
            'stock.required' => 'Stok produk wajib diisi.',
            'image.image'    => 'File harus berupa gambar.',
            'image.max'      => 'Ukuran gambar maksimal 2MB.',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal', 422, $validator->errors());
        }

        // Generate unique slug
        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $counter = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imagePath = $file->store('products', 'public');
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->image_url;
        }

        $product = Product::create([
            'category_id' => $request->category_id ?? null,
            'name'        => $request->name,
            'slug'        => $slug,
            'description' => $request->description ?? null,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'unit'        => $request->unit ?? 'pcs',
            'image'       => $imagePath,
            'is_active'   => $request->has('is_active') ? $request->boolean('is_active') : true,
        ]);

        $product->load('category');

        return $this->successResponse($product, 'Produk berhasil ditambahkan.', 201);
    }

    /**
     * Update the specified product (Admin).
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $product = Product::find($id);

        if (!$product) {
            return $this->errorResponse('Produk tidak ditemukan.', 404);
        }

        $validator = Validator::make($request->all(), [
            'name'        => 'sometimes|required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'price'       => 'sometimes|required|numeric|min:0',
            'stock'       => 'sometimes|required|integer|min:0',
            'unit'        => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
            'is_active'   => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal', 422, $validator->errors());
        }

        if ($request->has('name')) {
            $product->name = $request->name;
            $product->slug = Str::slug($request->name);
        }
        if ($request->has('category_id')) {
            $product->category_id = $request->category_id;
        }
        if ($request->has('price')) {
            $product->price = $request->price;
        }
        if ($request->has('stock')) {
            $product->stock = $request->stock;
        }
        if ($request->has('unit')) {
            $product->unit = $request->unit;
        }
        if ($request->has('description')) {
            $product->description = $request->description;
        }
        if ($request->has('is_active')) {
            $product->is_active = $request->boolean('is_active');
        }

        // Handle Image Upload & cleanup old stored image
        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $product->image = $request->file('image')->store('products', 'public');
        } elseif ($request->filled('image_url')) {
            $product->image = $request->image_url;
        }

        $product->save();
        $product->load('category');

        return $this->successResponse($product, 'Produk berhasil diperbarui.');
    }

    /**
     * Remove the specified product (Admin).
     */
    public function destroy(int $id): JsonResponse
    {
        $product = Product::find($id);

        if (!$product) {
            return $this->errorResponse('Produk tidak ditemukan.', 404);
        }

        // Delete image from storage if local file
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return $this->successResponse(null, 'Produk berhasil dihapus.');
    }

    /**
     * Quick update stock (Admin Stock Management).
     */
    public function updateStock(Request $request, int $id): JsonResponse
    {
        $product = Product::find($id);

        if (!$product) {
            return $this->errorResponse('Produk tidak ditemukan.', 404);
        }

        $validator = Validator::make($request->all(), [
            'stock' => 'required|integer|min:0',
        ], [
            'stock.required' => 'Jumlah stok wajib diisi.',
            'stock.integer'  => 'Stok harus berupa bilangan bulat.',
            'stock.min'      => 'Stok tidak boleh negatif.',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal', 422, $validator->errors());
        }

        $product->stock = (int) $request->stock;
        $product->save();

        return $this->successResponse([
            'id'           => $product->id,
            'name'         => $product->name,
            'stock'        => $product->stock,
            'stock_status' => $product->stock_status,
        ], "Stok produk '{$product->name}' berhasil diperbarui menjadi {$product->stock}.");
    }
}
