<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalKonsultasi extends Model
{
    protected $fillable = [
        'nip_dosen',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'kuota',
        'mode',
        'lokasi',
        'status_jadwal',
    ];

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'nip_dosen', 'nip');
    }

    public function booking()
    {
        return $this->hasMany(BookingKonsultasi::class);
    }
}
