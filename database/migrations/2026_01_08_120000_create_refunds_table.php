<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->string('refund_number')->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('refundable_type'); // Order, Booking, Enrollment, etc.
            $table->unsignedBigInteger('refundable_id');
            $table->decimal('refund_amount', 10, 2);
            $table->decimal('original_amount', 10, 2);
            $table->string('refund_method')->default('wallet'); // wallet, original_payment, bank_transfer
            $table->string('status')->default('pending'); // pending, approved, rejected, completed, cancelled
            $table->text('reason');
            $table->text('user_notes')->nullable();
            $table->text('admin_notes')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('requested_at');
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->string('transaction_reference')->nullable(); // Wallet transaction or payment gateway reference
            $table->timestamps();
            
            $table->index(['refundable_type', 'refundable_id']);
            $table->index('status');
            $table->index('user_id');
            $table->index('requested_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refunds');
    }
};
