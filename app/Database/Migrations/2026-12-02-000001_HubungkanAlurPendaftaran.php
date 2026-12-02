<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Menghubungkan alur pendaftaran dengan data pasien dan poliklinik:
 * - Tabel master `poliklinik` (kode, nama, aktif) — satu sumber kebenaran
 *   untuk daftar poli, menggantikan opsi yang ditulis manual di form.
 * - `pendaftaran.nik` + `pendaftaran.kunjungan_id`: pendaftaran menunjuk ke
 *   baris kunjungan di tabel `pasien`, supaya pendaftaran otomatis masuk
 *   riwayat kunjungan, Top 5, laporan pasien, dan portal pasien.
 * - `pendaftaran.catatan_pemeriksaan`: catatan saat status menjadi selesai.
 *
 * Backfill: nik diambil dari tabel pasien lewat no_rm; kunjungan_id dicocokkan
 * ke baris pasien dengan nik + tanggal kunjungan yang sama dengan tanggal
 * pendaftaran. Migrasi ini hanya memakai JOIN biasa (bukan ROW_NUMBER).
 */
class HubungkanAlurPendaftaran extends Migration
{
    public function up()
    {
        // 1) Tabel master poliklinik
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'kode' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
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
        $this->forge->addUniqueKey('kode');
        $this->forge->createTable('poliklinik');

        // Nama standar: sama dengan yang dipakai data demo + laporan
        // (Poli Umum / Poli Gigi / Poli Anak), bukan nama lama di form
        // (Poli Mata / Poli Penyakit Dalam).
        $sekarang = date('Y-m-d H:i:s');
        $this->db->table('poliklinik')->insertBatch([
            ['kode' => 'POL-001', 'nama' => 'Poli Umum',         'aktif' => 1, 'created_at' => $sekarang, 'updated_at' => $sekarang],
            ['kode' => 'POL-002', 'nama' => 'Poli Gigi',         'aktif' => 1, 'created_at' => $sekarang, 'updated_at' => $sekarang],
            ['kode' => 'POL-003', 'nama' => 'Poli Anak',         'aktif' => 1, 'created_at' => $sekarang, 'updated_at' => $sekarang],
        ]);

        // 2) Kolom baru di pendaftaran
        $this->forge->addColumn('pendaftaran', [
            'nik' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'after'      => 'no_rm',
            ],
            'kunjungan_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'nik',
            ],
            'catatan_pemeriksaan' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'nama_poliklinik',
            ],
        ]);
        $this->db->query('CREATE INDEX idx_pendaftaran_nik ON pendaftaran(nik)');

        // 3) Backfill nik dari tabel pasien lewat no_rm
        // (satu no_rm selalu punya satu nik yang sama).
        $this->db->query('
            UPDATE pendaftaran p
            INNER JOIN pasien s ON s.no_rm = p.no_rm
            SET p.nik = s.nik
            WHERE p.nik IS NULL
        ');

        // 4) Backfill kunjungan_id: baris pasien dengan nik + tanggal
        // kunjungan yang sama dengan tanggal pendaftaran.
        $this->db->query('
            UPDATE pendaftaran p
            INNER JOIN pasien s
                ON s.nik = p.nik
                AND s.tgl_kunjungan = DATE(p.tanggal_pendaftaran)
            SET p.kunjungan_id = s.id
            WHERE p.kunjungan_id IS NULL
        ');

        // 5) Pendaftaran yang belum ketemu baris kunjungannya (tanggal
        // kunjungannya belum pernah dicatat di tabel pasien): buatkan
        // baris kunjungannya, supaya semua pendaftaran terhubung —
        // sama seperti yang dilakukan Pendaftaran::store untuk
        // pendaftaran baru.
        $tanpaKunjungan = $this->db->query('
            SELECT id, nama_pasien, no_rm, nik, DATE(tanggal_pendaftaran) AS tgl
            FROM pendaftaran
            WHERE kunjungan_id IS NULL AND nik IS NOT NULL
        ')->getResultArray();
        foreach ($tanpaKunjungan as $p) {
            $this->db->table('pasien')->insert([
                'nama_pasien'   => $p['nama_pasien'],
                'no_rm'         => $p['no_rm'],
                'nik'           => $p['nik'],
                'tgl_kunjungan' => $p['tgl'],
            ]);
            $this->db->table('pendaftaran')
                ->where('id', $p['id'])
                ->update(['kunjungan_id' => $this->db->insertID()]);
        }
    }

    public function down()
    {
        $this->db->query('DROP INDEX idx_pendaftaran_nik ON pendaftaran');
        $this->forge->dropColumn('pendaftaran', ['nik', 'kunjungan_id', 'catatan_pemeriksaan']);
        $this->forge->dropTable('poliklinik', true);
    }
}
