<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $primaryKey = 'nip';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nip',
        'user_id',
        'nama_dosen',
        'email',
        'no_hp',
        'bidang_keahlian',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jadwal()
    {
        return $this->hasMany(JadwalKonsultasi::class, 'nip_dosen', 'nip');
    }

    public function mahasiswaBimbingan()
    {
        return $this->hasMany(PembimbingMahasiswa::class, 'nip_dosen', 'nip');
    }

    public function booking()
    {
        return $this->hasMany(BookingKonsultasi::class, 'nip_dosen', 'nip');
    }

    public function logbook()
    {
        return $this->hasMany(Logbook::class, 'nip_dosen', 'nip');
    }
}
