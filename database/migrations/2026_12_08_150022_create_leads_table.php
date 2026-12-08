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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('whatsapp', 30);
            $table->string('purpose', 40);
            $table->string('unit_interest', 60);
            $table->string('budget', 40)->nullable();
            $table->string('timeline', 20)->nullable();

            // Pipeline yang dipantau tim sales
            $table->string('status', 20)->default('baru')->index();
            $table->char('category', 1)->nullable()->index();
            $table->timestamp('contacted_at')->nullable();
            $table->timestamp('visit_at')->nullable();
            $table->boolean('booking_fee_paid')->default(false);
            $table->text('notes')->nullable();

            // Sumber iklan
            $table->string('utm_source')->nullable();
            $table->string('utm_campaign')->nullable();
            $table->string('utm_content')->nullable();
            $table->string('ad_code', 60)->nullable();
            $table->string('fbclid', 255)->nullable();
            $table->string('gclid', 255)->nullable();

            $table->boolean('privacy_consent')->default(false);
            $table->string('ip', 45)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
