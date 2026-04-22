<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade');
            $table->string('employee_id', 50)->unique();
            $table->string('department', 100);
            $table->string('position', 100);
            $table->date('hire_date');
            $table->string('nationality', 25)->nullable();
            $table->string('address', 100)->nullable();
            $table->string('permanent_address', 255)->nullable();
            $table->string('gender', 10)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->bigInteger('cnic')->nullable()->index();
            $table->string('emergency_contact_name', 100)->nullable();
            $table->string('emergency_contact_phone', 15)->nullable();
            $table->boolean('remote_eligible')->default(false);
            $table->foreignId('manager_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->index('manager_id');
            $table->index('department');
            $table->index('hire_date');
            $table->index('employee_id');
            $table->index(['department', 'hire_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_profiles');
    }
};
