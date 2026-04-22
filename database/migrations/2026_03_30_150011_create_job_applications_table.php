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
            $table->enum('status', ['submitted', 'under_review', 'shortlisted', 'interview_scheduled', 'interview_completed', 'selected', 'offer_sent', 'offer_accepted', 'hired', 'rejected', 'withdrawn'])->default('submitted');
            $table->text('cover_letter')->nullable();
            $table->string('resume_path')->nullable();
            $table->string('additional_documents_path')->nullable();
            $table->dateTime('applied_at')->useCurrent();
            $table->timestamp('offer_sent_at')->nullable();
            $table->timestamps();

            $table->unique(['candidate_id', 'job_position_id']);
            $table->index('candidate_id');
            $table->index('job_position_id');
            $table->index('status');
            $table->index(['status', 'applied_at']);
            $table->index(['job_position_id', 'status']);
            $table->index('applied_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
