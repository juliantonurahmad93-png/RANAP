<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendaftaranPasien extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran_pasien';

    protected $fillable = [
        'no_antrian',
        'no_rm',
        'jenis_kunjungan',
        'poli_tujuan',
        'keluhan_utama',
        'status_bpjs',
        'status_antrean',
        'tanggal_kunjungan',
        'waktu_berobat',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
        'waktu_berobat'     => 'datetime',
    ];

    /**
     * Relasi ke data master pasien
     */
    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'no_rm', 'no_rm');
    }

    /**
     * Akses data pasien langsung via relasi (shortcut)
     */
    public function getNamaLengkapAttribute(): ?string
    {
        return $this->pasien?->nama_lengkap;
    }

    /**
     * Generate nomor antrian baru yang terjamin unik per tanggal kunjungan
     */
    public static function generateNoAntrian(string $poli, ?string $tanggal = null): string
    {
        $prefix = match (true) {
            str_contains(strtolower($poli), 'ugd') => 'UGD',
            str_contains(strtolower($poli), 'gigi') => 'B',
            str_contains(strtolower($poli), 'kia') || str_contains(strtolower($poli), 'kb') => 'C',
            default => 'A',
        };

        $date = $tanggal ?? now()->toDateString();

        // Cari nomor antrian terakhir dengan prefix tersebut pada tanggal kunjungan
        $lastQueue = self::whereDate('tanggal_kunjungan', $date)
            ->where('no_antrian', 'like', $prefix . '-%')
            ->orderBy('id', 'desc')
            ->first();

        $number = 1;
        if ($lastQueue) {
            $parts = explode('-', $lastQueue->no_antrian);
            $lastNum = (int) end($parts);
            $number = $lastNum + 1;
        }

        $noAntrian = $prefix . '-' . str_pad($number, 3, '0', STR_PAD_LEFT);

        // Pastikan nomor antrian belum pernah dipakai pada tanggal tersebut
        while (self::whereDate('tanggal_kunjungan', $date)->where('no_antrian', $noAntrian)->exists()) {
            $number++;
            $noAntrian = $prefix . '-' . str_pad($number, 3, '0', STR_PAD_LEFT);
        }

        return $noAntrian;
    }

    /**
     * Scope filter berdasarkan tanggal
     */
    public function scopeTanggal($query, $tanggal)
    {
        return $query->whereDate('tanggal_kunjungan', $tanggal);
    }

    /**
     * Scope: hanya kunjungan hari ini
     */
    public function scopeHariIni($query)
    {
        return $query->whereDate('tanggal_kunjungan', now()->toDateString());
    }

    /**
     * Scope filter berdasarkan poli
     */
    public function scopeByPoli($query, ?string $poli)
    {
        if ($poli && $poli !== 'semua') {
            return $query->where('poli_tujuan', $poli);
        }
        return $query;
    }
}
