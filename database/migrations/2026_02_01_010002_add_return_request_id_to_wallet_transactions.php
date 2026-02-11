<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('wallet_transactions', 'return_request_id')) {
                $table->unsignedBigInteger('return_request_id')->nullable()->after('order_id');
                $table->index('return_request_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            if (Schema::hasColumn('wallet_transactions', 'return_request_id')) {
                $table->dropIndex(['return_request_id']);
                $table->dropColumn('return_request_id');
            }
        });
    }
};
