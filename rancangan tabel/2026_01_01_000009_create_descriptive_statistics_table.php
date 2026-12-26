<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('descriptive_statistics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dataset_id')->constrained('datasets')->cascadeOnDelete();
            $table->string('kelompok_analisis', 100)->default('keseluruhan');
            $table->unsignedInteger('jumlah_data')->default(0);
            $table->decimal('nilai_mean', 18, 4)->nullable();
            $table->decimal('nilai_median', 18, 4)->nullable();
            $table->string('nilai_modus', 100)->nullable();
            $table->decimal('nilai_min', 18, 4)->nullable();
            $table->decimal('nilai_max', 18, 4)->nullable();
            $table->decimal('nilai_range', 18, 4)->nullable();
            $table->decimal('standar_deviasi', 18, 4)->nullable();
            $table->timestamp('dihitung_pada')->useCurrent();
            $table->timestamps();

            $table->unique(['dataset_id', 'kelompok_analisis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('descriptive_statistics');
    }
};
