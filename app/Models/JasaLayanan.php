<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JasaLayanan extends Model
{
    use HasFactory;

    protected $table = 'jasa_layanans';

    protected $fillable = [
        'kode_layanan',
        'nama_layanan',
        'kategori',
        'tarif',
        'satuan',
        'keterangan',
        'is_aktif',
    ];

    protected $casts = [
        'tarif' => 'integer',
        'is_aktif' => 'boolean',
    ];

    /**
     * Helper to automatically generate the next Kode Layanan (e.g. JSA-001)
     */
    public static function generateKodeLayanan(): string
    {
        $last = self::orderBy('id', 'desc')->first();
        $nextNumber = 1;
        if ($last && preg_match('/JSA-(\d+)/', $last->kode_layanan, $matches)) {
            $nextNumber = intval($matches[1]) + 1;
        } else {
            $nextNumber = self::count() + 1;
        }

        $code = 'JSA-' . str_pad((string)$nextNumber, 3, '0', STR_PAD_LEFT);
        while (self::where('kode_layanan', $code)->exists()) {
            $nextNumber++;
            $code = 'JSA-' . str_pad((string)$nextNumber, 3, '0', STR_PAD_LEFT);
        }

        return $code;
    }
}
