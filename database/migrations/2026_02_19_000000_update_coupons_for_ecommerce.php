<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Safely drop deprecated applicable_plans column if it exists
        if (Schema::hasColumn('coupons', 'applicable_plans')) {
            Schema::table('coupons', function (Blueprint $table) {
                $table->dropColumn('applicable_plans');
            });
        }

        Schema::table('coupons', function (Blueprint $table) {
            // Order value conditions
            $table->decimal('minimum_order_value', 12, 2)->nullable()->after('discount');
            $table->decimal('maximum_order_value', 12, 2)->nullable()->after('minimum_order_value');

            // Discount configuration
            $table->enum('discount_type', ['percentage', 'fixed'])->default('percentage')->after('maximum_order_value');
            $table->decimal('discount_value', 12, 2)->default(0)->after('discount_type');
            $table->decimal('maximum_discount_amount', 12, 2)->nullable()->after('discount_value');

            // Usage limits and tracking
            $table->unsignedInteger('total_usage_limit')->nullable()->after('usage_limit');
            $table->unsignedInteger('per_user_limit')->nullable()->after('total_usage_limit');
            $table->unsignedInteger('usage_count')->default(0)->after('per_user_limit');

            // Date validity and active flag
            $table->dateTime('start_date')->nullable()->after('valid_to');
            $table->dateTime('expiry_date')->nullable()->after('start_date');
            $table->boolean('is_active')->default(true)->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->dropColumn([
                'minimum_order_value',
                'maximum_order_value',
                'discount_type',
                'discount_value',
                'maximum_discount_amount',
                'total_usage_limit',
                'per_user_limit',
                'usage_count',
                'start_date',
                'expiry_date',
                'is_active',
            ]);

            // We intentionally do not recreate applicable_plans column.
        });
    }
};
