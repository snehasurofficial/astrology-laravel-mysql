<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->unsignedInteger('max_students')->nullable()->after('price');
            $table->enum('difficulty_level', ['beginner', 'intermediate', 'advanced'])->default('beginner')->after('max_students');
            $table->date('enrollment_expiration')->nullable()->after('difficulty_level');
            $table->boolean('is_public')->default(false)->after('enrollment_expiration');
            $table->boolean('enable_qa')->default(false)->after('is_public');
            $table->string('total_duration', 50)->nullable()->after('enable_qa');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn([
                'max_students',
                'difficulty_level',
                'enrollment_expiration',
                'is_public',
                'enable_qa',
                'total_duration',
            ]);
        });
    }
};
