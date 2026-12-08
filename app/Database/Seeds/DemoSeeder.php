<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run()
    {
        // Data demo yang konsisten: satu pasien = satu No. RM dan satu NIK.
        // Kunjungan berulang dicatat sebagai baris pasien baru dengan
        // NIK + No. RM + nama yang SAMA, tanggal kunjungan berbeda —
        // begitu cara aplikasi ini menghitung total kunjungan.
        // Semua nama/NIK/alamat di bawah ini fiktif, hanya untuk demo.
        $patients = [
            ['nama_pasien' => 'Andi Pratama', 'no_rm' => 'RM-00001', 'nik' => '3171010101900001', 'tgl_kunjungan' => '2026-11-20'],
            ['nama_pasien' => 'Andi Pratama', 'no_rm' => 'RM-00001', 'nik' => '3171010101900001', 'tgl_kunjungan' => '2026-12-01'],
            ['nama_pasien' => 'Siti Rahma',   'no_rm' => 'RM-00002', 'nik' => '3171010202920002', 'tgl_kunjungan' => '2026-11-25'],
            ['nama_pasien' => 'Budi Hartono', 'no_rm' => 'RM-00003', 'nik' => '3171010303930003', 'tgl_kunjungan' => '2026-11-28'],
            ['nama_pasien' => 'Dewi Lestari', 'no_rm' => 'RM-00004', 'nik' => '3171010404940004', 'tgl_kunjungan' => '2026-12-01'],
            ['nama_pasien' => 'Agus Wijaya',  'no_rm' => 'RM-00005', 'nik' => '3171010505950005', 'tgl_kunjungan' => '2026-12-01'],
        ];

        foreach ($patients as $patient) {
            $exists = $this->db->table('pasien')
                ->where('nik', $patient['nik'])
                ->where('tgl_kunjungan', $patient['tgl_kunjungan'])
                ->get()->getRow();
            if ($exists) {
                continue;
            }
            $this->db->table('pasien')->insert($patient);
        }

        // Pendaftaran demo: satu baris per pasien, No. pendaftaran unik.
        // Nomor antrian urut per poli dan status dibuat beragam supaya
        // demo langsung memperlihatkan alur antrian (menunggu/dipanggil/
        // selesai). Semua pendaftaran demo bertanggal 2026-12-01.
        // Setiap pendaftaran terhubung ke data pasien (nik) dan ke baris
        // kunjungannya di tabel pasien (kunjungan_id) — kalau baris
        // kunjungan untuk tanggal itu belum ada, dibuatkan.
        $registrations = [
            ['no_pendaftaran' => 'REG-20261120090001', 'nomor_antrian' => 1, 'status' => 'selesai', 'no_rm' => 'RM-00001', 'nik' => '3171010101900001', 'nama_pasien' => 'Andi Pratama', 'tanggal_lahir' => '1990-01-01', 'alamat' => 'Jl. Contoh No. 1, Jakarta Timur', 'jenis_kelamin' => 'L', 'kode_poliklinik' => 'POL-001', 'nama_poliklinik' => 'Poli Umum', 'tanggal_pendaftaran' => '2026-11-20 09:00:00', 'catatan_pemeriksaan' => 'Diagnosa: batuk ringan. Tindakan: pemeriksaan umum, resep obat batuk.', 'dokter_pemeriksa' => 'dr. Ahmad Hidayat'],
            ['no_pendaftaran' => 'REG-20261201090001', 'nomor_antrian' => 1, 'status' => 'dipanggil', 'no_rm' => 'RM-00001', 'nik' => '3171010101900001', 'nama_pasien' => 'Andi Pratama', 'tanggal_lahir' => '1990-01-01', 'alamat' => 'Jl. Contoh No. 1, Jakarta Timur', 'jenis_kelamin' => 'L', 'kode_poliklinik' => 'POL-001', 'nama_poliklinik' => 'Poli Umum', 'tanggal_pendaftaran' => '2026-12-01 09:00:00'],
            ['no_pendaftaran' => 'REG-20261201090002', 'nomor_antrian' => 1, 'status' => 'menunggu', 'prioritas' => 1, 'no_rm' => 'RM-00002', 'nik' => '3171010202920002', 'nama_pasien' => 'Siti Rahma',   'tanggal_lahir' => '1992-02-02', 'alamat' => 'Jl. Contoh No. 2, Jakarta Timur', 'jenis_kelamin' => 'P', 'kode_poliklinik' => 'POL-002', 'nama_poliklinik' => 'Poli Gigi',  'tanggal_pendaftaran' => '2026-12-01 09:05:00'],
            ['no_pendaftaran' => 'REG-20261201090003', 'nomor_antrian' => 1, 'status' => 'selesai', 'no_rm' => 'RM-00003', 'nik' => '3171010303930003', 'nama_pasien' => 'Budi Hartono', 'tanggal_lahir' => '1993-03-03', 'alamat' => 'Jl. Contoh No. 3, Jakarta Timur', 'jenis_kelamin' => 'L', 'kode_poliklinik' => 'POL-003', 'nama_poliklinik' => 'Poli Anak',  'tanggal_pendaftaran' => '2026-12-01 09:10:00', 'catatan_pemeriksaan' => 'Diagnosa: ISPA ringan. Tindakan: pemeriksaan umum, resep obat batuk.', 'dokter_pemeriksa' => 'dr. Sari Wijaya'],
        ];
        foreach ($registrations as $row) {
            $row['created_at'] = $row['tanggal_pendaftaran'];
            $row['updated_at'] = $row['tanggal_pendaftaran'];
            if (! $this->db->table('pendaftaran')->where('no_pendaftaran', $row['no_pendaftaran'])->get()->getRow()) {
                // Pastikan ada baris kunjungan di tabel pasien untuk
                // pendaftaran ini, lalu tautkan lewat kunjungan_id.
                $tglKunjungan = substr($row['tanggal_pendaftaran'], 0, 10);
                $kunjungan = $this->db->table('pasien')
                    ->where('nik', $row['nik'])
                    ->where('tgl_kunjungan', $tglKunjungan)
                    ->get()->getRow();
                if (! $kunjungan) {
                    $this->db->table('pasien')->insert([
                        'nama_pasien'   => $row['nama_pasien'],
                        'no_rm'         => $row['no_rm'],
                        'nik'           => $row['nik'],
                        'tgl_kunjungan' => $tglKunjungan,
                    ]);
                    $row['kunjungan_id'] = $this->db->insertID();
                } else {
                    $row['kunjungan_id'] = $kunjungan->id;
                }
                $this->db->table('pendaftaran')->insert($row);
            }
        }

        // Master data dokter demo — ditautkan ke poliklinik + ruangan
        // supaya Ruang Dokter langsung bisa dipakai demo.
        foreach ([
            ['kode_dokter' => 'DOK-001', 'nama_dokter' => 'dr. Ahmad Hidayat', 'spesialisasi' => 'Dokter Umum', 'kode_poliklinik' => 'POL-001', 'ruangan' => 'Ruang Melati', 'no_telepon' => '0812-3456-7890', 'alamat' => 'Jl. Contoh No. 1, Jakarta Timur'],
            ['kode_dokter' => 'DOK-002', 'nama_dokter' => 'drg. Maya Kusuma', 'spesialisasi' => 'Dokter Gigi', 'kode_poliklinik' => 'POL-002', 'ruangan' => 'Ruang Mawar', 'no_telepon' => '0812-3456-7891', 'alamat' => 'Jl. Contoh No. 2, Jakarta Timur'],
            ['kode_dokter' => 'DOK-003', 'nama_dokter' => 'dr. Sari Wijaya', 'spesialisasi' => 'Dokter Anak', 'kode_poliklinik' => 'POL-003', 'ruangan' => 'Ruang Anggrek', 'no_telepon' => '0812-3456-7892', 'alamat' => 'Jl. Contoh No. 3, Jakarta Timur'],
            ['kode_dokter' => 'DOK-004', 'nama_dokter' => 'dr. Budi Santoso', 'spesialisasi' => 'Dokter Umum', 'kode_poliklinik' => 'POL-001', 'ruangan' => 'Ruang Dahlia', 'no_telepon' => '0812-3456-7893', 'alamat' => 'Jl. Contoh No. 4, Jakarta Timur'],
            ['kode_dokter' => 'DOK-005', 'nama_dokter' => 'dr. Rina Marlina', 'spesialisasi' => 'Dokter Umum', 'kode_poliklinik' => 'POL-001', 'ruangan' => 'Ruang Kenanga', 'no_telepon' => '0812-3456-7894', 'alamat' => 'Jl. Contoh No. 5, Jakarta Timur'],
            ['kode_dokter' => 'DOK-006', 'nama_dokter' => 'drg. Andi Firmansyah', 'spesialisasi' => 'Dokter Gigi', 'kode_poliklinik' => 'POL-002', 'ruangan' => 'Ruang Asoka', 'no_telepon' => '0812-3456-7895', 'alamat' => 'Jl. Contoh No. 6, Jakarta Timur'],
            ['kode_dokter' => 'DOK-007', 'nama_dokter' => 'dr. Dewi Anggraini', 'spesialisasi' => 'Dokter Anak', 'kode_poliklinik' => 'POL-003', 'ruangan' => 'Ruang Flamboyan', 'no_telepon' => '0812-3456-7896', 'alamat' => 'Jl. Contoh No. 7, Jakarta Timur'],
            ['kode_dokter' => 'DOK-008', 'nama_dokter' => 'dr. Eko Prasetyo', 'spesialisasi' => 'Dokter Umum', 'kode_poliklinik' => 'POL-001', 'ruangan' => 'Ruang Teratai', 'no_telepon' => '0812-3456-7897', 'alamat' => 'Jl. Contoh No. 8, Jakarta Timur'],
            ['kode_dokter' => 'DOK-009', 'nama_dokter' => 'drg. Sinta Puspita', 'spesialisasi' => 'Dokter Gigi', 'kode_poliklinik' => 'POL-002', 'ruangan' => 'Ruang Kamboja', 'no_telepon' => '0812-3456-7898', 'alamat' => 'Jl. Contoh No. 9, Jakarta Timur'],
            ['kode_dokter' => 'DOK-010', 'nama_dokter' => 'dr. Fajar Nugroho', 'spesialisasi' => 'Dokter Anak', 'kode_poliklinik' => 'POL-003', 'ruangan' => 'Ruang Alamanda', 'no_telepon' => '0812-3456-7899', 'alamat' => 'Jl. Contoh No. 10, Jakarta Timur'],
        ] as $dokter) {
            $ada = $this->db->table('dokter')->where('kode_dokter', $dokter['kode_dokter'])->get()->getRow();
            if (! $ada) {
                $dokter['aktif'] = 1;
                $dokter['created_at'] = date('Y-m-d H:i:s');
                $dokter['updated_at'] = date('Y-m-d H:i:s');
                $this->db->table('dokter')->insert($dokter);
            } else {
                // Seeder idempotent: dokter lama ikut ditautkan ke poli.
                $this->db->table('dokter')->where('kode_dokter', $dokter['kode_dokter'])->update([
                    'kode_poliklinik' => $dokter['kode_poliklinik'],
                    'ruangan'         => $dokter['ruangan'],
                ]);
            }
        }

        // Akun login demo untuk ke-10 dokter: username = nama depan
        // huruf kecil (ahmad, maya, sari, ...), password awal dokter123.
        // Idempotent: dokter yang sudah punya akun dilewati.
        $akunDemo = [
            'DOK-001' => 'ahmad', 'DOK-002' => 'maya', 'DOK-003' => 'sari',
            'DOK-004' => 'budi', 'DOK-005' => 'rina', 'DOK-006' => 'andi',
            'DOK-007' => 'dewi', 'DOK-008' => 'eko', 'DOK-009' => 'sinta',
            'DOK-010' => 'fajar',
        ];
        foreach ($akunDemo as $kodeDokter => $username) {
            $dokter = $this->db->table('dokter')->where('kode_dokter', $kodeDokter)->get()->getRowArray();
            if (! $dokter || (int) $dokter['aktif'] !== 1) {
                continue;
            }
            $adaAkun = $this->db->table('dokter_akun')->where('dokter_id', $dokter['id'])->get()->getRow();
            if ($adaAkun) {
                continue;
            }
            $this->db->table('dokter_akun')->insert([
                'dokter_id'  => $dokter['id'],
                'username'   => $username,
                'password'   => password_hash('dokter123', PASSWORD_DEFAULT),
                'aktif'      => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }

        // Booking demo hari ini (terjadwal) supaya tombol Check-In
        // langsung terlihat di halaman pendaftaran.
        $hariIni = date('Y-m-d');
        $kodeBooking = 'BKG-' . date('Ymd') . '-001';
        if (! $this->db->table('booking')->where('kode_booking', $kodeBooking)->get()->getRow()) {
            $this->db->table('booking')->insert([
                'kode_booking'    => $kodeBooking,
                'nama_pasien'     => 'Siti Rahma',
                'nik'             => '3171010202920002',
                'no_rm'           => 'RM-00002',
                'tanggal_booking' => $hariIni,
                'kode_poliklinik' => 'POL-002',
                'nama_poliklinik' => 'Poli Gigi',
                'jam'             => '10:00:00',
                'tanggal_lahir'   => '1992-02-02',
                'alamat'          => 'Jl. Contoh No. 2, Jakarta Timur',
                'jenis_kelamin'   => 'P',
                'keluhan'         => 'Sakit gigi sejak kemarin',
                'no_hp'           => '0812-3456-7891',
                'status'          => 'terjadwal',
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ]);
        }

        // Master data poliklinik demo (dipakai form, filter, ringkasan).
        // Huruf antrean: Umum A, Gigi B, Anak C.
        $sekarang = date('Y-m-d H:i:s');
        foreach ([
            ['kode' => 'POL-001', 'nama' => 'Poli Umum', 'huruf' => 'A', 'durasi_rata_rata' => 15],
            ['kode' => 'POL-002', 'nama' => 'Poli Gigi', 'huruf' => 'B', 'durasi_rata_rata' => 20],
            ['kode' => 'POL-003', 'nama' => 'Poli Anak', 'huruf' => 'C', 'durasi_rata_rata' => 15],
        ] as $poli) {
            if (! $this->db->table('poliklinik')->where('kode', $poli['kode'])->get()->getRow()) {
                $poli['aktif'] = 1;
                $poli['created_at'] = $sekarang;
                $poli['updated_at'] = $sekarang;
                $this->db->table('poliklinik')->insert($poli);
            } else {
                // Seeder idempotent: poli lama ikut diberi huruf.
                $this->db->table('poliklinik')->where('kode', $poli['kode'])->update([
                    'huruf' => $poli['huruf'],
                ]);
            }
        }

        // Jadwal praktik dokter demo (idempotent: satu hari sekali
        // per dokter). Ahmad Senin-Jumat 08:00-16:00, Maya Senin/Rabu/
        // Jumat 09:00-15:00, Sari Selasa/Kamis/Sabtu 08:00-12:00,
        // Budi Senin-Sabtu 08:00-16:00, Rina Senin/Rabu/Jumat
        // 08:00-14:00, Andi Selasa/Kamis/Sabtu 09:00-15:00, Dewi
        // Senin-Sabtu 08:00-12:00, Eko Senin-Jumat 13:00-17:00,
        // Sinta Senin/Kamis 08:00-16:00, Fajar Selasa/Kamis/Sabtu
        // 08:00-12:00.
        $jadwalDemo = [
            'DOK-001' => [['Senin', '08:00', '16:00'], ['Selasa', '08:00', '16:00'], ['Rabu', '08:00', '16:00'], ['Kamis', '08:00', '16:00'], ['Jumat', '08:00', '16:00']],
            'DOK-002' => [['Senin', '09:00', '15:00'], ['Rabu', '09:00', '15:00'], ['Jumat', '09:00', '15:00']],
            'DOK-003' => [['Selasa', '08:00', '12:00'], ['Kamis', '08:00', '12:00'], ['Sabtu', '08:00', '12:00']],
            'DOK-004' => [['Senin', '08:00', '16:00'], ['Selasa', '08:00', '16:00'], ['Rabu', '08:00', '16:00'], ['Kamis', '08:00', '16:00'], ['Jumat', '08:00', '16:00'], ['Sabtu', '08:00', '16:00']],
            'DOK-005' => [['Senin', '08:00', '14:00'], ['Rabu', '08:00', '14:00'], ['Jumat', '08:00', '14:00']],
            'DOK-006' => [['Selasa', '09:00', '15:00'], ['Kamis', '09:00', '15:00'], ['Sabtu', '09:00', '15:00']],
            'DOK-007' => [['Senin', '08:00', '12:00'], ['Selasa', '08:00', '12:00'], ['Rabu', '08:00', '12:00'], ['Kamis', '08:00', '12:00'], ['Jumat', '08:00', '12:00'], ['Sabtu', '08:00', '12:00']],
            'DOK-008' => [['Senin', '13:00', '17:00'], ['Selasa', '13:00', '17:00'], ['Rabu', '13:00', '17:00'], ['Kamis', '13:00', '17:00'], ['Jumat', '13:00', '17:00']],
            'DOK-009' => [['Senin', '08:00', '16:00'], ['Kamis', '08:00', '16:00']],
            'DOK-010' => [['Selasa', '08:00', '12:00'], ['Kamis', '08:00', '12:00'], ['Sabtu', '08:00', '12:00']],
        ];
        foreach ($jadwalDemo as $kodeDokter => $jadwals) {
            $dokter = $this->db->table('dokter')->where('kode_dokter', $kodeDokter)->get()->getRowArray();
            if (! $dokter) {
                continue;
            }
            foreach ($jadwals as [$hari, $mulai, $selesai]) {
                $ada = $this->db->table('jadwal_dokter')
                    ->where('dokter_id', $dokter['id'])->where('hari', $hari)->get()->getRow();
                if ($ada) {
                    continue;
                }
                $this->db->table('jadwal_dokter')->insert([
                    'dokter_id'   => $dokter['id'],
                    'hari'        => $hari,
                    'jam_mulai'   => $mulai . ':00',
                    'jam_selesai' => $selesai . ':00',
                    'aktif'       => 1,
                    'created_at'  => $sekarang,
                    'updated_at'  => $sekarang,
                ]);
            }
        }
    }
}
