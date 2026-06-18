<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('daily_tasks', function (Blueprint $table) {
            $table->text('manager_comment')->nullable()->after('status');
            $table->boolean('is_liked')->default(false)->after('manager_comment');
        });

        Schema::table('monthly_progress_reports', function (Blueprint $table) {
            $table->string('status', 20)->default('submitted')->after('feedback');
            $table->integer('reading_writing_marks')->nullable()->change();
            $table->integer('listening_communication_marks')->nullable()->change();
            $table->integer('professional_career_marks')->nullable()->change();
            $table->integer('interpersonal_teamwork_marks')->nullable()->change();
            $table->integer('basic_work_habits_marks')->nullable()->change();
            $table->text('complaint')->nullable()->after('status');
            $table->text('hr_response')->nullable()->after('complaint');
            $table->timestamp('complained_at')->nullable()->after('hr_response');
            $table->timestamp('hr_responded_at')->nullable()->after('complained_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('daily_tasks', function (Blueprint $table) {
            $table->dropColumn(['manager_comment', 'is_liked']);
        });

        Schema::table('monthly_progress_reports', function (Blueprint $table) {
            $table->dropColumn(['status', 'complaint', 'hr_response', 'complained_at', 'hr_responded_at']);
            $table->integer('reading_writing_marks')->nullable(false)->change();
            $table->integer('listening_communication_marks')->nullable(false)->change();
            $table->integer('professional_career_marks')->nullable(false)->change();
            $table->integer('interpersonal_teamwork_marks')->nullable(false)->change();
            $table->integer('basic_work_habits_marks')->nullable(false)->change();
        });
    }
};
