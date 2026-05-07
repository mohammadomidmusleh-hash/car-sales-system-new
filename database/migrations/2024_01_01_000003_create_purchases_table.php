<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            // Which car was purchased
            $table->foreignId('car_id')->constrained('cars')->cascadeOnDelete();
            // Who sold it to us (a person/dealer name, not in DB)
            $table->string('seller_name');
            $table->decimal('price', 12, 2);   // Price we paid
            $table->date('date');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
