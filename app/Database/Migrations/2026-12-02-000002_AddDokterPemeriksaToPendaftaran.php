<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tambah kolom dokter_pemeriksa di tabel pendaftaran.
 *
 * Latar: catatan pemeriksaan ditulis dokter yang memeriksa, sedangkan
 * yang mengoperasikan aplikasi adalah petugas loket. Supaya sumber
 * catatan jelas, setiap kali status menjadi Selesai, nama dokter
 * pemeriksa wajib dicatat (teks bebas, mis. "dr. Sari Wijaya" atau
 * "drg. Budi Santoso" — prefix tidak dipaksa).
 *
 * Kolom nullable: pendaftaran lama yang sudah selesai sebelum kolom ini
 * ada tetap valid dengan nilai NULL ("belum dicatat"). Dua baris demo
 * yang sudah punya catatan (REG-20261120090001 Andi, REG-20261201090003
 * Budi) langsung ditambal nama dokternya supaya demo menunjukkan fitur
 * ini — penambalan hanya menyentuh dua nomor pendaftaran demo itu dan
 * hanya bila dokternya masih kosong.
 *
 * Tidak ada JOIN di migrasi ini, jadi tidak ada risiko collation seperti
 * pada migrasi 2026-12-02-000001.
 */
class AddDokterPemeriksaToPendaftaran extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('dokter_pemeriksa', 'pendaftaran')) {
            $this->forge->addColumn('pendaftaran', [
                'dokter_pemeriksa' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                    'after'      => 'catatan_pemeriksaan',
                ],
            ]);
        }

        // Tambal nama dokter untuk dua pendaftaran demo yang sudah punya
        // catatan — hanya bila masih kosong, supaya migrasi aman diulang.
        $this->db->query(
            "UPDATE pendaftaran SET dokter_pemeriksa = ? WHERE no_pendaftaran = ? AND dokter_pemeriksa IS NULL",
            ['dr. Ahmad Hidayat', 'REG-20261120090001']
        );
        $this->db->query(
            "UPDATE pendaftaran SET dokter_pemeriksa = ? WHERE no_pendaftaran = ? AND dokter_pemeriksa IS NULL",
            ['dr. Sari Wijaya', 'REG-20261201090003']
        );
    }

    public function down()
    {
        if ($this->db->fieldExists('dokter_pemeriksa', 'pendaftaran')) {
            $this->forge->dropColumn('pendaftaran', 'dokter_pemeriksa');
        }
    }
}
