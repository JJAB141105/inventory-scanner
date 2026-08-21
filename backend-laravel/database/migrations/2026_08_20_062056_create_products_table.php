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
            $table->string('sku')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('subcategory_id')->constrained('subcategories');
            $table->foreignId('unit_of_measurement_id')->constrained('unit_of_measurements');
            $table->decimal('sale_price', 12, 2);
            $table->integer('min_stock');
            $table->string('codigo_ia')->unique(); // El código que reconocerá YOLOv8
            $table->boolean('is_active')->default(true);
            $table->text('image_url')->nullable();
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
