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
        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->id();
            $table->string('gateway_name')->unique(); // paypal, stripe, razorpay, etc
            $table->string('display_name');
            $table->boolean('is_active')->default(false);
            $table->boolean('is_sandbox')->default(true);
            $table->text('description')->nullable();
            $table->text('credentials')->nullable(); // Encrypted sensitive data (stored as text for encrypted cast)
            $table->json('settings')->nullable(); // Additional settings
            $table->string('currency')->default('INR');
            $table->json('supported_currencies')->nullable();
            $table->string('logo_url')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_gateways');
    }
};
