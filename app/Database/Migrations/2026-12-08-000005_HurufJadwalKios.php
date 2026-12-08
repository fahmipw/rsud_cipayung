<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Nomor antrean huruf per poli, jadwal dokter, dan kolom keluhan
 * untuk kios mandiri.
 *
 * - poliklinik.huruf (CHAR 1, unik): huruf awalan nomor antrean yang
 *   tampil (POL-001 -> A, POL-002 -> B, dst). nomor_antrian di database
 *   tetap INT; yang berubah hanya tampilannya ("A-001").
 * - pendaftaran.keluhan: keluhan pasien saat daftar (diisi kios; loket
 *   tidak wajib mengisi). Tampil di detail dan daftar tunggu dokter.
 * - jadwal_dokter: hari + jam praktik per dokter (satu dokter boleh
 *   punya beberapa hari; satu hari hanya sekali per dokter).
 */
class HurufJadwalKios extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('huruf', 'poliklinik')) {
            $this->forge->addColumn('poliklinik', [
                'huruf' => [
                    'type'       => 'CHAR',
                    'constraint' => 1,
                    'null'       => true,
                    'after'      => 'nama',
                ],
            ]);
        }

        // Huruf unik antar poli (NULL boleh lebih dari satu).
        $indeks = $this->db->query('SHOW INDEX FROM poliklinik')->getResultArray();
        $punyaUniqueHuruf = false;
        foreach ($indeks as $baris) {
            if (($baris['Key_name'] ?? '') === 'huruf' && (int) ($baris['Non_unique'] ?? 1) === 0) {
                $punyaUniqueHuruf = true;
            }
        }
        if (! $punyaUniqueHuruf) {
            $this->db->query('ALTER TABLE poliklinik ADD UNIQUE KEY huruf (huruf)');
        }

        // Backfill huruf berurutan sesuai urutan kode poli (A, B, C, ...).
        // Hanya isi yang masih kosong, supaya migrasi idempotent.
        $polis = $this->db->table('poliklinik')->orderBy('kode', 'ASC')->get()->getResultArray();
        $huruf = ord('A');
        foreach ($polis as $poli) {
            if (! empty($poli['huruf'])) {
                continue;
            }
            if ($huruf > ord('Z')) {
                break; // Lebih dari 26 poli: sisanya tanpa huruf (tampil nomor saja).
            }
            $this->db->table('poliklinik')->where('id', $poli['id'])
                ->update(['huruf' => chr($huruf)]);
            $huruf++;
        }

        if (! $this->db->fieldExists('keluhan', 'pendaftaran')) {
            $this->forge->addColumn('pendaftaran', [
                'keluhan' => [
                    'type' => 'TEXT',
                    'null' => true,
                    'after' => 'alergi',
                ],
            ]);
        }

        if (! $this->db->tableExists('jadwal_dokter')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'dokter_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'hari' => [
                    'type'       => 'ENUM',
                    'constraint' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
                ],
                'jam_mulai' => [
                    'type' => 'TIME',
                ],
                'jam_selesai' => [
                    'type' => 'TIME',
                ],
                'aktif' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['dokter_id', 'hari']);
            $this->forge->createTable('jadwal_dokter');

            // Hapus jadwal bila dokternya dihapus (FK, bila belum ada).
            $fk = $this->db->query(
                "SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'jadwal_dokter'
                 AND CONSTRAINT_TYPE = 'FOREIGN KEY' AND CONSTRAINT_NAME = 'jadwal_dokter_dokter_id_foreign'"
            )->getRow();
            if (! $fk) {
                $this->db->query('ALTER TABLE jadwal_dokter ADD CONSTRAINT jadwal_dokter_dokter_id_foreign FOREIGN KEY (dokter_id) REFERENCES dokter(id) ON DELETE CASCADE ON UPDATE CASCADE');
            }
        }
    }

    public function down()
    {
        $this->forge->dropTable('jadwal_dokter', true);
        if ($this->db->fieldExists('keluhan', 'pendaftaran')) {
            $this->forge->dropColumn('pendaftaran', ['keluhan']);
        }
        if ($this->db->fieldExists('huruf', 'poliklinik')) {
            $this->forge->dropColumn('poliklinik', ['huruf']);
        }
    }
}
