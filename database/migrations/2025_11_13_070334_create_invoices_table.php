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
        Schema::create('invoices', function (Blueprint $table) {
        $table->id();
        $table->string('invoice_no')->unique();

        $table->date('invoice_date');
        $table->date('due_date');

        $table->unsignedBigInteger('payment_term_id')->nullable();

        // Recipient info
        $table->string('recipient_name');
        $table->string('recipient_email');
        $table->string('recipient_address');

        // Calculations
        $table->decimal('total_amount', 10, 2);
        $table->decimal('discount_percent', 5, 2)->default(0);
        $table->decimal('total_discount', 10, 2)->default(0);
        $table->decimal('tax_percent', 5, 2)->default(0);
        $table->decimal('total_tax', 10, 2)->default(0);
        $table->decimal('net_payable', 10, 2);

        // Notes
        $table->text('customer_note')->nullable();
        $table->text('internal_note')->nullable();

        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
