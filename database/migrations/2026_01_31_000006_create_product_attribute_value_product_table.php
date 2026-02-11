<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // No-op: this duplicate/early migration is left empty to avoid
        // foreign key creation before referenced tables exist.
    }

    public function down(): void
    {
        // Ensure cleanup if necessary.
        Schema::dropIfExists('product_attribute_value_product');
    }
};
