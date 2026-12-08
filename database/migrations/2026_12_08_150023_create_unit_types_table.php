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
        Schema::create('unit_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60);
            $table->decimal('size', 5, 1);
            $table->unsignedBigInteger('price_from');
            $table->unsignedBigInteger('price_to')->nullable();
            $table->unsignedSmallInteger('total_units')->default(0);
            $table->unsignedSmallInteger('booked_units')->default(0);
            $table->unsignedSmallInteger('contracted_units')->default(0);
            $table->boolean('is_published')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unit_types');
    }
};
