<?php

namespace App\Services;

class ShippingService
{
    public function getStoreLat(): float
    {
        return (float) config('shipping.store_lat', -7.979700);
    }

    public function getStoreLng(): float
    {
        return (float) config('shipping.store_lng', 112.630400);
    }

    public function getRatePerBlock(): int
    {
        return (int) config('shipping.rate_per_block', 14000);
    }

    public function getBlockSizeKm(): float
    {
        return max(0.1, (float) config('shipping.block_size_km', 2));
    }

    public function getMaxDistanceKm(): float
    {
        return (float) config('shipping.max_distance_km', 30);
    }

    /**
     * Calculate great-circle distance between two coordinates in kilometers using Haversine formula.
     */
    public function haversineDistanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadiusKm = 6371.0;

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * (sin($dLng / 2) ** 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadiusKm * $c, 2);
    }

    /**
     * Calculate distance from configured store origin to destination coordinates.
     */
    public function distanceFromStoreKm(float $destLat, float $destLng): float
    {
        return $this->haversineDistanceKm(
            $this->getStoreLat(),
            $this->getStoreLng(),
            $destLat,
            $destLng
        );
    }

    /**
     * Calculate shipping fee: Rp14.000 per 2 km block (rounded up), minimum Rp14.000.
     */
    public function calculateFee(float $distanceKm): int
    {
        $roundedKm = round(max(0.0, $distanceKm), 2);
        $blocks = max(1, (int) ceil($roundedKm / $this->getBlockSizeKm()));

        return $blocks * $this->getRatePerBlock();
    }

    /**
     * Check whether the distance is within allowed local delivery range.
     */
    public function isWithinMaxDistance(float $distanceKm): bool
    {
        return round(max(0.0, $distanceKm), 2) <= $this->getMaxDistanceKm();
    }
}
