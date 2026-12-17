<?php

namespace Database\Seeders;

use App\Models\JasaLayanan;
use Illuminate\Database\Seeder;

class JasaLayananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'kode_layanan' => 'JSA-001',
                'nama_layanan' => 'Surat Keterangan Sehat (KIR Dokter)',
                'kategori' => 'Surat & Administrasi',
                'tarif' => 20000,
                'satuan' => 'Per Surat',
                'keterangan' => 'Pemeriksaan fisik dan pembuatan surat keterangan berbadan sehat.',
                'is_aktif' => true,
            ],
            [
                'kode_layanan' => 'JSA-002',
                'nama_layanan' => 'Cek Gula Darah Sewaktu (GDS)',
                'kategori' => 'Laboratorium & Diagnostik',
                'tarif' => 15000,
                'satuan' => 'Per Pemeriksaan',
                'keterangan' => 'Pemeriksaan kadar glukosa darah dengan tes cepat.',
                'is_aktif' => true,
            ],
            [
                'kode_layanan' => 'JSA-003',
                'nama_layanan' => 'Cek Kolesterol Total',
                'kategori' => 'Laboratorium & Diagnostik',
                'tarif' => 25000,
                'satuan' => 'Per Pemeriksaan',
                'keterangan' => 'Pemeriksaan profil lipid kolesterol total.',
                'is_aktif' => true,
            ],
            [
                'kode_layanan' => 'JSA-004',
                'nama_layanan' => 'Cek Asam Urat (Uric Acid)',
                'kategori' => 'Laboratorium & Diagnostik',
                'tarif' => 20000,
                'satuan' => 'Per Pemeriksaan',
                'keterangan' => 'Pemeriksaan kadar asam urat darah.',
                'is_aktif' => true,
            ],
            [
                'kode_layanan' => 'JSA-005',
                'nama_layanan' => 'Tindakan Jahit Luka (Hecting 1-5 Jahitan)',
                'kategori' => 'Tindakan Medis',
                'tarif' => 50000,
                'satuan' => 'Per Tindakan',
                'keterangan' => 'Penjahitan luka robek ringan/sedang termasuk anestesi lokal.',
                'is_aktif' => true,
            ],
            [
                'kode_layanan' => 'JSA-006',
                'nama_layanan' => 'Angkat Jahitan (Aff Hecting)',
                'kategori' => 'Tindakan Medis',
                'tarif' => 20000,
                'satuan' => 'Per Tindakan',
                'keterangan' => 'Pengangkatan benang jahitan luka dan pembersihan luka.',
                'is_aktif' => true,
            ],
            [
                'kode_layanan' => 'JSA-007',
                'nama_layanan' => 'Terapi Inhalasi / Nebulizer',
                'kategori' => 'Tindakan Medis',
                'tarif' => 35000,
                'satuan' => 'Per Sesi',
                'keterangan' => 'Terapi penguapan saluran nafas untuk sesak nafas / asma.',
                'is_aktif' => true,
            ],
            [
                'kode_layanan' => 'JSA-008',
                'nama_layanan' => 'Rekam Jantung (EKG 12 Lead)',
                'kategori' => 'Laboratorium & Diagnostik',
                'tarif' => 45000,
                'satuan' => 'Per Pemeriksaan',
                'keterangan' => 'Pemeriksaan elektrokardiogram aktivitas listrik jantung.',
                'is_aktif' => true,
            ],
            [
                'kode_layanan' => 'JSA-009',
                'nama_layanan' => 'Pembersihan Karang Gigi (Scaling 1 Rahang)',
                'kategori' => 'Pelayanan Gigi',
                'tarif' => 60000,
                'satuan' => 'Per Tindakan',
                'keterangan' => 'Pembersihan karang dan plak gigi profesional.',
                'is_aktif' => true,
            ],
            [
                'kode_layanan' => 'JSA-010',
                'nama_layanan' => 'Cabut Gigi Anak (Susu)',
                'kategori' => 'Pelayanan Gigi',
                'tarif' => 30000,
                'satuan' => 'Per Gigi',
                'keterangan' => 'Ekstraksi gigi susu dengan anestesi topikal / infiltrasi.',
                'is_aktif' => true,
            ],
            [
                'kode_layanan' => 'JSA-011',
                'nama_layanan' => 'Suntik KB 1 Bulan / 3 Bulan',
                'kategori' => 'KIA & Kebidanan',
                'tarif' => 25000,
                'satuan' => 'Per Tindakan',
                'keterangan' => 'Pelayanan suntik kontrasepsi hormonal.',
                'is_aktif' => true,
            ],
            [
                'kode_layanan' => 'JSA-012',
                'nama_layanan' => 'Pemasangan Kateter Urine',
                'kategori' => 'Gawat Darurat / UGD',
                'tarif' => 40000,
                'satuan' => 'Per Tindakan',
                'keterangan' => 'Pemasangan foley catheter untuk retensi urin.',
                'is_aktif' => true,
            ],
        ];

        foreach ($services as $service) {
            JasaLayanan::firstOrCreate(
                ['kode_layanan' => $service['kode_layanan']],
                $service
            );
        }
    }
}
