<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('vouchers')) {
            Schema::create('vouchers', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('name')->nullable();
                $table->enum('discount_type', ['fixed', 'percent'])->default('fixed');
                $table->decimal('discount_value', 12, 2)->default(0);
                $table->decimal('min_spend', 12, 2)->default(0);
                $table->decimal('max_discount', 12, 2)->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });

            // Seed default vouchers
            DB::table('vouchers')->insert([
                [
                    'code'           => 'SEMBAKOHEMAT',
                    'name'           => 'Potongan Langsung Hemat Rp10.000',
                    'discount_type'  => 'fixed',
                    'discount_value' => 10000,
                    'min_spend'      => 50000,
                    'max_discount'   => null,
                    'expires_at'     => now()->addMonths(6),
                    'is_active'      => true,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ],
                [
                    'code'           => 'DISKON10',
                    'name'           => 'Diskon Spesial 10%',
                    'discount_type'  => 'percent',
                    'discount_value' => 10,
                    'min_spend'      => 30000,
                    'max_discount'   => 25000,
                    'expires_at'     => now()->addMonths(6),
                    'is_active'      => true,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ],
                [
                    'code'           => 'BERKAH50',
                    'name'           => 'Potongan Berkah Belanja Besar Rp50.000',
                    'discount_type'  => 'fixed',
                    'discount_value' => 50000,
                    'min_spend'      => 200000,
                    'max_discount'   => null,
                    'expires_at'     => now()->addMonths(6),
                    'is_active'      => true,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ],
            ]);
        }

        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (!Schema::hasColumn('orders', 'voucher_code')) {
                    $table->string('voucher_code', 50)->nullable()->after('grand_total');
                }
                if (!Schema::hasColumn('orders', 'discount_amount')) {
                    $table->decimal('discount_amount', 12, 2)->default(0)->after('voucher_code');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (Schema::hasColumn('orders', 'voucher_code')) {
                    $table->dropColumn('voucher_code');
                }
                if (Schema::hasColumn('orders', 'discount_amount')) {
                    $table->dropColumn('discount_amount');
                }
            });
        }

        Schema::dropIfExists('vouchers');
    }
};
