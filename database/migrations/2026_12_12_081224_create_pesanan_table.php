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
    Schema::create('pesanan', function (Blueprint $table) {
        $table->id('id_pesanan');

        $table->unsignedBigInteger('id_user');
        $table->dateTime('tgl_pesanan');
        $table->decimal('total_harga', 10, 2);

        $table->string('status_pengiriman', 50)
            ->default('Diproses');

        $table->string('resi', 50)->nullable();
        $table->string('metode_bayar', 50)->nullable();

        $table->string('status_bayar', 50)
            ->default('Pending');

        $table->timestamps();

        $table->foreign('id_user')
            ->references('id_user')
            ->on('users')
            ->cascadeOnUpdate()
            ->restrictOnDelete();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
