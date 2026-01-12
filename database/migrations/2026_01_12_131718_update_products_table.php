<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->enum('product_type', ['simple', 'attribute', 'gems'])->default('simple')->change();
            $table->decimal('ratti', 10, 2)->default(0.00)->after('product_type');
            $table->decimal('carat', 10, 2)->default(0.00)->after('ratti');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->enum('product_type', ['simple', 'attribute'])->default('simple')->change();
            $table->dropColumn(['ratti','carat']);
        });
    }
};
