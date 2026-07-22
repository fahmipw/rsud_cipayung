<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePasienTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_pasien' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'no_rm' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'nik' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'tgl_kunjungan' => [
                'type' => 'DATE',
            ],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->createTable('pasien');
    }

    public function down()
    {
        $this->forge->dropTable('pasien');
    }
}
