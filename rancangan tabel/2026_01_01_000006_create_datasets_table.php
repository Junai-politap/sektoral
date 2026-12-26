<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('datasets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('api_data_id')->nullable()->unique()->comment('Field data_id dari API Satu Data Ketapang');
            $table->foreignId('opd_id')->nullable()->constrained('opds')->nullOnDelete();
            $table->foreignId('sector_id')->nullable()->constrained('sectors')->nullOnDelete();
            $table->foreignId('region_id')->nullable()->constrained('regions')->nullOnDelete();
            $table->text('judul');
            $table->string('kode_referensi', 50)->nullable();
            $table->enum('sifat_data', ['Terbuka', 'Tertutup'])->default('Terbuka');
            $table->string('satuan', 100)->nullable();
            $table->string('ukuran', 100)->nullable();
            $table->string('level_prioritas', 50)->nullable()->comment('PRIORITAS atau PENTING');
            $table->text('definisi')->nullable();
            $table->text('konsep')->nullable();
            $table->text('klasifikasi')->nullable();
            $table->string('api_periode_id', 20)->nullable();
            $table->integer('api_metodologi_id')->nullable();
            $table->enum('sumber_input', ['api', 'manual_upload'])->default('api');
            $table->boolean('is_published')->default(false);
            $table->unsignedInteger('viewer_count')->default(0);
            $table->timestamp('api_updated_at')->nullable();
            $table->timestamps();

            $table->index(['sector_id', 'is_published']);
            $table->index(['opd_id', 'is_published']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('datasets');
    }
};
