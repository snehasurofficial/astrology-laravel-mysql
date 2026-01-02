<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('astrologer_id')->constrained('astrologers')->onDelete('cascade');
            $table->foreignId('slot_id')->nullable()->constrained('slots')->onDelete('set null');
            $table->string('name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->enum('consultation_type', ['video', 'phone', 'inperson']);
            $table->date('birth_date')->nullable();
            $table->time('birth_time')->nullable();
            $table->string('place')->nullable();
            $table->integer('duration')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->enum('type', ['instant', 'scheduled']);
            $table->enum('status', ['pending', 'confirmed', 'cancelled', 'completed'])->default('pending');
            $table->decimal('rate', 8, 2)->nullable();
            $table->text('notes')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('promo_code')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
