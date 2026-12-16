<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_visits', function (Blueprint $table) {
            $table->id();
            $table->timestamp('created_at')->nullable()->index();
            $table->string('visitor', 16)->index();
            $table->string('kind', 8)->default('view');
            $table->string('name', 40)->nullable();
            $table->string('label', 40)->nullable();
            $table->string('path', 255)->nullable();
            $table->string('locale', 5)->nullable();
            $table->string('source', 120)->nullable();
            $table->string('medium', 20)->nullable();
            $table->string('campaign', 120)->nullable();
            $table->string('device', 10)->nullable();
            $table->string('browser', 30)->nullable();
            $table->string('os', 30)->nullable();
            $table->string('country', 2)->nullable();
            $table->index(['kind', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_visits');
    }
};
