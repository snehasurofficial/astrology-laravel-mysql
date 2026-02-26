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
            if (Schema::hasColumn('orders', 'coupone_code')) {
                $table->renameColumn('coupone_code', 'coupon_code');
            }
            if (Schema::hasColumn('orders', 'coupone_discount')) {
                $table->renameColumn('coupone_discount', 'coupon_discount');
            }
            if (Schema::hasColumn('orders', 'coupon_discount')) {
                $table->decimal('coupon_discount', 10, 2)->default(0.00)->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'coupon_code')) {
                $table->renameColumn('coupon_code', 'coupone_code');
            }
            if (Schema::hasColumn('orders', 'coupon_discount')) {
                $table->renameColumn('coupon_discount', 'coupone_discount');
            }
        });
    }
};
