<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Nomor antrian + status pendaftaran.
 *
 * - nomor_antrian: nomor urut per poliklinik per hari (1, 2, 3, ...),
 *   dihitung saat pendaftaran dibuat (lihat PendaftaranModel::
 *   nomorAntrianBerikutnya). NULL untuk pendaftaran lama.
 * - status: menunggu -> dipanggil -> selesai; batal dari
 *   menunggu/dipanggil. Transisi dijaga di PendaftaranModel::
 *   updateStatus.
 */
class AddAntrianToPendaftaran extends Migration
{
    public function up()
    {
        $this->forge->addColumn('pendaftaran', [
            'nomor_antrian' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'no_pendaftaran',
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['menunggu', 'dipanggil', 'selesai', 'batal'],
                'default'    => 'menunggu',
                'null'       => false,
                'after'      => 'nomor_antrian',
            ],
        ]);

        // Mempercepat pencarian nomor antrian terbesar per poli per hari.
        $this->db->query('CREATE INDEX idx_pendaftaran_antrian ON pendaftaran(kode_poliklinik, tanggal_pendaftaran)');

        // Beri nomor antrian pada pendaftaran lama: urut per poli per hari
        // berdasarkan waktu pendaftaran, supaya data lama tetap tampil rapi.
        $this->db->query('UPDATE pendaftaran p JOIN (SELECT id, ROW_NUMBER() OVER (PARTITION BY kode_poliklinik, DATE(tanggal_pendaftaran) ORDER BY tanggal_pendaftaran, id) AS rn FROM pendaftaran) r ON r.id = p.id SET p.nomor_antrian = r.rn');
    }

    public function down()
    {
        $this->db->query('DROP INDEX idx_pendaftaran_antrian ON pendaftaran');
        $this->forge->dropColumn('pendaftaran', ['nomor_antrian', 'status']);
    }
}
