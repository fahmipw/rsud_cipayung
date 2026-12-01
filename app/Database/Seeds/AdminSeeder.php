<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Akun admin awal. Password disimpan sebagai hash bcrypt,
        // bukan teks mentah. Segera ganti password ini setelah
        // instalasi pertama (atau hapus seeder ini dari produksi).
        $data = [
            'username'   => 'admin',
            'password'   => password_hash('admin123', PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // Jangan buat duplikat jika seeder dijalankan dua kali.
        if (! $this->db->table('admins')->where('username', 'admin')->get()->getRow()) {
            $this->db->table('admins')->insert($data);
        }
    }
}
