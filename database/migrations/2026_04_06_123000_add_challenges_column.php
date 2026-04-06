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
            if (!Schema::hasColumn('daily_updates', 'challenges')) {
                $table->text('challenges')->nullable()->after('notes');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('daily_updates', function (Blueprint $table) {
            if (Schema::hasColumn('daily_updates', 'challenges')) {
                $table->dropColumn('challenges');
            }
        });
    }
};
