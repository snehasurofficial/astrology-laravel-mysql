<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_price_masters', function (Blueprint $table) {
            $table->decimal('carat_price', 10, 2)->nullable()->after('ratti_price');
        });
    }

    public function down(): void
    {
        Schema::table('product_price_masters', function (Blueprint $table) {
            $table->dropColumn('carat_price');
        });
    }
};
