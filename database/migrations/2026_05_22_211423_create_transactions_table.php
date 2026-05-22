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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Module Name
            $table->enum('module', [
                'lms',
                'ecommerce',
                'consultation',
            ]);

            // Reference ID from respective module
            $table->unsignedBigInteger('reference_id')->nullable();

            $table->string('transaction_no')->nullable();

            $table->string('gateway')->default('razorpay');

            $table->string('gateway_order_id')->nullable();
            $table->string('gateway_payment_id')->nullable();
            $table->string('gateway_signature')->nullable();

            $table->decimal('amount', 10, 2);

            $table->string('currency')->default('INR');

            $table->enum('payment_status', [
                'pending',
                'success',
                'failed',
                'refunded',
            ])->default('pending');

            $table->text('remarks')->nullable();

            $table->json('gateway_response')->nullable();

            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
