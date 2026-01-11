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
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('number')->unique(); // Order ID (e.g. ORD-20230101-001)
            $table->decimal('total_price', 15, 2);
            $table->enum('payment_status', ['1', '2', '3', '4'])->default('1')->comment('1=pending, 2=paid, 3=expired, 4=cancelled');
            $table->string('snap_token')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade'); // Assuming 'products' table exists
            $table->integer('quantity');
            $table->decimal('unit_price', 15, 2); // Price at the time of purchase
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
