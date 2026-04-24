<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_positions', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->text('description');
            $table->text('requirements');
            $table->string('department', 100);
            $table->string('location', 255);
            $table->decimal('salary', 10, 2)->nullable();
            $table->enum('employment_type', ['full_time', 'part_time', 'contract', 'internship'])->default('full_time');
            $table->enum('status', ['open', 'closed', 'on_hold'])->default('open');
            $table->foreignId('posted_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->index('status');
            $table->index('department');
            $table->index('employment_type');
            $table->index('posted_by');
            $table->index(['status', 'department']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_positions');
    }
};
