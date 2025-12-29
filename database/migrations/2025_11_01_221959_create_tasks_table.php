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
        Schema::create('tasks', function (Blueprint $table) {

            $table->id('id'); // primary key
            
            // Customer reference
            $table->unsignedBigInteger('cust_id')->index();

            // Basic task fields
            $table->string('task_no')->unique();
            $table->text('task_subject');

            // Dates — recommended to store as datetime instead of varchar
            $table->dateTime('create_date')->nullable();
            $table->unsignedBigInteger('created_by')->index();

            $table->dateTime('last_modified_date')->nullable();
            $table->unsignedBigInteger('last_modified_by')->index();

            // Priority
            $table->enum('priority', ['Normal', 'Urgent'])
                ->default('Normal');

            // Status enum (Y,N,C,F,P,R,H)
            $table->enum('status', ['Y','N','C','F','P','R','H'])
                ->default('Y')
                ->comment('Y=Open, N=Closed, C=Completed, F=Failed, P=Pending, R=Rescheduled, H=Hold');

            // Assigned user
            $table->unsignedBigInteger('assign_to')->nullable();

            // Notes
            $table->text('task_note_admin')->nullable();
            $table->string('task_by');
            $table->text('task_email_cc')->nullable();
            $table->text('task_to_email')->nullable();

            // Unregistered task flag
            $table->enum('unregister_task', ['Y', 'N'])->default('N');

            // Laravel timestamps
            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Optional: Foreign Keys (Enable only if tables exist)
            |--------------------------------------------------------------------------
            */

            // $table->foreign('cust_id')->references('id')->on('customers')->cascadeOnDelete();
            // $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            // $table->foreign('last_modified_by')->references('id')->on('users')->nullOnDelete();
            // $table->foreign('assign_to')->references('id')->on('users')->nullOnDelete();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
