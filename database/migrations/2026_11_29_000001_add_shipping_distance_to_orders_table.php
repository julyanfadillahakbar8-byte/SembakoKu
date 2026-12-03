<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('shipping_distance_km', 8, 2)->nullable()->after('shipping_fee');
            $table->decimal('shipping_lat', 10, 7)->nullable()->after('shipping_distance_km');
            $table->decimal('shipping_lng', 10, 7)->nullable()->after('shipping_lat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['shipping_distance_km', 'shipping_lat', 'shipping_lng']);
        });
    }
};
