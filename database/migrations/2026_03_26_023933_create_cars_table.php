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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('make', 100);
            $table->string('model', 100);
            $table->unsignedSmallInteger('year');
            $table->string('color', 50)->nullable();
            $table->string('registration_number', 50)->nullable();
            $table->string('vin', 17)->nullable();
            $table->unsignedInteger('mileage')->default(0);
            $table->decimal('price', 10, 2)->nullable();
            $table->string('fuel_type', 20);
            $table->string('transmission', 20);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'make', 'model']);
            $table->unique(['user_id', 'registration_number']);
            $table->unique(['user_id', 'vin']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
