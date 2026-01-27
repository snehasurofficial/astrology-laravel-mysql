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
        Schema::create('support_tickets', function (Blueprint $table) {
            $table->id();
            // Who raised the ticket
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            /**
             * Primary model reference
             * Example:
             * model_type = App\Models\Order
             * model_id = 5
             */
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            /**
             * Additional dynamic data
             * Example:
             * {
             * "App\\Models\\Product": {
             * "5": { "quantity": 1 },
             * "3": { "quantity": 2 }
             * }
             * }
             */
            $table->json('custom_properties')->nullable();
            // Ticket purpose
            $table->enum('category', [
                'return',
                'refund',
                'cancellation',
                'payment_issue',
                'delivery_issue',
                'other'
            ]);
            // Customer input
            $table->string('subject');
            $table->text('description')->nullable();
            $table->string('reason')->nullable();
            // Admin decision
            $table->enum('status', ['open','under_review','approved','rejected','closed'])->default('open');
            // Admin handling
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
            // Optional indexes for performance
            $table->index(['model_type', 'model_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('support_tickets');
    }
};
