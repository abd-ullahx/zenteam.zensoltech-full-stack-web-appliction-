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
        Schema::table('project_attachments', function (Blueprint $table) {
            // Add foreign key constraints if they don't exist
            if (!Schema::hasColumn('project_attachments', 'project_id')) {
                $table->foreignId('project_id')->constrained()->onDelete('cascade');
            }
            if (!Schema::hasColumn('project_attachments', 'user_id')) {
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
            }
            if (!Schema::hasColumn('project_attachments', 'filename')) {
                $table->string('filename');
            }
            if (!Schema::hasColumn('project_attachments', 'original_filename')) {
                $table->string('original_filename');
            }
            if (!Schema::hasColumn('project_attachments', 'file_path')) {
                $table->string('file_path');
            }
            if (!Schema::hasColumn('project_attachments', 'file_size')) {
                $table->bigInteger('file_size');
            }
            if (!Schema::hasColumn('project_attachments', 'mime_type')) {
                $table->string('mime_type');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('project_attachments', function (Blueprint $table) {
            //
        });
    }
};
