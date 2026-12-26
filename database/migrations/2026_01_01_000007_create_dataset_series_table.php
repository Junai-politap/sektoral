<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dataset_series', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dataset_id')->constrained('datasets')->cascadeOnDelete();
            $table->foreignId('region_id')->nullable()->constrained('regions')->nullOnDelete();
            $table->unsignedBigInteger('api_data_file_id')->nullable()->unique()->comment('Field data_file_id dari array files[] API');
            $table->smallInteger('tahun')->unsigned()->index();
            $table->date('akhir_periode_data')->nullable();
            $table->string('label_dimensi', 150)->nullable()->comment('Sub-kategori rincian jika diimpor dari CSV/Excel');
            $table->decimal('nilai', 18, 4);
            $table->tinyInteger('status_verifikasi')->default(1);
            $table->string('nama_file_lampiran', 255)->nullable();
            $table->timestamps();

            $table->index(['dataset_id', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dataset_series');
    }
};
