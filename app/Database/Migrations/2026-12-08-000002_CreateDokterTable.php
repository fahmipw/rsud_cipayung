<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tabel master data dokter.
 *
 * Latar: nama dokter pemeriksa selama ini hanya teks bebas di kolom
 * pendaftaran.dokter_pemeriksa (ditulis tiap kali status menjadi
 * Selesai). Supaya data dokter tersimpan rapi beserta informasinya
 * (spesialisasi, nomor telepon, alamat, status aktif), dibuat tabel
 * master sendiri yang dikelola lewat menu Dokter di sidebar admin.
 *
 * Idempotent: bila tabel sudah ada (mis. migrasi dijalankan ulang),
 * tidak dibuat lagi.
 */
class CreateDokterTable extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('dokter')) {
            return;
        }

        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'kode_dokter' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'nama_dokter' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'spesialisasi' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'no_telepon' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],
            'alamat' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'aktif' => [
                'type'    => 'TINYINT',
                'constraint' => 1,
                'default' => 1,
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
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('kode_dokter');
        $this->forge->createTable('dokter');
    }

    public function down()
    {
        $this->forge->dropTable('dokter', true);
    }
}
