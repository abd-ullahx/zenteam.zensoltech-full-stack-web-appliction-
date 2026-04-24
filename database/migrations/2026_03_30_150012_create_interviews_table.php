<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_application_id')->constrained('job_applications')->onDelete('cascade');
            $table->dateTime('scheduled_at');
            $table->integer('duration')->nullable();
            $table->enum('interview_type', ['phone', 'video', 'onsite'])->default('video');
            $table->string('location', 255);
            $table->string('interviewer_name', 255);
            $table->enum('status', ['scheduled', 'completed', 'cancelled', 'pending'])->default('scheduled');
            $table->enum('outcome', ['pass', 'fail', 'pending'])->default('pending');
            $table->text('feedback')->nullable();
            $table->timestamps();

            $table->index('job_application_id');
            $table->index('scheduled_at');
            $table->index(['status', 'scheduled_at']);
            $table->index(['outcome', 'status']);
            $table->index('interview_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};
