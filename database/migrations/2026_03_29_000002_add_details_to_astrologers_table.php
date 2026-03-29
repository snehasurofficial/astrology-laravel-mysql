<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('astrologers', function (Blueprint $table) {
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('display_name')->nullable();
            $table->string('short_intro')->nullable();
            $table->text('details_bio')->nullable();
            $table->string('address')->nullable();
            $table->unsignedBigInteger('state_id')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();
            $table->string('pin_code')->nullable();
            $table->string('consultation_mode')->nullable();
            $table->string('ac_holder_name')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('ac_number')->nullable();
            $table->string('ifsc_code')->nullable();
            $table->string('branch_name')->nullable();
            $table->string('upi_id')->nullable();
            $table->string('applicant_name')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('astrologers', function (Blueprint $table) {
            $table->dropColumn([
                'first_name',
                'last_name',
                'display_name',
                'short_intro',
                'details_bio',
                'address',
                'state_id',
                'city_id',
                'pin_code',
                'consultation_mode',
                'ac_holder_name',
                'bank_name',
                'ac_number',
                'ifsc_code',
                'branch_name',
                'upi_id',
                'applicant_name',
            ]);
        });
    }
};
