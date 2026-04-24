<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id('department_id');
            $table->string('department_name', 100);
            $table->text('description')->nullable();
            $table->string('department_code', 10)->nullable()->unique();
            $table->timestamps();

            $table->index('department_name');
            $table->index('department_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
