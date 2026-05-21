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
        Schema::create('logbooks', function (Blueprint $table) {
    $table->id();

    $table->foreignId('booking_konsultasi_id')
        ->nullable()
        ->constrained('booking_konsultasis')
        ->nullOnDelete();

    $table->string('nim', 20);
    $table->string('nip_dosen', 30);

    $table->enum('jenis_logbook', ['pa', 'pembimbing']);

    $table->date('tanggal');
    $table->string('subjek');
    $table->text('uraian')->nullable();

    // Khusus logbook dosen pembimbing
    $table->enum('presensi', ['hadir', 'tidak_hadir'])->nullable();
    $table->enum('status_logbook', ['menunggu', 'acc', 'revisi'])->nullable();

    $table->timestamps();

    $table->foreign('nim')
        ->references('nim')
        ->on('mahasiswas')
        ->cascadeOnDelete();

    $table->foreign('nip_dosen')
        ->references('nip')
        ->on('dosens')
        ->cascadeOnDelete();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logbooks');
    }
};
