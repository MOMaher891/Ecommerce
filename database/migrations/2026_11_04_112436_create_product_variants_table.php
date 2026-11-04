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
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('size')->index(); // XS, S, M, L, XL, XXL
            $table->string('color_name')->index(); // e.g. Onyx Black, Cream, Slate Blue
            $table->string('color_hex', 20)->nullable(); // e.g. #111827
            $table->string('sku')->nullable()->unique();
            $table->integer('stock_quantity')->default(0);
            $table->decimal('additional_price', 10, 2)->default(0.00);
            $table->timestamps();

            $table->index(['product_id', 'size', 'color_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
