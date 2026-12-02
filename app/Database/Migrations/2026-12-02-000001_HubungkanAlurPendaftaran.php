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
 *
 * Catatan collation: database yang dibuat dari dump lama bisa punya collation
 * campuran (mis. `pasien` utf8mb4_0900_ai_ci, `pendaftaran`
 * utf8mb4_general_ci). MySQL menolak membandingkan dua kolom dengan
 * collation berbeda ("Illegal mix of collations"), jadi kedua JOIN backfill
 * memakai COLLATE eksplisit. up() juga dibuat idempotent: kalau migrasi
 * pernah gagal di tengah jalan (tabel/kolom sudah terbuat tapi migrasi belum
 * tercatat), jalankan lagi `php spark migrate` dan ia akan lanjut dari
 * langkah yang belum selesai, bukan mengulang dari awal.
 */
class HubungkanAlurPendaftaran extends Migration
{
    public function up()
    {
        // 1) Tabel master poliklinik (lewati kalau sudah ada — mis. dari
        // migrasi sebelumnya yang gagal di tengah jalan).
        if (! $this->db->tableExists('poliklinik')) {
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
        }

        // Nama standar: sama dengan yang dipakai data demo + laporan
        // (Poli Umum / Poli Gigi / Poli Anak), bukan nama lama di form
        // (Poli Mata / Poli Penyakit Dalam). Masukkan hanya yang belum ada.
        $sekarang = date('Y-m-d H:i:s');
        $poliStandar = [
            ['kode' => 'POL-001', 'nama' => 'Poli Umum'],
            ['kode' => 'POL-002', 'nama' => 'Poli Gigi'],
            ['kode' => 'POL-003', 'nama' => 'Poli Anak'],
        ];
        foreach ($poliStandar as $poli) {
            $ada = $this->db->table('poliklinik')->where('kode', $poli['kode'])->countAllResults();
            if ($ada === 0) {
                $this->db->table('poliklinik')->insert([
                    'kode'       => $poli['kode'],
                    'nama'       => $poli['nama'],
                    'aktif'      => 1,
                    'created_at' => $sekarang,
                    'updated_at' => $sekarang,
                ]);
            }
        }

        // 2) Kolom baru di pendaftaran — tambah hanya yang belum ada.
        $kolomBaru = [];
        if (! $this->db->fieldExists('nik', 'pendaftaran')) {
            $kolomBaru['nik'] = [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'after'      => 'no_rm',
            ];
        }
        if (! $this->db->fieldExists('kunjungan_id', 'pendaftaran')) {
            $kolomBaru['kunjungan_id'] = [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'nik',
            ];
        }
        if (! $this->db->fieldExists('catatan_pemeriksaan', 'pendaftaran')) {
            $kolomBaru['catatan_pemeriksaan'] = [
                'type'  => 'TEXT',
                'null'  => true,
                'after' => 'nama_poliklinik',
            ];
        }
        if (! empty($kolomBaru)) {
            $this->forge->addColumn('pendaftaran', $kolomBaru);
        }
        $indeks = $this->db->query("SHOW INDEX FROM pendaftaran WHERE Key_name = 'idx_pendaftaran_nik'")->getResult();
        if (empty($indeks)) {
            $this->db->query('CREATE INDEX idx_pendaftaran_nik ON pendaftaran(nik)');
        }

        // 3) Backfill nik dari tabel pasien lewat no_rm
        // (satu no_rm selalu punya satu nik yang sama).
        // COLLATE eksplisit: DB lama bisa punya collation campuran.
        $this->db->query('
            UPDATE pendaftaran p
            INNER JOIN pasien s ON s.no_rm = p.no_rm COLLATE utf8mb4_general_ci
            SET p.nik = s.nik
            WHERE p.nik IS NULL
        ');

        // 4) Backfill kunjungan_id: baris pasien dengan nik + tanggal
        // kunjungan yang sama dengan tanggal pendaftaran.
        $this->db->query('
            UPDATE pendaftaran p
            INNER JOIN pasien s
                ON s.nik = p.nik COLLATE utf8mb4_general_ci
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
        $indeks = $this->db->query("SHOW INDEX FROM pendaftaran WHERE Key_name = 'idx_pendaftaran_nik'")->getResult();
        if (! empty($indeks)) {
            $this->db->query('DROP INDEX idx_pendaftaran_nik ON pendaftaran');
        }
        $kolom = [];
        foreach (['nik', 'kunjungan_id', 'catatan_pemeriksaan'] as $nama) {
            if ($this->db->fieldExists($nama, 'pendaftaran')) {
                $kolom[] = $nama;
            }
        }
        if (! empty($kolom)) {
            $this->forge->dropColumn('pendaftaran', $kolom);
        }
        $this->forge->dropTable('poliklinik', true);
    }
}
