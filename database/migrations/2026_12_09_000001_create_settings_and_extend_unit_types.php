<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $t) {
            $t->string('key')->primary();
            $t->longText('value')->nullable();
            $t->timestamps();
        });

        Schema::table('unit_types', function (Blueprint $t) {
            $t->string('category', 30)->default('Studio')->after('name');
            $t->json('floors')->nullable();
            $t->json('roi')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('unit_types', fn (Blueprint $t) => $t->dropColumn(['category', 'floors', 'roi']));
        Schema::dropIfExists('settings');
    }
};
