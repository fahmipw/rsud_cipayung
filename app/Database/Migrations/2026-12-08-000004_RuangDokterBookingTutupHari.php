<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Ruang Dokter + SOAP + status Diperiksa, Booking + Check-In,
 * dan Tutup Hari (arsip harian).
 *
 * - pendaftaran.status: tambah 'diperiksa'. Alur baru:
 *   menunggu -> dipanggil/terlewat/batal; dipanggil -> diperiksa/
 *   selesai/terlewat/batal; diperiksa -> selesai/batal (tidak bisa
 *   terlewat, pasien sudah di tangan dokter); terlewat -> dipanggil/
 *   batal. Transisi dijaga di PendaftaranModel::updateStatus.
 * - pendaftaran.no_hp + alergi: kontak dan alergi pasien, tampil di
 *   detail, portal, dan banner ruang dokter.
 * - dokter.kode_poliklinik + ruangan: dokter ditautkan ke satu poli
 *   dan ruangan, dipakai Ruang Dokter untuk memfilter antreannya.
 * - pemeriksaan: satu baris SOAP per pendaftaran (unique
 *   pendaftaran_id) — S, O, A (diagnosis), P (resep/rencana).
 * - booking: janji temu (BKG-YYYYMMDD-001 per hari) yang bisa
 *   check-in menjadi pendaftaran hari itu.
 * - arsip_harian: satu baris per tanggal penutupan operasional.
 * - Perbaikan tabel `dokter` dari round sebelumnya: tabel hasil
 *   dump kehilangan PRIMARY KEY, UNIQUE kode_dokter, dan
 *   AUTO_INCREMENT pada id (dokter baru tersimpan dengan id 0) —
 *   diperbaiki di sini bila belum ada.
 */
class RuangDokterBookingTutupHari extends Migration
{
    public function up()
    {
        // Perbaikan tabel dokter (lihat docblock): kunci + AI hilang
        // di tabel hasil dump. Cek dulu supaya migrasi idempotent.
        $indeks = $this->db->query('SHOW INDEX FROM dokter')->getResultArray();
        $punyaPk = false;
        $punyaUniqueKode = false;
        foreach ($indeks as $baris) {
            if (($baris['Key_name'] ?? '') === 'PRIMARY') {
                $punyaPk = true;
            }
            if (($baris['Key_name'] ?? '') === 'kode_dokter' && (int) ($baris['Non_unique'] ?? 1) === 0) {
                $punyaUniqueKode = true;
            }
        }
        if (! $punyaPk) {
            $this->db->query('ALTER TABLE dokter ADD PRIMARY KEY (id)');
        }
        if (! $punyaUniqueKode) {
            $this->db->query('ALTER TABLE dokter ADD UNIQUE KEY kode_dokter (kode_dokter)');
        }
        $this->db->query('ALTER TABLE dokter MODIFY id INT UNSIGNED NOT NULL AUTO_INCREMENT');

        // Status: ENUM perlu ditulis ulang lengkap supaya 'diperiksa'
        // masuk daftar nilai yang diizinkan.
        $this->db->query("ALTER TABLE pendaftaran MODIFY status ENUM('menunggu','dipanggil','diperiksa','terlewat','selesai','batal') NOT NULL DEFAULT 'menunggu'");

        if (! $this->db->fieldExists('no_hp', 'pendaftaran')) {
            $this->forge->addColumn('pendaftaran', [
                'no_hp' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => true,
                    'after'      => 'nik',
                ],
            ]);
        }

        if (! $this->db->fieldExists('alergi', 'pendaftaran')) {
            $this->forge->addColumn('pendaftaran', [
                'alergi' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'no_hp',
                ],
            ]);
        }

        if (! $this->db->fieldExists('kode_poliklinik', 'dokter')) {
            $this->forge->addColumn('dokter', [
                'kode_poliklinik' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => true,
                    'after'      => 'spesialisasi',
                ],
            ]);
        }

        if (! $this->db->fieldExists('ruangan', 'dokter')) {
            $this->forge->addColumn('dokter', [
                'ruangan' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'null'       => true,
                    'after'      => 'kode_poliklinik',
                ],
            ]);
        }

        if (! $this->db->tableExists('pemeriksaan')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'pendaftaran_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'no_pendaftaran' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                ],
                'nama_dokter' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'soap_s' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'soap_o' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'soap_a' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'soap_p' => [
                    'type' => 'TEXT',
                    'null' => true,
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
            $this->forge->addUniqueKey('pendaftaran_id');
            $this->forge->createTable('pemeriksaan');
        }

        if (! $this->db->tableExists('booking')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'kode_booking' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 30,
                ],
                'nama_pasien' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'nik' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 16,
                ],
                'no_rm' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'null'       => true,
                ],
                'tanggal_booking' => [
                    'type' => 'DATE',
                ],
                'kode_poliklinik' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                ],
                'nama_poliklinik' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'jam' => [
                    'type' => 'TIME',
                    'null' => true,
                ],
                'tanggal_lahir' => [
                    'type' => 'DATE',
                ],
                'alamat' => [
                    'type' => 'TEXT',
                ],
                'jenis_kelamin' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 1,
                    'default'    => 'L',
                ],
                'keluhan' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'no_hp' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => true,
                ],
                'status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['terjadwal', 'check-in', 'batal'],
                    'default'    => 'terjadwal',
                ],
                'pendaftaran_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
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
            $this->forge->addUniqueKey('kode_booking');
            $this->forge->createTable('booking');
        }

        if (! $this->db->tableExists('arsip_harian')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'tanggal' => [
                    'type' => 'DATE',
                ],
                'total_pendaftaran' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
                'selesai' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
                'dibatalkan' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('tanggal');
            $this->forge->createTable('arsip_harian');
        }
    }

    public function down()
    {
        $this->db->query("ALTER TABLE pendaftaran MODIFY status ENUM('menunggu','dipanggil','terlewat','selesai','batal') NOT NULL DEFAULT 'menunggu'");
        $this->forge->dropTable('arsip_harian', true);
        $this->forge->dropTable('booking', true);
        $this->forge->dropTable('pemeriksaan', true);
        if ($this->db->fieldExists('ruangan', 'dokter')) {
            $this->forge->dropColumn('dokter', ['ruangan']);
        }
        if ($this->db->fieldExists('kode_poliklinik', 'dokter')) {
            $this->forge->dropColumn('dokter', ['kode_poliklinik']);
        }
        if ($this->db->fieldExists('alergi', 'pendaftaran')) {
            $this->forge->dropColumn('pendaftaran', ['alergi']);
        }
        if ($this->db->fieldExists('no_hp', 'pendaftaran')) {
            $this->forge->dropColumn('pendaftaran', ['no_hp']);
        }
    }
}
