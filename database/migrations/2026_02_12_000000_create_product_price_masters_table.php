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
        Schema::create('product_price_masters', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id'); // third-level category
            $table->unsignedBigInteger('product_grade_id');
            $table->decimal('ratti_price', 10, 2); // 1 Ratti price
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->foreign('product_grade_id')->references('id')->on('product_grades')->onDelete('cascade');
            $table->unique(['category_id', 'product_grade_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_price_masters');
    }
};
