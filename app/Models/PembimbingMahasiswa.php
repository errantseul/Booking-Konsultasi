<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembimbingMahasiswa extends Model
{
    protected $fillable = [
        'nim',
        'nip_dosen',
        'jenis_pembimbing',
        'tahun_akademik',
        'status',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'nip_dosen', 'nip');
    }
}
