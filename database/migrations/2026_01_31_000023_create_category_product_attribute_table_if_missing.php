<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('category_product_attribute')) {
            Schema::create('category_product_attribute', function (Blueprint $table) {
                $table->id();
                $table->foreignId('category_id')->constrained()->cascadeOnDelete();
                $table->foreignId('attribute_id')->constrained('product_attributes')->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['category_id', 'attribute_id']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('category_product_attribute')) {
            Schema::dropIfExists('category_product_attribute');
        }
    }
};
