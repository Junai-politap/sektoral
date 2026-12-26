<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('analysis_trends', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('analysis_result_id', 36);
            $table->string('column_name', 190);
            $table->string('period_column', 190);
            $table->string('period_value', 100);
            $table->unsignedInteger('period_order')->default(0);
            $table->decimal('metric_value', 24, 8)->nullable();
            $table->decimal('change_value', 24, 8)->nullable();
            $table->decimal('change_percentage', 12, 4)->nullable();
            $table->timestamps();

            $table->foreign('analysis_result_id')->references('id')->on('analysis_results')->cascadeOnDelete();
            $table->unique(
                ['analysis_result_id', 'column_name', 'period_column', 'period_value'],
                'analysis_trend_period_unique'
            );
            $table->index(['analysis_result_id', 'period_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analysis_trends');
    }
};
