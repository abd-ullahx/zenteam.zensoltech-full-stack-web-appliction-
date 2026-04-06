<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('attendance_corrections', 'attendance_type')) {
            Schema::table('attendance_corrections', function (Blueprint $table) {
                $table->enum('attendance_type', ['missed_check_in', 'missed_check_out', 'missed_both'])
                      ->default('missed_both')
                      ->after('request_date');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('attendance_corrections', 'attendance_type')) {
            Schema::table('attendance_corrections', function (Blueprint $table) {
                $table->dropColumn('attendance_type');
            });
        }
    }
};
