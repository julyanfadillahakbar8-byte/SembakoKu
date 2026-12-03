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
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('notif_order')->default(true)->after('role');
            $table->boolean('notif_promo')->default(true)->after('notif_order');
            $table->boolean('notif_reminder')->default(true)->after('notif_promo');
            $table->boolean('notif_wa_email')->default(true)->after('notif_reminder');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['notif_order', 'notif_promo', 'notif_reminder', 'notif_wa_email']);
        });
    }
};
