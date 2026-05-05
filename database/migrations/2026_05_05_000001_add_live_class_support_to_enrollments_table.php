<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->foreignId('course_id')->nullable()->change();
            $table->foreignId('live_class_id')->nullable()->after('course_id')->constrained('live_classes')->cascadeOnDelete();

            $table->unique(['user_id', 'live_class_id'], 'enrollments_user_live_class_unique');
            $table->index(['user_id', 'live_class_id', 'status'], 'enrollments_user_live_class_status_index');
        });
    }

    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropIndex('enrollments_user_live_class_status_index');
            $table->dropUnique('enrollments_user_live_class_unique');
            $table->dropConstrainedForeignId('live_class_id');
            $table->foreignId('course_id')->nullable(false)->change();
        });
    }
};