<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique();
            $table->string('code', 20)->unique();
            $table->integer('days_allowed_per_year')->nullable();
            $table->boolean('requires_approval')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('code');
            $table->index('is_active');
        });

        // Insert default leave types
        DB::table('leave_types')->insert([
            ['name' => 'Annual Leave', 'code' => 'AL', 'days_allowed_per_year' => 20, 'requires_approval' => true, 'is_active' => true],
            ['name' => 'Sick Leave', 'code' => 'SL', 'days_allowed_per_year' => 10, 'requires_approval' => true, 'is_active' => true],
            ['name' => 'Casual Leave', 'code' => 'CL', 'days_allowed_per_year' => 5, 'requires_approval' => true, 'is_active' => true],
            ['name' => 'Unpaid Leave', 'code' => 'UL', 'days_allowed_per_year' => null, 'requires_approval' => true, 'is_active' => true],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_types');
    }
};
