<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_sync_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('sumber', ['api_satudata', 'upload_csv_excel']);
            $table->string('endpoint_atau_file', 255);
            $table->enum('status', ['success', 'failed', 'partial'])->default('success');
            $table->unsignedInteger('total_data_dibaca')->default(0);
            $table->unsignedInteger('total_data_tersimpan')->default(0);
            $table->text('pesan_log')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_sync_logs');
    }
};
