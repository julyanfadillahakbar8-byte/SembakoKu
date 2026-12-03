<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'discount_type',
        'discount_value',
        'min_spend',
        'max_discount',
        'expires_at',
        'is_active',
    ];

    protected $casts = [
        'discount_value' => 'float',
        'min_spend'      => 'float',
        'max_discount'   => 'float',
        'expires_at'     => 'datetime',
        'is_active'      => 'boolean',
    ];

    /**
     * Check if voucher is applicable for given subtotal.
     */
    public function validateForSubtotal(float $subtotal): array
    {
        if (!$this->is_active) {
            return [
                'valid'   => false,
                'message' => 'Kode promo ini sudah tidak aktif.',
            ];
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return [
                'valid'   => false,
                'message' => 'Masa berlaku kode promo ini sudah berakhir.',
            ];
        }

        if ($subtotal < (float) $this->min_spend) {
            $formattedMin = 'Rp' . number_format($this->min_spend, 0, ',', '.');
            return [
                'valid'   => false,
                'message' => "Minimal belanja untuk menggunakan promo ini adalah {$formattedMin}.",
            ];
        }

        return [
            'valid'   => true,
            'message' => 'Kode promo berhasil digunakan!',
        ];
    }

    /**
     * Calculate discount value based on subtotal.
     */
    public function calculateDiscount(float $subtotal): float
    {
        if ($this->discount_type === 'percent') {
            $discount = ($subtotal * (float) $this->discount_value) / 100;
            if ($this->max_discount !== null && $discount > (float) $this->max_discount) {
                $discount = (float) $this->max_discount;
            }
            return round($discount, 2);
        }

        // Fixed amount discount
        $discount = min((float) $this->discount_value, $subtotal);
        return round($discount, 2);
    }
}
