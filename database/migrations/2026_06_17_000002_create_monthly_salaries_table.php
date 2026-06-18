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
        Schema::create('monthly_salaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('month', 7); // Format: YYYY-MM (e.g. 2026-06)
            $table->decimal('base_salary', 12, 2)->default(0.00);
            $table->integer('allowed_leaves')->default(2);
            $table->integer('taken_leaves')->default(0);
            $table->integer('unpaid_leaves')->default(0);
            $table->decimal('deductions', 12, 2)->default(0.00);
            $table->decimal('net_salary', 12, 2)->default(0.00);
            $table->string('status', 20)->default('draft'); // draft, approved, paid
            $table->text('notes')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            // Unique index to prevent duplicate records for a user in the same month
            $table->unique(['user_id', 'month']);
            
            // Helpful query indexes
            $table->index('month');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monthly_salaries');
    }
};
