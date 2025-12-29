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
        // Schema::create('users', function (Blueprint $table) {
        //     $table->id();
        //     $table->string('name');
        //     $table->string('email')->unique();
        //     $table->timestamp('email_verified_at')->nullable();
        //     $table->string('password');
        //     $table->rememberToken();

        //     $table->string('title')->nullable();
        //
        //
        //
        //     $table->string('secondary_email')->nullable();
        //     $table->string('cell_phone');
        //     $table->date('dob')->nullable();

        //     // Billing
        //     $table->string('street')->nullable();
        //     $table->string('city')->nullable();
        //     $table->string('state')->nullable();
        //     $table->string('country')->nullable();
        //     $table->string('zipcode')->nullable();

        // });
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Basic Details
            $table->string('user_code')->unique();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('user_name')->unique()->nullable();
            $table->enum('status', ['Y', 'N'])->default('Y');

            // Contact
            $table->string('mobile_no');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('alt_ph')->nullable();

            // Personal
            $table->string('education')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();

            // Foreign Key to countries
            $table->unsignedBigInteger('country_id')->nullable();
            $table->string('pincode')->nullable();
            $table->date('dob')->nullable();

            // Skills & Others
            $table->text('skill')->nullable();
            $table->text('strength')->nullable();
            $table->text('hobbies')->nullable();

            // Work Details
            $table->string('designation')->nullable();
            $table->string('department')->nullable();
            $table->string('alias_name')->nullable();
            $table->date('date_of_joining')->nullable();
            $table->string('corp_email')->nullable();
            $table->string('alt_email')->nullable();
            $table->string('shift')->nullable();
            $table->text('warning')->nullable();

            // Auth
            $table->string('password');

            // Audit fields
            $table->timestamp('create_date')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('last_modified_by')->nullable();
            $table->timestamp('last_modified_date')->nullable();

            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
