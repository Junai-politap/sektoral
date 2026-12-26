<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('datasets', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('sector_id', 36);
            $table->char('producer_id', 36)->nullable();
            $table->string('external_id', 120)->nullable()->unique()
                ->comment('ID dataset dari Portal Satu Data; NULL untuk dataset manual');
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->string('unit', 100)->nullable();
            $table->string('source_url', 500)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('sector_id')->references('id')->on('sectors')->restrictOnDelete();
            $table->foreign('producer_id')->references('id')->on('producers')->nullOnDelete();
            $table->index(['sector_id', 'is_active']);
            $table->index('title');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('datasets');
    }
};
