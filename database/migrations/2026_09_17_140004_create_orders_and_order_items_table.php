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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('order_code')->unique(); // e.g. #SBK-20260824-001
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->text('shipping_address');
            $table->string('shipping_city')->nullable();
            $table->string('shipping_postal_code')->nullable();
            $table->text('notes')->nullable();
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('shipping_fee', 12, 2)->default(10000);
            $table->decimal('grand_total', 12, 2)->default(0);
            $table->string('payment_method')->default('Transfer Bank'); // Transfer Bank, QRIS All Payment, COD (Bayar di Tempat)
            $table->string('payment_bank')->nullable(); // BCA, Mandiri, BRI, BNI
            $table->string('payment_status')->default('unpaid'); // unpaid, paid, failed
            $table->string('payment_receipt_image')->nullable();
            $table->string('order_status')->default('Menunggu Pembayaran'); // Menunggu Pembayaran, Dibayar, Diproses, Dikirim, Selesai, Dibatalkan
            $table->string('tracking_number')->nullable()->index(); // Resi e.g. SBKX...
            $table->string('courier_service')->default('SembakoExpress Instant');
            $table->string('courier_name')->nullable();
            $table->string('courier_phone')->nullable();
            $table->string('courier_vehicle')->nullable();
            $table->string('estimated_delivery')->nullable();
            $table->string('proof_of_delivery')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('product_name');
            $table->decimal('price', 12, 2);
            $table->integer('qty');
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
