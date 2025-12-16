<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nama_product', 150);
            $table->integer('harga');
            $table->text('deskripsi_product');
            $table->foreignId('kategori_id') // Kolom foreign key 'kategori_id'
                ->constrained()     // Mengacu pada 'id' di tabel 'kategori' (default)
                ->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
