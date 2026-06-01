<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('month', 50)->nullable();
            $table->date('date');
            $table->dateTime('check_in')->nullable();
            $table->dateTime('check_out')->nullable();
            $table->integer('check_out_count')->default(0);
            $table->decimal('total_hours', 5, 2)->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->enum('attendance_type', ['on_site', 'remote'])->default('on_site');
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->unique(['user_id', 'date']);
            $table->index('user_id');
            $table->index('date');
            $table->index('attendance_type');
            $table->index(['user_id', 'date']);
            $table->index(['date', 'attendance_type']);
            $table->index(['user_id', 'month']);
            $table->index('verified_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance');
    }
};
