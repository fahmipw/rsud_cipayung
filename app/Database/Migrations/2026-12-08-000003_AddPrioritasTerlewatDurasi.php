<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tiket antrean + jalur prioritas + status Terlewat + durasi per poli.
 *
 * - pendaftaran.status: tambah 'terlewat' ke ENUM. Alur baru:
 *   menunggu -> dipanggil -> selesai; menunggu/dipanggil -> terlewat
 *   (pasien dipanggil tapi tidak datang); terlewat -> dipanggil lagi
 *   atau batal. Transisi dijaga di PendaftaranModel::updateStatus.
 * - pendaftaran.prioritas: 1 = jalur prioritas (lansia >=60 thn, ibu
 *   hamil, disabilitas). Dipanggil lebih dulu dari pasien reguler
 *   (lihat PendaftaranModel::panggilBerikutnya).
 * - poliklinik.durasi_rata_rata: menit per pasien, dipakai untuk
 *   estimasi waktu tunggu di tiket antrean (default 15 menit).
 */
class AddPrioritasTerlewatDurasi extends Migration
{
    public function up()
    {
        // Status: ENUM perlu ditulis ulang lengkap supaya 'terlewat'
        // masuk daftar nilai yang diizinkan.
        $this->db->query("ALTER TABLE pendaftaran MODIFY status ENUM('menunggu','dipanggil','terlewat','selesai','batal') NOT NULL DEFAULT 'menunggu'");

        if (! $this->db->fieldExists('prioritas', 'pendaftaran')) {
            $this->forge->addColumn('pendaftaran', [
                'prioritas' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                    'null'       => false,
                    'after'      => 'status',
                ],
            ]);
        }

        if (! $this->db->fieldExists('durasi_rata_rata', 'poliklinik')) {
            $this->forge->addColumn('poliklinik', [
                'durasi_rata_rata' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 15,
                    'null'       => false,
                    'after'      => 'nama',
                ],
            ]);
        }
    }

    public function down()
    {
        $this->db->query("ALTER TABLE pendaftaran MODIFY status ENUM('menunggu','dipanggil','selesai','batal') NOT NULL DEFAULT 'menunggu'");
        $this->forge->dropColumn('pendaftaran', ['prioritas']);
        $this->forge->dropColumn('poliklinik', ['durasi_rata_rata']);
    }
}
