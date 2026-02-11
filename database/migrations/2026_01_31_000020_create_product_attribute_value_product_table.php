<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_attribute_value_product', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('value_id');
            $table->foreign('product_id')->references('id')->on('products')->cascadeOnDelete();
            $table->foreign('value_id')->references('id')->on('product_attribute_values')->cascadeOnDelete();
            $table->unique(['product_id', 'value_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_attribute_value_product');
    }
};
