<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trend_analyses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dataset_id')->constrained('datasets')->cascadeOnDelete();
            $table->string('periode_awal', 20);
            $table->string('periode_akhir', 20);
            $table->decimal('nilai_awal', 18, 4);
            $table->decimal('nilai_akhir', 18, 4);
            $table->decimal('selisih_absolut', 18, 4);
            $table->decimal('persentase_pertumbuhan', 10, 2)->nullable();
            $table->enum('arah_tren', ['naik', 'turun', 'stabil', 'fluktuatif', 'data_tunggal'])->default('data_tunggal');
            $table->text('interpretasi_otomatis')->nullable();
            $table->text('catatan_admin')->nullable();
            $table->timestamps();

            $table->index(['dataset_id', 'periode_akhir']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trend_analyses');
    }
};
