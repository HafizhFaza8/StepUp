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
    Schema::table('pesanan', function (Blueprint $table) {
        $table->string('midtrans_order_id', 50)->nullable()->unique();
        $table->text('snap_token')->nullable();
    });
}

public function down(): void
{
    Schema::table('pesanan', function (Blueprint $table) {
        $table->dropUnique(['midtrans_order_id']);

        $table->dropColumn([
            'midtrans_order_id',
            'snap_token',
        ]);
    });
}
};
