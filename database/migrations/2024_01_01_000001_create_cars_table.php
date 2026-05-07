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
            $table->string('brand');              // e.g. Toyota, BMW
            $table->string('model');              // e.g. Corolla, 3 Series
            $table->year('year');                 // Manufacturing year
            $table->decimal('price_buy', 12, 2);  // Price we paid to acquire
            $table->decimal('price_sell', 12, 2); // Asking / target sell price
            $table->enum('status', ['available', 'sold', 'pending'])->default('available');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
