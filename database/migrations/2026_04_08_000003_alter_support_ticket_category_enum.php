<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement("ALTER TABLE `support_tickets` MODIFY COLUMN `category` ENUM('return', 'refund', 'cancellation', 'payment_issue', 'delivery_issue', 'consultation', 'account', 'payments', 'technical', 'other') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement("ALTER TABLE `support_tickets` MODIFY COLUMN `category` ENUM('return', 'refund', 'cancellation', 'payment_issue', 'delivery_issue', 'other') NOT NULL");
    }
};
