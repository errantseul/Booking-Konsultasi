<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_konsultasis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('jadwal_konsultasi_id')
                ->constrained('jadwal_konsultasis')
                ->cascadeOnDelete();

            $table->string('nim', 20);
            $table->string('nip_dosen', 30);

            $table->enum('jenis_booking', ['pa', 'pembimbing']);

            $table->string('topik');
            $table->text('keterangan')->nullable();

            $table->enum('status_booking', [
                'menunggu',
                'disetujui',
                'ditolak',
                'selesai',
                'dibatalkan'
            ])->default('menunggu');

            $table->text('alasan_penolakan')->nullable();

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

    public function down(): void
    {
        Schema::dropIfExists('booking_konsultasis');
    }
};