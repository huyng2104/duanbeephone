<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('promotions', function (Blueprint $table) {
            if (!Schema::hasColumn('promotions', 'min_order_value')) {
                $table->decimal('min_order_value', 12, 2)->nullable()->after('discount_value');
            }
            if (!Schema::hasColumn('promotions', 'min_quantity')) {
                $table->integer('min_quantity')->nullable()->after('min_order_value');
            }
            if (!Schema::hasColumn('promotions', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('used_count');
            }
        });
    }

    public function down(): void
    {
        Schema::table('promotions', function (Blueprint $table) {
            if (Schema::hasColumn('promotions', 'is_active')) {
                $table->dropColumn('is_active');
            }
            if (Schema::hasColumn('promotions', 'min_quantity')) {
                $table->dropColumn('min_quantity');
            }
            if (Schema::hasColumn('promotions', 'min_order_value')) {
                $table->dropColumn('min_order_value');
            }
        });
    }
};
