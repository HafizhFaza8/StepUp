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
    Schema::create('produk_sepatu', function (Blueprint $table) {
        $table->id('id_produk');

        $table->unsignedBigInteger('id_merk');
        $table->unsignedBigInteger('id_admin');

        $table->string('nama_sepatu', 150);
        $table->string('ukuran', 10);
        $table->string('warna', 50);
        $table->decimal('harga', 10, 2);
        $table->unsignedInteger('stok');

        // Kolom tambahan untuk kebutuhan website
        $table->string('slug')->unique();
        $table->text('deskripsi')->nullable();
        $table->string('gambar')->nullable();

        $table->timestamps();

        $table->foreign('id_merk')
            ->references('id_merk')
            ->on('merk')
            ->cascadeOnUpdate()
            ->restrictOnDelete();

        $table->foreign('id_admin')
            ->references('id_admin')
            ->on('admin')
            ->cascadeOnUpdate()
            ->restrictOnDelete();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk_sepatu');
    }
};
