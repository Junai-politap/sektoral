<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('analysis_details', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('analysis_result_id', 36);
            $table->string('column_name', 190)->nullable();
            $table->string('metric_name', 50)
                ->comment('count, sum, mean, min, max, percentage');
            $table->decimal('metric_value', 24, 8)->nullable();
            $table->unsignedBigInteger('sample_count')->nullable();
            $table->string('unit', 100)->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->foreign('analysis_result_id')->references('id')->on('analysis_results')->cascadeOnDelete();
            $table->index(['analysis_result_id', 'metric_name']);
            $table->index('column_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analysis_details');
    }
};
