<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('dataset_columns', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('dataset_version_id', 36);
            $table->string('column_name', 190);
            $table->string('data_type', 50)->nullable();
            $table->boolean('is_numeric')->default(false);
            $table->boolean('is_period')->default(false);
            $table->boolean('is_nullable')->default(true);
            $table->unsignedInteger('column_position')->default(0);
            $table->timestamps();

            $table->foreign('dataset_version_id')->references('id')->on('dataset_versions')->cascadeOnDelete();
            $table->unique(['dataset_version_id', 'column_name'], 'dataset_version_column_unique');
            $table->index(['dataset_version_id', 'is_numeric']);
            $table->index(['dataset_version_id', 'is_period']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dataset_columns');
    }
};
