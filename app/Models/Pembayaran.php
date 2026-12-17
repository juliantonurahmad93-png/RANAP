<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_nota',
        'pendaftaran_pasien_id',
        'no_rm',
        'nama_pasien',
        'total_poli',
        'total_obat',
        'total_layanan_tambahan',
        'subtotal',
        'diskon',
        'total_bayar',
        'jumlah_dibayar',
        'kembalian',
        'metode_pembayaran',
        'status_pembayaran',
        'kasir_name',
        'catatan',
        'waktu_keluar',
    ];

    protected $casts = [
        'waktu_keluar' => 'datetime',
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(PendaftaranPasien::class, 'pendaftaran_pasien_id');
    }

    public function details()
    {
        return $this->hasMany(PembayaranDetail::class, 'pembayaran_id');
    }

    public static function generateNoNota(): string
    {
        $today = now()->format('Ymd');
        $count = self::whereDate('created_at', now()->toDateString())->count() + 1;
        return 'INV-' . $today . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}
