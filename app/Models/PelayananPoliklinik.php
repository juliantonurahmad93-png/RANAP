<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PelayananPoliklinik extends Model
{
    protected $fillable = [
        'nama_poli',
        'dokter_bertugas',
        'tarif_praktek',
    ];
}
