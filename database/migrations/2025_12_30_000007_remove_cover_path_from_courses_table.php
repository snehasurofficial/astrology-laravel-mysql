<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('courses', 'cover_path')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->dropColumn('cover_path');
            });
        }
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('cover_path')->nullable()->after('slug');
        });
    }
};
