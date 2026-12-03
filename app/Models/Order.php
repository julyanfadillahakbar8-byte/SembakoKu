<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_code',
        'customer_name',
        'customer_phone',
        'shipping_address',
        'shipping_city',
        'shipping_postal_code',
        'notes',
        'subtotal',
        'shipping_fee',
        'shipping_distance_km',
        'shipping_lat',
        'shipping_lng',
        'discount_amount',
        'voucher_code',
        'grand_total',
        'payment_method',
        'payment_bank',
        'snap_token',
        'payment_status',
        'payment_receipt_image',
        'order_status',
        'tracking_number',
        'courier_service',
        'courier_name',
        'courier_phone',
        'courier_vehicle',
        'estimated_delivery',
        'proof_of_delivery',
    ];

    protected $casts = [
        'subtotal'             => 'decimal:2',
        'shipping_fee'         => 'decimal:2',
        'shipping_distance_km' => 'decimal:2',
        'shipping_lat'         => 'float',
        'shipping_lng'         => 'float',
        'discount_amount'      => 'decimal:2',
        'grand_total'          => 'decimal:2',
    ];

    protected $appends = [
        'orderId',
        'resi',
        'formatted_total',
        'status_class',
        'receipt_url',
        'is_expired',
        'expires_at',
        'has_review',
        'shipping_cost',
    ];

    /**
     * Relationship to User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship to Order Items
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Relationship to Review
     */
    public function review(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Review::class);
    }

    /**
     * Check if order already has a review
     */
    public function getHasReviewAttribute(): bool
    {
        return $this->relationLoaded('review') ? !is_null($this->review) : $this->review()->exists();
    }

    /* =========================================================================
     * SCOPES
     * ========================================================================= */

    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        if (empty($status) || strtolower($status) === 'semua status' || strtolower($status) === 'semua') {
            return $query;
        }

        return $query->where('order_status', 'like', "%{$status}%");
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('order_code', 'like', "%{$term}%")
              ->orWhere('customer_name', 'like', "%{$term}%")
              ->orWhere('customer_phone', 'like', "%{$term}%")
              ->orWhere('tracking_number', 'like', "%{$term}%");
        });
    }

    /* =========================================================================
     * EXPIRATION & AUTO-CANCELLATION (2 HOURS LIMIT)
     * ========================================================================= */

    /**
     * Check if this order has exceeded the 2-hour payment deadline.
     */
    public function isExpired(): bool
    {
        if ($this->order_status !== 'Menunggu Pembayaran' || $this->payment_status === 'paid') {
            return false;
        }

        if (!$this->created_at) {
            return false;
        }

        return $this->created_at->copy()->addHours(2)->isPast();
    }

    /**
     * Cancel this order due to payment timeout and restock all products.
     */
    public function cancelDueToTimeout(): bool
    {
        if ($this->order_status !== 'Menunggu Pembayaran') {
            return false;
        }

        return DB::transaction(function () {
            $this->loadMissing('items.product');

            foreach ($this->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock', $item->qty);
                }
            }

            $this->order_status = 'Dibatalkan';
            $this->payment_status = 'failed';
            $notePrefix = $this->notes ? $this->notes . ' ' : '';
            $this->notes = trim($notePrefix . '[Dibatalkan otomatis: batas waktu pembayaran 2 jam telah berakhir]');

            return $this->save();
        });
    }

    /**
     * Scan and automatically cancel all orders waiting for payment past 2 hours.
     */
    public static function cancelExpiredOrders(): int
    {
        $twoHoursAgo = now()->subHours(2);

        $expiredOrders = static::with('items.product')
            ->where('order_status', 'Menunggu Pembayaran')
            ->where('created_at', '<=', $twoHoursAgo)
            ->get();

        $count = 0;
        foreach ($expiredOrders as $order) {
            if ($order->cancelDueToTimeout()) {
                $count++;
            }
        }

        return $count;
    }

    /* =========================================================================
     * ACCESSORS
     * ========================================================================= */

    public function getOrderIdAttribute(): string
    {
        return $this->order_code ?? '';
    }

    public function getResiAttribute(): ?string
    {
        return $this->tracking_number;
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp' . number_format((float) ($this->grand_total ?? 0), 0, ',', '.');
    }

    public function getStatusClassAttribute(): string
    {
        $status = strtolower($this->order_status ?? '');
        if (str_contains($status, 'menunggu')) {
            return 'status-menunggu';
        } elseif (str_contains($status, 'dibayar')) {
            return 'status-dibayar';
        } elseif (str_contains($status, 'selesai')) {
            return 'status-selesai';
        } elseif (str_contains($status, 'batal')) {
            return 'status-dibatalkan';
        }
        return 'status-diproses';
    }

    public function getReceiptUrlAttribute(): ?string
    {
        if (empty($this->payment_receipt_image)) {
            return null;
        }

        if (str_starts_with($this->payment_receipt_image, 'http://') || str_starts_with($this->payment_receipt_image, 'https://')) {
            return $this->payment_receipt_image;
        }

        return Storage::url($this->payment_receipt_image);
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->isExpired();
    }

    public function getExpiresAtAttribute(): ?string
    {
        if (!$this->created_at) {
            return null;
        }
        return $this->created_at->copy()->addHours(2)->toIso8601String();
    }

    public function getShippingCostAttribute(): float
    {
        return (float) ($this->shipping_fee ?? 0);
    }
}
