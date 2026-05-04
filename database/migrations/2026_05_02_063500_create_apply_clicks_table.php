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
        Schema::create('apply_clicks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained('job_positions')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('source', 50)->default('zensol'); // 'zensol', 'linkedin', 'direct', etc.
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->boolean('is_authenticated')->default(false);
            $table->boolean('is_profile_complete')->default(false);
            $table->string('tracking_id')->nullable();
            $table->string('redirect_type', 50)->nullable(); // 'login', 'profile', 'apply'
            $table->timestamp('clicked_at')->useCurrent();
            $table->timestamps();
            
            // Indexes for performance
            $table->index(['job_id', 'clicked_at']);
            $table->index(['source', 'clicked_at']);
            $table->index('tracking_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apply_clicks');
    }
};
