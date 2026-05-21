<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingKonsultasi extends Model
{
    protected $fillable = [
        'jadwal_konsultasi_id',
        'nim',
        'nip_dosen',
        'jenis_booking',
        'kategori_konsultasi',
        'topik',
        'keterangan',
        'status_booking',
        'alasan_penolakan',
    ];

    public function jadwal()
    {
        return $this->belongsTo(JadwalKonsultasi::class, 'jadwal_konsultasi_id');
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'nip_dosen', 'nip');
    }

    public function logbook()
    {
        return $this->hasOne(Logbook::class, 'booking_konsultasi_id', 'id');
    }
}