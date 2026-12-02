<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Master data poliklinik. Idempotent: baris yang sudah ada dilewati.
 * Nama memakai standar yang sama dengan data demo + laporan
 * (Poli Umum / Poli Gigi / Poli Anak).
 */
class PoliklinikSeeder extends Seeder
{
    public function run()
    {
        $sekarang = date('Y-m-d H:i:s');
        $polis = [
            ['kode' => 'POL-001', 'nama' => 'Poli Umum', 'aktif' => 1],
            ['kode' => 'POL-002', 'nama' => 'Poli Gigi', 'aktif' => 1],
            ['kode' => 'POL-003', 'nama' => 'Poli Anak', 'aktif' => 1],
        ];

        foreach ($polis as $poli) {
            if (! $this->db->table('poliklinik')->where('kode', $poli['kode'])->get()->getRow()) {
                $poli['created_at'] = $sekarang;
                $poli['updated_at'] = $sekarang;
                $this->db->table('poliklinik')->insert($poli);
            }
        }
    }
}
