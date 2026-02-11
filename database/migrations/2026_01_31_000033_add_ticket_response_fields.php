<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            if (!Schema::hasColumn('tickets', 'admin_reply')) {
                $table->text('admin_reply')->nullable()->after('message');
            }
            if (!Schema::hasColumn('tickets', 'forwarded_to')) {
                $table->string('forwarded_to')->nullable()->after('admin_reply');
            }
            if (!Schema::hasColumn('tickets', 'satisfaction_rating')) {
                $table->unsignedTinyInteger('satisfaction_rating')->nullable()->after('priority');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            if (Schema::hasColumn('tickets', 'satisfaction_rating')) {
                $table->dropColumn('satisfaction_rating');
            }
            if (Schema::hasColumn('tickets', 'forwarded_to')) {
                $table->dropColumn('forwarded_to');
            }
            if (Schema::hasColumn('tickets', 'admin_reply')) {
                $table->dropColumn('admin_reply');
            }
        });
    }
};
