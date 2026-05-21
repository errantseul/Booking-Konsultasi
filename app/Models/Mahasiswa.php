<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $primaryKey = 'nim';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nim',
        'user_id',
        'nama_mahasiswa',
        'kelas',
        'semester',
        'prodi',
        'angkatan',
        'no_hp',
        'email',
        'status',
        'status_magang',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pembimbing()
    {
        return $this->hasMany(PembimbingMahasiswa::class, 'nim', 'nim');
    }

    public function booking()
    {
        return $this->hasMany(BookingKonsultasi::class, 'nim', 'nim');
    }

    public function logbook()
    {
        return $this->hasMany(Logbook::class, 'nim', 'nim');
    }
}