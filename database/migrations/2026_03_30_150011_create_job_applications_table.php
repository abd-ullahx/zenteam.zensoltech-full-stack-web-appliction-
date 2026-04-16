<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('job_position_id')->constrained('job_positions')->onDelete('cascade');
            $table->enum('status', ['submitted', 'under_review', 'shortlisted', 'interview_scheduled', 'selected', 'rejected', 'withdrawn'])->default('submitted');
            $table->text('cover_letter')->nullable();
            $table->string('resume_path')->nullable();
            $table->string('additional_documents_path')->nullable();
            $table->dateTime('applied_at')->useCurrent();
            $table->timestamps();

            $table->unique(['candidate_id', 'job_position_id']);
            $table->index('candidate_id');
            $table->index('job_position_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
