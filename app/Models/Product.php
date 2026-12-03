<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'name_en',
        'slug',
        'description',
        'description_en',
        'price',
        'stock',
        'unit',
        'image',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'nama',
        'harga',
        'stok',
        'satuan',
        'gambar',
        'image_url',
        'formatted_price',
        'stock_status',
        'category_name',
    ];

    /**
     * Relationship to Category
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relationship to Order Items
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Relationship to Cart Items
     */
    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    /* =========================================================================
     * SCOPES
     * ========================================================================= */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
              ->orWhere('description', 'like', "%{$term}%");
        });
    }

    public function scopeByCategory(Builder $query, $category): Builder
    {
        if (empty($category)) {
            return $query;
        }

        if (is_numeric($category)) {
            return $query->where('category_id', $category);
        }

        return $query->whereHas('category', function ($q) use ($category) {
            $q->where('slug', $category)->orWhere('name', 'like', "%{$category}%");
        });
    }

    public function scopePriceRange(Builder $query, ?float $min, ?float $max): Builder
    {
        if ($min !== null && $min !== '') {
            $query->where('price', '>=', $min);
        }
        if ($max !== null && $max !== '') {
            $query->where('price', '<=', $max);
        }
        return $query;
    }

    public function scopeStockStatus(Builder $query, ?string $status): Builder
    {
        if (empty($status)) {
            return $query;
        }

        $lower = strtolower($status);
        if (str_contains($lower, 'aman')) {
            return $query->where('stock', '>', 10);
        } elseif (str_contains($lower, 'menipis')) {
            return $query->where('stock', '>', 0)->where('stock', '<=', 10);
        } elseif (str_contains($lower, 'habis')) {
            return $query->where('stock', '<=', 0);
        }

        return $query;
    }

    /* =========================================================================
     * ACCESSORS (English + Indonesian Interoperability)
     * ========================================================================= */

    public function getNameAttribute($value)
    {
        $lang = request()->header('Accept-Language') ?? request()->cookie('sembakoku_lang');
        if (($lang === 'en' || str_starts_with((string)$lang, 'en')) && !empty($this->name_en)) {
            return $this->name_en;
        }
        return $value;
    }

    public function getDescriptionAttribute($value)
    {
        $lang = request()->header('Accept-Language') ?? request()->cookie('sembakoku_lang');
        if (($lang === 'en' || str_starts_with((string)$lang, 'en')) && !empty($this->description_en)) {
            return $this->description_en;
        }
        return $value;
    }

    public function getNamaAttribute(): string
    {
        return $this->name ?? '';
    }

    public function getHargaAttribute(): float
    {
        return (float) ($this->price ?? 0);
    }

    public function getStokAttribute(): int
    {
        return (int) ($this->stock ?? 0);
    }

    public function getSatuanAttribute(): string
    {
        return $this->unit ?? 'pcs';
    }

    public function getGambarAttribute(): ?string
    {
        return $this->getImageUrlAttribute();
    }

    public function getImageUrlAttribute(): string
    {
        $slugKey = str_replace('-', '_', $this->slug ?? '');

        // 1. If absolute URL
        if (!empty($this->image) && (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://'))) {
            return $this->image;
        }

        // 2. Check directly in public/
        if (!empty($this->image) && file_exists(public_path($this->image))) {
            return asset($this->image);
        }

        // 3. Check in public/images/
        if (!empty($this->image) && file_exists(public_path('images/' . $this->image))) {
            return asset('images/' . $this->image);
        }

        // 4. Check in public/images/products/
        if (!empty($this->image)) {
            $baseName = basename($this->image);
            if (file_exists(public_path('images/products/' . $baseName))) {
                return asset('images/products/' . $baseName);
            }
        }

        // 5. Check in storage/ (public disk)
        if (!empty($this->image)) {
            if (Storage::disk('public')->exists($this->image)) {
                return asset('storage/' . ltrim($this->image, '/'));
            }
            if (str_starts_with($this->image, 'storage/')) {
                $storageRel = substr($this->image, 8);
                if (Storage::disk('public')->exists($storageRel)) {
                    return asset('storage/' . $storageRel);
                }
            }
        }

        // 6. Look up in config/products.php by slug
        $configImage = config("products.data.{$slugKey}.image");
        if ($configImage) {
            return $configImage;
        }

        // 7. Check public/images/products/{slug}.*
        if (!empty($slugKey)) {
            foreach (['.png', '.jpg', '.jpeg', '.webp'] as $ext) {
                if (file_exists(public_path("images/products/{$slugKey}{$ext}"))) {
                    return asset("images/products/{$slugKey}{$ext}");
                }
            }
        }

        return asset('images/logo.png');
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp' . number_format($this->price, 0, ',', '.');
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->stock <= 0) {
            return 'Habis';
        } elseif ($this->stock <= 10) {
            return 'Menipis';
        }
        return 'Aman';
    }

    public function getCategoryNameAttribute(): string
    {
        return $this->category ? $this->category->name : 'Umum';
    }
}
