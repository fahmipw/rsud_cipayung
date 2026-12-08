<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DropPasienAkunTable extends Migration
{
    /**
     * Hapus tabel akun portal pasien — portal kini publik (cek pakai
     * NIK / No. RM, tanpa akun dan tanpa login), jadi tabel ini tidak
     * lagi dipakai. IF EXISTS supaya instalasi baru (yang tidak pernah
     * punya tabel ini) tetap aman.
     */
    public function up()
    {
        $this->forge->dropTable('pasien_akun', true);
    }

    public function down()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'pasien_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'username' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'password' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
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
        $this->forge->addUniqueKey('username');
        $this->forge->addUniqueKey('email');
        $this->forge->addUniqueKey('pasien_id');
        $this->forge->addForeignKey('pasien_id', 'pasien', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('pasien_akun');
    }
}
