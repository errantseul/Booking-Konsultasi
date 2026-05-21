<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Logbook extends Model
{
    protected $table = 'logbooks';
    protected $fillable = [
    'booking_konsultasi_id',
    'nim',
    'nip_dosen',
    'jenis_logbook',
    'tanggal',
    'subjek',
    'uraian',
    'catatan_dosen',
    'presensi',
    'status_logbook',
];

    public function booking()
    {
        return $this->belongsTo(BookingKonsultasi::class, 'booking_konsultasi_id', 'id');
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'nip_dosen', 'nip');
    }
}
