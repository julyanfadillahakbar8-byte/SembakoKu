<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of categories.
     */
    public function index(): JsonResponse
    {
        $categories = Category::withCount('products')->get();

        return $this->successResponse($categories, 'Daftar kategori sembako.');
    }

    /**
     * Display the specified category with its active products.
     */
    public function show(string|int $idOrSlug): JsonResponse
    {
        $category = Category::where('id', $idOrSlug)
            ->orWhere('slug', $idOrSlug)
            ->with(['products' => function ($q) {
                $q->active();
            }])
            ->first();

        if (!$category) {
            return $this->errorResponse('Kategori tidak ditemukan.', 404);
        }

        return $this->successResponse($category, 'Detail kategori.');
    }

    /**
     * Store a newly created category (Admin only).
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255|unique:categories,name',
            'slug'        => 'nullable|string|max:255|unique:categories,slug',
            'icon'        => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique'   => 'Kategori dengan nama ini sudah ada.',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal', 422, $validator->errors());
        }

        $slug = $request->filled('slug')
            ? Str::slug($request->slug)
            : Str::slug($request->name);

        // Ensure unique slug
        $originalSlug = $slug;
        $counter = 1;
        while (Category::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }

        $category = Category::create([
            'name'        => $request->name,
            'slug'        => $slug,
            'icon'        => $request->icon ?? null,
            'description' => $request->description ?? null,
        ]);

        return $this->successResponse($category, 'Kategori berhasil ditambahkan.', 201);
    }

    /**
     * Update the specified category (Admin only).
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $category = Category::find($id);

        if (!$category) {
            return $this->errorResponse('Kategori tidak ditemukan.', 404);
        }

        $validator = Validator::make($request->all(), [
            'name'        => 'sometimes|required|string|max:255|unique:categories,name,' . $id,
            'slug'        => 'nullable|string|max:255|unique:categories,slug,' . $id,
            'icon'        => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal', 422, $validator->errors());
        }

        if ($request->has('name')) {
            $category->name = $request->name;
            if (!$request->filled('slug')) {
                $category->slug = Str::slug($request->name);
            }
        }
        if ($request->filled('slug')) {
            $category->slug = Str::slug($request->slug);
        }
        if ($request->has('icon')) {
            $category->icon = $request->icon;
        }
        if ($request->has('description')) {
            $category->description = $request->description;
        }

        $category->save();

        return $this->successResponse($category, 'Kategori berhasil diperbarui.');
    }

    /**
     * Remove the specified category (Admin only).
     */
    public function destroy(int $id): JsonResponse
    {
        $category = Category::find($id);

        if (!$category) {
            return $this->errorResponse('Kategori tidak ditemukan.', 404);
        }

        $category->delete();

        return $this->successResponse(null, 'Kategori berhasil dihapus.');
    }
}
