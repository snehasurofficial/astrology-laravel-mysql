<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('coupon_plan')) {
            Schema::dropIfExists('coupon_plan');
        }
    }

    public function down(): void
    {
        // We do not recreate the legacy coupon_plan pivot table.
    }
};
