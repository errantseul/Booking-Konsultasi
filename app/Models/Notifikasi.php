<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasis';

    protected $fillable = [
        'user_id',
        'judul',
        'pesan',
        'link',
        'dibaca',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}