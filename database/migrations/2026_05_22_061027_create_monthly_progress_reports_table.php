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
        Schema::create('monthly_progress_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('manager_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('employee_id')->constrained('users')->onDelete('cascade');
            $table->string('report_month'); // e.g. "May 2026"
            $table->integer('reading_writing_marks');
            $table->integer('listening_communication_marks');
            $table->integer('professional_career_marks');
            $table->integer('interpersonal_teamwork_marks');
            $table->integer('basic_work_habits_marks');
            $table->text('feedback')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monthly_progress_reports');
    }
};
