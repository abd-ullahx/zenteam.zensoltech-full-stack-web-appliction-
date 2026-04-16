<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('job_application_id')->constrained('job_applications')->onDelete('cascade');
            $table->string('document_type'); // degree_certificate, id_proof, previous_employment, background_check
            $table->string('document_name');
            $table->string('document_path')->nullable();
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->text('remarks')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->index('candidate_id');
            $table->index('job_application_id');
            $table->index('status');
            $table->unique(['job_application_id', 'document_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_verifications');
    }
};
