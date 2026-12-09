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
        Schema::create('product_variants', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('sku')->unique();
            $table->string('size')->nullable()->comment('42, XL, 4U-G5');
            $table->string('color')->nullable()->comment('Hitam, Merah');
            $table->string('material_or_spec')->nullable()->comment('Dry-Fit, Carbon, Turf');
            $table->decimal('price_override', 12, 2)->nullable()->comment('Harga khusus varian jika beda');
            $table->unsignedInteger('stock_quantity')->default(0);
            $table->unsignedInteger('weight_gram')->default(500)->comment('Untuk kalkulasi ongkir');
            $table->timestamps();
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
