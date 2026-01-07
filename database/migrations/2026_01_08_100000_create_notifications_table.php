<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop the table if it exists (fresh install)
        Schema::dropIfExists('notifications');
        
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // order, booking, course, donation, invoice, system
            $table->morphs('notifiable'); // user_id, astrologer_id, etc.
            $table->string('title');
            $table->text('message');
            $table->json('data')->nullable(); // Additional data (order_id, booking_id, etc.)
            $table->string('action_url')->nullable(); // Link to view details
            $table->string('icon')->nullable(); // Feather icon name
            $table->string('icon_color')->default('primary'); // primary, success, warning, danger, info
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            
            $table->index('type');
            $table->index('read_at');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
