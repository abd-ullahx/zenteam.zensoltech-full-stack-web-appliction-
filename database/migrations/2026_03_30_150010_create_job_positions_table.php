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
            $table->string('job_type', 50)->nullable();
            $table->text('description');
            $table->text('requirements');
            $table->string('department', 100);
            $table->string('location', 255);
            $table->enum('status', ['open', 'closed', 'cancelled'])->default('open');
            $table->foreignId('posted_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->index('status');
            $table->index('department');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_positions');
    }
};
