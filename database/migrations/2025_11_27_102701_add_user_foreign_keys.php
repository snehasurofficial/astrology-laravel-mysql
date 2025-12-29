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
    Schema::table('users', function (Blueprint $table) {

        // Foreign key to countries
        $table->foreign('country_id')
            ->references('id')
            ->on('countries')
            ->nullOnDelete();

        // Self referencing FKs
        $table->foreign('created_by')
            ->references('id')
            ->on('users')
            ->nullOnDelete();

        $table->foreign('last_modified_by')
            ->references('id')
            ->on('users')
            ->nullOnDelete();
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropForeign(['country_id']);
        $table->dropForeign(['created_by']);
        $table->dropForeign(['last_modified_by']);
    });
}

};
