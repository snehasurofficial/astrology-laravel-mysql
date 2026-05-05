<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('live_class_enrollments');
    }

    public function down(): void
    {
        if (Schema::hasTable('live_class_enrollments')) {
            return;
        }

        Schema::create('live_class_enrollments', function ($table) {
            $table->id();
            $table->foreignId('live_class_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['active', 'cancelled'])->default('active');
            $table->timestamp('enrolled_at')->nullable();
            $table->timestamps();

            $table->unique(['live_class_id', 'user_id']);
            $table->index(['user_id', 'status']);
        });
    }
};