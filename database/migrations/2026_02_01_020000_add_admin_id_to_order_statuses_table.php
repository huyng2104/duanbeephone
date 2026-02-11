<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_statuses', function (Blueprint $table) {
            if (!Schema::hasColumn('order_statuses', 'admin_id')) {
                $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete()->after('order_id');
                $table->index('admin_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('order_statuses', function (Blueprint $table) {
            if (Schema::hasColumn('order_statuses', 'admin_id')) {
                $table->dropIndex(['admin_id']);
                $table->dropConstrainedForeignId('admin_id');
            }
        });
    }
};
