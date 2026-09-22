<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    protected $with = ['product'];

    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'price',
        'qty',
        'subtotal',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'qty' => 'integer',
        'subtotal' => 'decimal:2',
    ];

    protected $appends = [
        'name',
        'formatted_price',
        'formatted_subtotal',
        'image_url',
        'image',
        'gambar',
    ];

    /**
     * Relationship to Order
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Relationship to Product
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getNameAttribute(): string
    {
        return $this->product_name ?? '';
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp' . number_format($this->price, 0, ',', '.');
    }

    public function getFormattedSubtotalAttribute(): string
    {
        return 'Rp' . number_format($this->subtotal, 0, ',', '.');
    }

    public function getImageUrlAttribute(): string
    {
        return $this->product?->image_url ?? $this->product?->image ?? asset('placeholder.svg');
    }

    public function getImageAttribute(): string
    {
        return $this->getImageUrlAttribute();
    }

    public function getGambarAttribute(): string
    {
        return $this->getImageUrlAttribute();
    }
}
