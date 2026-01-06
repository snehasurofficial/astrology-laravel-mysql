<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('astrologers', function (Blueprint $table) {
            $table->json('availability_days')->nullable()->after('education');
            $table->json('availability_slots')->nullable()->after('availability_days');
            $table->dropColumn(['availability_date', 'availability_time_from', 'availability_time_to']);
        });
    }

    public function down(): void
    {
        Schema::table('astrologers', function (Blueprint $table) {
            $table->date('availability_date')->nullable()->after('education');
            $table->time('availability_time_from')->nullable()->after('availability_date');
            $table->time('availability_time_to')->nullable()->after('availability_time_from');
            $table->dropColumn(['availability_days', 'availability_slots']);
        });
    }
};
