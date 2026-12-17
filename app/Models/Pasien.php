<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    use HasFactory;

    protected $table = 'pasiens';

    protected $fillable = [
        'no_rm',
        'nama_lengkap',
        'nik',
        'no_bpjs',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'no_hp',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    /**
     * Relasi ke kunjungan / pendaftaran (one-to-many)
     */
    public function pendaftarans()
    {
        return $this->hasMany(PendaftaranPasien::class, 'no_rm', 'no_rm');
    }

    /**
     * Hitung usia dari tanggal lahir
     */
    public function getUsiaAttribute(): ?string
    {
        if (!$this->tanggal_lahir) return null;
        return $this->tanggal_lahir->age . ' Th';
    }

    /**
     * Label jenis kelamin
     */
    public function getJenisKelaminLabelAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    /**
     * Generate nomor RM baru yang terjamin unik
     */
    public static function generateNoRm(): string
    {
        $year = now()->format('Y');
        $prefix = "RM-{$year}-";

        // Cari pasien terakhir berdasarkan format RM tahun ini
        $lastPasien = self::where('no_rm', 'like', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->first();

        $number = 1;
        if ($lastPasien) {
            $parts = explode('-', $lastPasien->no_rm);
            $lastNum = (int) end($parts);
            $number = $lastNum + 1;
        }

        $noRm = $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);

        // Pastikan nomor RM belum terpakai di database
        while (self::where('no_rm', $noRm)->exists()) {
            $number++;
            $noRm = $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);
        }

        return $noRm;
    }
}
