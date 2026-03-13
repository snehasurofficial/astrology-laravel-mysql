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
        Schema::table('bookings', function (Blueprint $table) {
            // Add new status value to enum (requires doctrine/dbal for modify)
            $table->enum('status', [
                'pending', 'confirmed', 'in_progress', 'cancelled', 'completed', 'rescheduled', 'ready_to_start'
            ])->default('pending')->change();

            // Add astrologer_note_status
            $table->enum('astrologer_note_status', ['pending', 'submitted', 'finalized'])->default('pending')->after('astrologer_note');

            // Add final_confirmation_from_astrologer
            $table->boolean('final_confirmation_from_astrologer')->default(false)->after('astrologer_note_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Revert status enum (cannot remove values, so just set to previous if needed)
            $table->enum('status', [
                'pending', 'confirmed', 'in_progress', 'cancelled', 'completed', 'rescheduled'
            ])->default('pending')->change();

            $table->dropColumn('astrologer_note_status');
            $table->dropColumn('final_confirmation_from_astrologer');
        });
    }
};
