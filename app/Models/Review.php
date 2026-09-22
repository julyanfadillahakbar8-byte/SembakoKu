<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'user_id',
        'product_id',
        'customer_name',
        'rating',
        'comment',
        'tags',
        'photo_path',
        'video_path',
        'admin_reply',
        'admin_reply_at',
        'status',
    ];

    protected $casts = [
        'rating'         => 'integer',
        'tags'           => 'array',
        'admin_reply_at' => 'datetime',
    ];

    protected $appends = [
        'photo_url',
        'video_url',
        'formatted_date',
        'variation',
        'user_avatar',
        'video_duration',
    ];

    /**
     * Relationship: Order
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Relationship: User (Customer)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: Product
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Accessor for full photo URL
     */
    public function getPhotoUrlAttribute(): ?string
    {
        if (empty($this->photo_path)) {
            return null;
        }

        if (str_starts_with($this->photo_path, 'http://') || str_starts_with($this->photo_path, 'https://')) {
            return $this->photo_path;
        }

        return asset('storage/' . ltrim($this->photo_path, '/'));
    }

    /**
     * Accessor for full video URL
     */
    public function getVideoUrlAttribute(): ?string
    {
        if (empty($this->video_path)) {
            return null;
        }

        if (str_starts_with($this->video_path, 'http://') || str_starts_with($this->video_path, 'https://')) {
            return $this->video_path;
        }

        return asset('storage/' . ltrim($this->video_path, '/'));
    }

    /**
     * Accessor for formatted review date (e.g. 20 Sep 2026)
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->created_at ? $this->created_at->translatedFormat('Y-m-d H:i') : '';
    }

    /**
     * Accessor for product variation
     */
    public function getVariationAttribute(): string
    {
        if ($this->order && $this->order->items && $this->order->items->first()) {
            $item = $this->order->items->first();
            if ($item->product && $item->product->unit) {
                return $item->product_name . ', ' . $item->product->unit;
            }
            return $item->product_name;
        }

        if ($this->product) {
            return $this->product->name . ($this->product->unit ? ', ' . $this->product->unit : '');
        }

        return 'Kemasan Standar';
    }

    /**
     * Accessor for user avatar URL
     */
    public function getUserAvatarAttribute(): ?string
    {
        if ($this->user && !empty($this->user->avatar)) {
            return $this->user->avatar;
        }
        return null;
    }

    /**
     * Accessor for video duration string
     */
    public function getVideoDurationAttribute(): string
    {
        return '0:03';
    }
}
