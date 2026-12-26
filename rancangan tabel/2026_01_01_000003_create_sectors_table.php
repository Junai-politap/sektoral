<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sectors', function (Blueprint $table) {
            $table->id();
            $table->string('api_kategori_id', 20)->nullable()->unique()->comment('ID kategori/sektor dari API Satu Data Ketapang, misal: 46, 25, 35');
            $table->string('nama_sektor', 150);
            $table->string('slug', 160)->unique();
            $table->string('ikon', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sectors');
    }
};
