<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ratti_carats', function (Blueprint $table) {
            $table->integer('ratti')->default(0)->change();
        });
    }

    public function down(): void
    {
        Schema::table('ratti_carats', function (Blueprint $table) {
            // Example: drop the new column if it was added
            // $table->dropColumn('note');
        });
    }
};
