<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('email', 255)->unique();
            $table->string('profile_photo', 255)->nullable();
            $table->string('phone', 20)->unique();
            $table->string('password', 255);
            $table->enum('role', ['admin', 'hr', 'manager', 'employee', 'candidate'])->default('candidate');
            $table->enum('status', ['active', 'inactive', 'pending_verification'])->default('pending_verification');
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();

            $table->index('role');
            $table->index('status');
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
