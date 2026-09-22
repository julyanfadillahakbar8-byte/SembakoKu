<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'product_id',
        'qty',
    ];

    protected $casts = [
        'qty' => 'integer',
    ];

    protected $appends = [
        'subtotal',
        'formatted_subtotal',
    ];

    /**
     * Relationship to Cart
     */
    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    /**
     * Relationship to Product
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getSubtotalAttribute(): float
    {
        $price = $this->product ? (float) $this->product->price : 0;
        return $price * $this->qty;
    }

    public function getFormattedSubtotalAttribute(): string
    {
        return 'Rp' . number_format($this->getSubtotalAttribute(), 0, ',', '.');
    }
}
