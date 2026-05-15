<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('model');
            $table->foreignId('brand_id')->constrained('brands')->onDelete('cascade');
            $table->string('plate_number')->unique();
            $table->decimal('price_per_day', 10, 2);
            $table->enum('status', ['Available', 'Rented', 'Maintenance'])->default('Available');
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
