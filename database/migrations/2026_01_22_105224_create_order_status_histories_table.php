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
        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->enum('old_status', ['pending','confirmed','processing','shipped','delivered','cancelled','refunded'])->nullable();
            $table->enum('new_status', ['pending','confirmed','processing','shipped','delivered','cancelled','refunded']);
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('changed_role')->nullable();
            $table->text('remark')->nullable();
            $table->string('courier_name', 100)->nullable();
            $table->string('tracking_number', 100)->nullable();
            $table->timestamp('shipped_at')->nullable();

            $table->timestamp('delivered_at')->nullable();

            $table->decimal('refund_amount', 10, 2)->nullable();
            $table->string('refund_method', 50)->nullable();
            $table->enum('refund_status', ['initiated','completed','failed'])->nullable();
            $table->text('cancel_reason')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_status_histories');
    }
};
