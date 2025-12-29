<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();

            // Profile
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('plan_id')->nullable();
            $table->string('plan_validity')->nullable();
            $table->string('how_did_know')->nullable();
            $table->boolean('newsletter')->default(1);
            $table->string('paypal_subscription_id')->nullable();
            $table->timestamp('subscribed_at')->nullable();
            $table->timestamp('last_payment_at')->nullable();
            $table->string('paypal_temp_subscription_id')->nullable();
            $table->enum('status', ['pending','active','cancelled'])->default('pending');

            // Admin / Meta
            $table->text('admin_note')->nullable();
           // $table->boolean('terms')->default(false);

            $table->timestamps();


        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
