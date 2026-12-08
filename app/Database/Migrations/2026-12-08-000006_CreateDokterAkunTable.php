<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Akun login dokter — satu akun per dokter, dipakai untuk masuk
 * ke Ruang Dokter versi dokter (/dokter/ruang).
 *
 * - dokter_id unik: satu dokter hanya punya satu akun.
 * - username unik, password hash bcrypt (password awal: dokter123).
 * - aktif: akun nonaktif tidak bisa login.
 * - Hapus dokter ikut menghapus akunnya (FK ON DELETE CASCADE).
 */
class CreateDokterAkunTable extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('dokter_akun')) {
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
                'username' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'password' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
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
            $this->forge->addUniqueKey('dokter_id');
            $this->forge->addUniqueKey('username');
            $this->forge->createTable('dokter_akun');

            // Hapus akun bila dokternya dihapus (FK, bila belum ada).
            $fk = $this->db->query(
                "SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'dokter_akun'
                 AND CONSTRAINT_TYPE = 'FOREIGN KEY' AND CONSTRAINT_NAME = 'dokter_akun_dokter_id_foreign'"
            )->getRow();
            if (! $fk) {
                $this->db->query('ALTER TABLE dokter_akun ADD CONSTRAINT dokter_akun_dokter_id_foreign FOREIGN KEY (dokter_id) REFERENCES dokter(id) ON DELETE CASCADE ON UPDATE CASCADE');
            }
        }
    }

    public function down()
    {
        $this->forge->dropTable('dokter_akun', true);
    }
}
