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
        Schema::create('audits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('product_id')->constrained('products');
            $table->text('image_url');
            $table->string('result'); // 'correcta', 'fuera_lugar'
            $table->foreignId('found_location_id')->constrained('positions'); // Ubicación donde se encontró el producto
            $table->foreignId('expected_location_id')->constrained('positions'); // Ubicación donde se esperaba encontrar el producto
            $table->decimal('confidence', 5, 2);
            $table->text('notes')->nullable();
            $table->timestamp('audited_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audits');
    }
};
