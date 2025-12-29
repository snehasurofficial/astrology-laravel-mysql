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
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('plan_name')->nullable()->comment('Optional plan name like Silver, Gold, etc.');
            $table->string('paypal_plan_id')->nullable();
            $table->string('paypal_plan_id_sandbox')->nullable();
            $table->integer('plan_hour')->comment('Duration of plan in hours');
            $table->decimal('plan_amount', 10, 2)->comment('Base amount before discount');
            $table->decimal('plan_discount', 5, 2)->default(0)->comment('Discount percentage');
            $table->decimal('plan_sale_price', 10, 2)->nullable()->comment('Final amount after discount');
            $table->integer('plan_validity')->comment('Plan validity in days');
            $table->decimal('extra_hour_charges', 10, 2)->default(0)->comment('Extra hour rate');
            $table->text('plan_description')->nullable()->comment('Plan description or notes');
            $table->boolean('status')->default(1)->comment('1 = Active, 0 = Inactive');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
