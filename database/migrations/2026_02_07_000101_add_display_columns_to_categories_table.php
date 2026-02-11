<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            if (!Schema::hasColumn('categories', 'banner')) {
                $table->string('banner')->nullable()->after('image');
            }
            if (!Schema::hasColumn('categories', 'icon')) {
                $table->string('icon')->nullable()->after('banner');
            }
            if (!Schema::hasColumn('categories', 'menu_enabled')) {
                $table->boolean('menu_enabled')->default(false)->after('icon');
            }
            if (!Schema::hasColumn('categories', 'home_enabled')) {
                $table->boolean('home_enabled')->default(false)->after('menu_enabled');
            }
            if (!Schema::hasColumn('categories', 'sort_order')) {
                $table->integer('sort_order')->default(0)->after('home_enabled');
            }
            if (!Schema::hasColumn('categories', 'seo_title')) {
                $table->string('seo_title')->nullable()->after('sort_order');
            }
            if (!Schema::hasColumn('categories', 'seo_description')) {
                $table->text('seo_description')->nullable()->after('seo_title');
            }
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $columns = ['banner', 'icon', 'menu_enabled', 'home_enabled', 'sort_order', 'seo_title', 'seo_description'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('categories', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
