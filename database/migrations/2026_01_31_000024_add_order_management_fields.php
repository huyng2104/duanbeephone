<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'cancel_reason')) {
                $table->text('cancel_reason')->nullable()->after('notes');
            }
            if (!Schema::hasColumn('orders', 'return_status')) {
                $table->string('return_status')->default('none')->after('cancel_reason');
            }
            if (!Schema::hasColumn('orders', 'return_note')) {
                $table->text('return_note')->nullable()->after('return_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'return_note')) {
                $table->dropColumn('return_note');
            }
            if (Schema::hasColumn('orders', 'return_status')) {
                $table->dropColumn('return_status');
            }
            if (Schema::hasColumn('orders', 'cancel_reason')) {
                $table->dropColumn('cancel_reason');
            }
        });
    }
};
