<?php

return [
    'store_name'      => env('STORE_NAME', 'Toko SembakoKu (Malang)'),
    'store_lat'       => (float) env('STORE_LAT', -7.979700),
    'store_lng'       => (float) env('STORE_LNG', 112.630400),
    'rate_per_block'  => (int) env('SHIPPING_RATE_PER_BLOCK', 14000),
    'block_size_km'   => (float) env('SHIPPING_BLOCK_SIZE_KM', 2),
    'max_distance_km' => (float) env('SHIPPING_MAX_DISTANCE_KM', 30),
];
