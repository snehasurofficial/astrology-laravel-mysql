<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('general_settings', function (Blueprint $table) {
            $table->id();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->json('social_links')->nullable(); // e.g. {"facebook": "...", "twitter": "..."}
            $table->json('other')->nullable(); // for any other global params
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('general_settings');
    }
};
