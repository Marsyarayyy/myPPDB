<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingPageSetting extends Model
{
    protected $fillable = [
        'judul',
        'deskripsi',
        'pendaftaran_dibuka_dari',
        'pendaftaran_dibuka_sampai',
        'syarat_pendaftaran',
    ];

    protected $casts = [
        'syarat_pendaftaran' => 'array',
        'pendaftaran_dibuka_dari' => 'date',
        'pendaftaran_dibuka_sampai' => 'date',
    ];
}
