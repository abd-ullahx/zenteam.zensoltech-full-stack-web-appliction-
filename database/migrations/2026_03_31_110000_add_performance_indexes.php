<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Leave requests indexes - only add new composite indexes
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->index('start_date');
            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'leave_type_id', 'status']);
        });

        // Attendance indexes - only add composite index
        Schema::table('attendance', function (Blueprint $table) {
            $table->index(['user_id', 'date']);
        });

        // Task assignments indexes - only add new indexes
        Schema::table('task_assignments', function (Blueprint $table) {
            $table->index('task_id');
            $table->index(['user_id', 'task_id']);
        });

        // Tasks indexes - only add new composite index
        Schema::table('tasks', function (Blueprint $table) {
            $table->index(['status', 'deadline']);
        });

        // Cache table optimization
        Schema::table('cache', function (Blueprint $table) {
            $table->index('expiration');
        });
    }

    public function down(): void
    {
        // Remove indexes if needed
    }
};
