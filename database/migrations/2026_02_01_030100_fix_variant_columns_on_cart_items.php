<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('cart_items', 'product_variant_id')) {
            Schema::table('cart_items', function (Blueprint $table) {
                $table->foreignId('product_variant_id')
                    ->nullable()
                    ->after('product_id')
                    ->constrained('product_variants')
                    ->nullOnDelete();
            });
        }

        $this->refreshCartItemIndexes();

        if (! Schema::hasColumn('order_items', 'product_variant_id')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->foreignId('product_variant_id')
                    ->nullable()
                    ->after('product_id')
                    ->constrained('product_variants')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('order_items', 'product_variant_id')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->dropForeign(['product_variant_id']);
                $table->dropColumn('product_variant_id');
            });
        }

        if (Schema::hasColumn('cart_items', 'product_variant_id')) {
            Schema::table('cart_items', function (Blueprint $table) {
                $table->dropForeign(['product_variant_id']);
                $table->dropColumn('product_variant_id');
            });
        }

        $this->restoreCartItemIndexes();
    }

    private function refreshCartItemIndexes(): void
    {
        $dbName = DB::getDatabaseName();
        $indexes = collect(DB::select(
            'select index_name from information_schema.statistics where table_schema = ? and table_name = ?',
            [$dbName, 'cart_items']
        ))->pluck('index_name')->unique();

        if ($indexes->contains('cart_items_cart_id_product_id_unique')) {
            Schema::table('cart_items', function (Blueprint $table) {
                $table->dropUnique('cart_items_cart_id_product_id_unique');
            });
        }

        if (! $indexes->contains('cart_items_cart_id_product_id_product_variant_id_unique')) {
            Schema::table('cart_items', function (Blueprint $table) {
                $table->unique(['cart_id', 'product_id', 'product_variant_id'], 'cart_items_cart_id_product_id_product_variant_id_unique');
            });
        }
    }

    private function restoreCartItemIndexes(): void
    {
        $dbName = DB::getDatabaseName();
        $indexes = collect(DB::select(
            'select index_name from information_schema.statistics where table_schema = ? and table_name = ?',
            [$dbName, 'cart_items']
        ))->pluck('index_name')->unique();

        if ($indexes->contains('cart_items_cart_id_product_id_product_variant_id_unique')) {
            Schema::table('cart_items', function (Blueprint $table) {
                $table->dropUnique('cart_items_cart_id_product_id_product_variant_id_unique');
            });
        }

        if (! $indexes->contains('cart_items_cart_id_product_id_unique')) {
            Schema::table('cart_items', function (Blueprint $table) {
                $table->unique(['cart_id', 'product_id'], 'cart_items_cart_id_product_id_unique');
            });
        }
    }
};
