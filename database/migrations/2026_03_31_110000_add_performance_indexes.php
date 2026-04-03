<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Users table indexes
        Schema::table('users', function (Blueprint $table) {
            $table->index('email');
            $table->index('role');
            $table->index('status');
            $table->index(['role', 'status']);
        });

        // Leave requests indexes
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('leave_type_id');
            $table->index('status');
            $table->index('start_date');
            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'leave_type_id', 'status']);
        });

        // Attendance indexes
        Schema::table('attendance', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('date');
            $table->index(['user_id', 'date']);
        });

        // Task assignments indexes
        Schema::table('task_assignments', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('task_id');
            $table->index(['user_id', 'task_id']);
        });

        // Tasks indexes
        Schema::table('tasks', function (Blueprint $table) {
            $table->index('project_id');
            $table->index('status');
            $table->index('deadline');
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
