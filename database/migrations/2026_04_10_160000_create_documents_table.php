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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('document_type', 50); // resume, certificate, identification, other
            $table->string('original_name', 255);
            $table->string('stored_name', 255);
            $table->string('file_path', 500);
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('file_size')->nullable(); // in bytes
            $table->text('description')->nullable();
            $table->timestamp('uploaded_at')->useCurrent();
            $table->timestamps();

            $table->index(['user_id', 'document_type']);
            $table->index('uploaded_at');
        });

        // Also add documents JSON column to users table for backward compatibility
        if (!Schema::hasColumn('users', 'documents')) {
            Schema::table('users', function (Blueprint $table) {
                $table->json('documents')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');

        if (Schema::hasColumn('users', 'documents')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('documents');
            });
        }
    }
};
