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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama Produk [cite: 82]
            $table->string('image')->nullable(); // Kolom Foto Produk
            $table->text('description')->nullable(); // Deskripsi Produk [cite: 83]
            $table->decimal('price', 18, 2); // Harga (Presisi ditingkatkan untuk Rupiah) 
            $table->foreignId('category_id')->constrained()->onDelete('cascade'); // Relasi Kategori [cite: 85]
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