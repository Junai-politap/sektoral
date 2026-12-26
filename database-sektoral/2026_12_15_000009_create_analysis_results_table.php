<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('analysis_results', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('dataset_version_id', 36);
            $table->string('analysis_type', 30)->default('descriptive')
                ->comment('descriptive atau trend');
            $table->string('status', 20)->default('pending')
                ->comment('pending, processing, success, failed');
            $table->string('algorithm_version', 50)->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamp('calculated_at')->nullable();
            $table->timestamps();

            $table->foreign('dataset_version_id')->references('id')->on('dataset_versions')->cascadeOnDelete();
            $table->index(['dataset_version_id', 'analysis_type']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analysis_results');
    }
};
