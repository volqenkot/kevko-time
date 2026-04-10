<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->text('admin_comment')->nullable()->after('status');
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->decimal('vacation_days_entitlement', 5, 2)->default(25)->after('target_hours_month');
        });
    }

    public function down(): void
    {
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->dropColumn('admin_comment');
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('vacation_days_entitlement');
        });
    }
};
