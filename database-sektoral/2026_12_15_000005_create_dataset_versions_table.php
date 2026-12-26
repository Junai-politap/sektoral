<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('dataset_versions', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('dataset_id', 36);
            $table->unsignedInteger('version_number');

            $table->string('source_type', 20)->default('manual')
                ->comment('api atau manual');
            $table->string('file_name', 255)->nullable();
            $table->string('file_path', 500)->nullable();
            $table->string('file_format', 20)->nullable()
                ->comment('csv, xlsx, atau format lain yang didukung');
            $table->char('file_hash', 64)->nullable()
                ->comment('SHA-256 untuk membantu mendeteksi file duplikat');

            $table->string('validation_status', 20)->default('pending');
            $table->unsignedInteger('valid_row_count')->default(0);
            $table->unsignedInteger('invalid_row_count')->default(0);
            $table->json('validation_summary')->nullable();

            $table->string('approval_status', 20)->default('pending');
            $table->char('imported_by', 36)->nullable();
            $table->char('approved_by', 36)->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->text('approval_note')->nullable();

            $table->string('publication_status', 20)->default('draft');
            $table->char('published_by', 36)->nullable();
            $table->timestamp('published_at')->nullable();
            $table->char('unpublished_by', 36)->nullable();
            $table->timestamp('unpublished_at')->nullable();

            $table->timestamps();

            $table->foreign('dataset_id')->references('id')->on('datasets')->cascadeOnDelete();
            $table->foreign('imported_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('approved_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('published_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('unpublished_by')->references('id')->on('users')->nullOnDelete();

            $table->unique(['dataset_id', 'version_number'], 'dataset_version_number_unique');
            $table->index(['dataset_id', 'publication_status']);
            $table->index(['validation_status', 'approval_status']);
            $table->index('file_hash');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dataset_versions');
    }
};
