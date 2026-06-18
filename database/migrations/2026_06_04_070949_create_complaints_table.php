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
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('complainant_id'); // Employee or Manager filing complaint
            $table->enum('complainant_role', ['employee', 'manager']); // Who is complaining
            $table->unsignedBigInteger('respondent_id')->nullable(); // Person being complained about
            $table->enum('complaint_type', ['salary', 'attendance', 'behavior', 'harassment', 'workload', 'management', 'other']);
            $table->text('description');
            $table->text('evidence')->nullable(); // Document path or attachment
            $table->enum('status', ['pending', 'under_review', 'resolved', 'closed', 'rejected'])->default('pending');
            $table->text('hr_response')->nullable();
            $table->unsignedBigInteger('hr_assigned_to')->nullable(); // HR person handling the complaint
            $table->timestamp('resolved_at')->nullable();
            $table->integer('priority')->default(1); // 1=low, 2=medium, 3=high
            
            $table->foreign('complainant_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('respondent_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('hr_assigned_to')->references('id')->on('users')->onDelete('set null');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
