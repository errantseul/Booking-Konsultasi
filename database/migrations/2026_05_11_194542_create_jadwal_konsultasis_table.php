<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_konsultasis', function (Blueprint $table) {
            $table->id();

            $table->string('nip_dosen', 30);

            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->integer('kuota')->default(1);

            $table->enum('mode', ['online', 'offline'])->default('offline');
            $table->string('lokasi')->nullable();

            $table->enum('status_jadwal', [
                'tersedia',
                'penuh',
                'dibatalkan'
            ])->default('tersedia');

            $table->timestamps();

            $table->foreign('nip_dosen')
                ->references('nip')
                ->on('dosens')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_konsultasis');
    }
};