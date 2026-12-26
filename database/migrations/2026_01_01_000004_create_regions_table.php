<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('regions', function (Blueprint $table) {
            $table->id();
            $table->integer('api_wilayah_id')->nullable()->unique()->comment('ID wilayah dari API Satu Data Ketapang, misal: 3, 4, 5');
            $table->string('kode_wilayah', 20)->nullable()->comment('Kode Kemendagri, misal: 61.04');
            $table->string('nama_wilayah', 150);
            $table->enum('tingkat', ['kabupaten', 'kecamatan', 'desa'])->default('kabupaten');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('regions');
    }
};
