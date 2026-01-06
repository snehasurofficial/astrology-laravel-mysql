<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('astrologer_availabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('astrologer_id')->constrained('astrologers')->onDelete('cascade');
            $table->string('day'); // e.g. Monday, Tuesday
            $table->time('from_time');
            $table->time('to_time');
            $table->timestamps();
        });

        Schema::table('astrologers', function (Blueprint $table) {
            // Drop columns only if they exist
            $columns = Schema::getColumnListing('astrologers');
            $toDrop = [];
            foreach(['availability_date', 'availability_time_from', 'availability_time_to', 'availability_days', 'availability_slots', 'availabilities'] as $col) {
                if (in_array($col, $columns)) {
                    $toDrop[] = $col;
                }
            }
            if ($toDrop) {
                $table->dropColumn($toDrop);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('astrologer_availabilities');
        Schema::table('astrologers', function (Blueprint $table) {
            $table->date('availability_date')->nullable();
            $table->time('availability_time_from')->nullable();
            $table->time('availability_time_to')->nullable();
            $table->json('availability_days')->nullable();
            $table->json('availability_slots')->nullable();
            $table->json('availabilities')->nullable();
        });
    }
};
