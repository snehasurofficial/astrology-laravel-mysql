<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('astrologer_abuse_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('appointment_id');
            $table->unsignedBigInteger('astrologer_id');
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('appointment_status', 50)->nullable();
            $table->string('astrologer_name')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_email')->nullable();
            $table->string('customer_phone', 50)->nullable();
            $table->string('customer_user_code', 100)->nullable();
            $table->string('reason', 100);
            $table->text('details');
            $table->string('status', 30)->default('submitted');
            $table->timestamp('reported_at');
            $table->timestamps();

            $table->unique(['appointment_id', 'astrologer_id']);
            $table->index(['customer_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('astrologer_abuse_reports');
    }
};
