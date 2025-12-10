<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $table = 'pendaftarans';

    protected $fillable = [
        // Form1
        'nama_lengkap','tempat_lahir','tanggal_lahir','jenis_kelamin','jenjang','alamat',
        // Form2
        'no_kartu_keluarga','nama_ayah','nama_ibu','no_tlp',
        // Form3
        'akte_kelahiran','kartu_keluarga','ktp_ayah','ktp_bunda','pas_photo','surat_sehat','surat_pindah',
        // Form4
        'bukti_pembayaran',
        //admin_verifikasi
        'status'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];
}
