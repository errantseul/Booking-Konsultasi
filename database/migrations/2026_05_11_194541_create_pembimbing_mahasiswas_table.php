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
       Schema::create('pembimbing_mahasiswas', function (Blueprint $table) {
    $table->id();

    $table->string('nim', 20);
    $table->string('nip_dosen', 30);

    $table->enum('jenis_pembimbing', [
        'pa',
        'pembimbing_1',
        'pembimbing_2'
    ]);

    $table->string('tahun_akademik')->nullable();
    $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');

    $table->timestamps();

    $table->foreign('nim')
        ->references('nim')
        ->on('mahasiswas')
        ->cascadeOnDelete();

    $table->foreign('nip_dosen')
        ->references('nip')
        ->on('dosens')
        ->cascadeOnDelete();

    $table->unique(['nim', 'jenis_pembimbing', 'tahun_akademik']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembimbing_mahasiswas');
    }
};
