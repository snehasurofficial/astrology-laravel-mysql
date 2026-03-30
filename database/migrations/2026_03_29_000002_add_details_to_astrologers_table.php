<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('astrologers', function (Blueprint $table) {
            $table->string('display_name')->nullable()->after('name');
            $table->string('slug')->nullable()->unique()->after('display_name');
            $table->string('short_intro')->nullable()->after('slug');
            $table->text('details_bio')->nullable()->after('short_intro');
            $table->string('address')->nullable()->after('details_bio');
            $table->unsignedBigInteger('state_id')->nullable()->after('address');
            $table->unsignedBigInteger('city_id')->nullable()->after('state_id');
            $table->string('pin_code')->nullable()->after('city_id');
            $table->string('consultation_mode')->nullable()->after('pin_code');
            $table->string('ac_holder_name')->nullable()->after('consultation_mode');
            $table->string('bank_name')->nullable()->after('ac_holder_name');
            $table->string('ac_number')->nullable()->after('bank_name');
            $table->string('ifsc_code')->nullable()->after('ac_number');
            $table->string('branch_name')->nullable()->after('ifsc_code');
            $table->string('upi_id')->nullable()->after('branch_name');
            $table->string('applicant_name')->nullable()->after('upi_id');
        });
    }

    public function down(): void
    {
        Schema::table('astrologers', function (Blueprint $table) {
            $table->dropColumn([
                'first_name',
                'last_name',
                'display_name',
                'slug',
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
