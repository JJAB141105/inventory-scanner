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
        Schema::create('positions', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('shelf_id')->constrained('shelves')->cascadeOnDelete();
            $table->integer('level_number');
            $table->decimal('height_cm', 6, 2);
            $table->decimal('width_cm', 6, 2);
            $table->string('bar_code')->nullable();
            $table->boolean('is_picking_zone')->default(false);
            $table->integer('max_capacity');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('positions');
    }
};
