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
        Schema::table('daily_updates', function (Blueprint $table) {
            // Change tasks_completed from integer to text
            $table->text('tasks_completed')->nullable()->change();
            
            // Add challenges column if it doesn't exist
            if (!Schema::hasColumn('daily_updates', 'challenges')) {
                $table->text('challenges')->nullable()->after('tasks_completed');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('daily_updates', function (Blueprint $table) {
            $table->integer('tasks_completed')->default(0)->change();
            $table->dropColumn('challenges');
        });
    }
};
