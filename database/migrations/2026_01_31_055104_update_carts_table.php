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
        Schema::table('carts', function (Blueprint $table) {
            $table->dropForeign(['product_variation_options_id']);
        });
        Schema::table('carts', function (Blueprint $table) {
            $table->json('product_variation_options_id')->nullable()->change(); 
            $table->string('carat')->nullable()->after('product_variation_options_id');
            $table->string('amount')->nullable()->after('carat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropColumn(['product_variation_options_id','carat','amount']);
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->unsignedBigInteger('product_variation_options_id')->nullable()->after('product_id');
            $table->foreign('product_variation_options_id')->references('id')->on('product_variation_options')->onDelete('cascade');
        });
    }
};
