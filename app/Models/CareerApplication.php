<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerApplication extends Model
{
    protected $fillable = [
        'posisi',
        'nama_lengkap',
        'nama_panggilan',
        'alamat_domisili',
        'agama',
        'whatsapp',
        'email',
        'sim_c',
        'kendaraan_pribadi',
        'laptop_pribadi',
        'test_strength',
        'test_iq',
        'test_disc',
        'test_personality',
        'test_colorblind',
        'lama_pengalaman',
        'surat_pengalaman',
        'status',
    ];
}
