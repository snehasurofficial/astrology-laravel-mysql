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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('guest_user_id')->nullable()->after('user_id');
            $table->string('order_hash')->unique()->nullable()->after('order_number');
            $table->text('order_notes')->nullable()->after('address_book_id');
        });
        Schema::table('payments', function (Blueprint $table) {
            $table->string('razorpay_order_id')->nullable()->after('gateway_id');
            $table->string('razorpay_payment_id')->nullable()->after('razorpay_order_id');
        });
        Schema::table('coupon_usages', function (Blueprint $table) {
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete()->after('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['guest_user_id', 'order_hash', 'order_notes']);
        });
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['razorpay_order_id', 'razorpay_payment_id']);
        });
        Schema::table('coupon_usages', function (Blueprint $table) {
            $table->dropForeign(['order_id']);
            $table->dropColumn('order_id');
        });
    }
};
