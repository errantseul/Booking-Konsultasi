<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dosens', function (Blueprint $table) {
    $table->string('nip', 30)->primary();
    $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();

    $table->string('nama_dosen');
    $table->string('email')->nullable();
    $table->string('no_hp')->nullable();
    $table->string('bidang_keahlian')->nullable();
    $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dosens');
    }
};
