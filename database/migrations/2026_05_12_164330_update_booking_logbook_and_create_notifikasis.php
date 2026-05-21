<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE booking_konsultasis 
            MODIFY status_booking ENUM(
                'menunggu',
                'disetujui',
                'sedang_bimbingan',
                'ditolak',
                'selesai',
                'dibatalkan'
            ) DEFAULT 'menunggu'
        ");

        Schema::table('booking_konsultasis', function (Blueprint $table) {
            if (!Schema::hasColumn('booking_konsultasis', 'kategori_konsultasi')) {
                $table->enum('kategori_konsultasi', ['ta', 'magang', 'pa'])
                    ->nullable()
                    ->after('jenis_booking');
            }
        });

        Schema::table('logbooks', function (Blueprint $table) {
            if (!Schema::hasColumn('logbooks', 'catatan_dosen')) {
                $table->text('catatan_dosen')->nullable()->after('uraian');
            }
        });

        Schema::create('notifikasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('judul');
            $table->text('pesan');
            $table->string('link')->nullable();
            $table->boolean('dibaca')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasis');

        Schema::table('logbooks', function (Blueprint $table) {
            if (Schema::hasColumn('logbooks', 'catatan_dosen')) {
                $table->dropColumn('catatan_dosen');
            }
        });

        Schema::table('booking_konsultasis', function (Blueprint $table) {
            if (Schema::hasColumn('booking_konsultasis', 'kategori_konsultasi')) {
                $table->dropColumn('kategori_konsultasi');
            }
        });

        DB::statement("
            ALTER TABLE booking_konsultasis 
            MODIFY status_booking ENUM(
                'menunggu',
                'disetujui',
                'ditolak',
                'selesai',
                'dibatalkan'
            ) DEFAULT 'menunggu'
        ");
    }
};