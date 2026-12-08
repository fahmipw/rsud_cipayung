<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class Pasien extends ResourceController
{
    protected $modelName = 'App\Models\PasienModel';
    protected $format = 'json';

    /**
     * Tampilkan halaman utama (frontend)
     * GET /
     */
    public function view()
    {
        return view('pasien_view');
    }

    /**
     * Tampilkan daftar pasien (GET /api/pasien)
     * Mendukung Live Search jika ada query parameter 'search'
     */
    public function index()
    {
        $search = $this->request->getVar('search');

        if (!empty($search)) {
            $data = $this->model->search($search)->findAll();
        } else {
            $data = $this->model->findAll();
        }

        // Ambil jumlah duplikasi NIK dari database
        $nikCounts = $this->model->select('nik, COUNT(*) as total')->groupBy('nik')->findAll();
        $countsMap = [];
        foreach ($nikCounts as $row) {
            $countsMap[$row['nik']] = (int) $row['total'];
        }

        // Map total kunjungan ke masing-masing data pasien
        foreach ($data as &$pasien) {
            $pasien['total_kunjungan'] = $countsMap[$pasien['nik']] ?? 1;
        }

        return $this->respond([
            'status' => 200,
            'error' => null,
            'message' => 'Daftar data pasien berhasil dimuat.',
            'data' => $data
        ], 200);
    }

    /**
     * Tampilkan detail pasien berdasarkan ID (GET /api/pasien/{id})
     */
    public function show($id = null)
    {
        $data = $this->model->find($id);

        if (!$data) {
            return $this->failNotFound('Data pasien dengan ID ' . $id . ' tidak ditemukan.');
        }

        return $this->respond([
            'status' => 200,
            'error' => null,
            'message' => 'Detail data pasien berhasil dimuat.',
            'data' => $data
        ], 200);
    }

    /**
     * Tambah data pasien baru (POST /api/pasien)
     */
    public function create()
    {
        // Mendukung input berupa JSON payload maupun form-encoded
        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        if (empty($input)) {
            return $this->fail('Tidak ada data yang dikirimkan.', 400);
        }

        if (!$this->model->insert($input)) {
            return $this->failValidationErrors($this->model->errors());
        }

        $input['id'] = $this->model->getInsertID();

        return $this->respondCreated([
            'status' => 201,
            'error' => null,
            'message' => 'Data pasien berhasil ditambahkan.',
            'data' => $input
        ]);
    }

    /**
     * Perbarui data pasien (PUT /api/pasien/{id})
     */
    public function update($id = null)
    {
        // Pastikan data pasien ada
        $pasien = $this->model->find($id);
        if (!$pasien) {
            return $this->failNotFound('Data pasien dengan ID ' . $id . ' tidak ditemukan.');
        }

        // Ambil input JSON payload atau raw input
        $input = $this->request->getJSON(true) ?? $this->request->getRawInput();

        if (empty($input)) {
            return $this->fail('Tidak ada data yang diubah.', 400);
        }

        // Lakukan update dan validasi
        if (!$this->model->update($id, $input)) {
            return $this->failValidationErrors($this->model->errors());
        }

        // Ambil data terbaru untuk dikembalikan
        $updatedData = $this->model->find($id);

        return $this->respond([
            'status' => 200,
            'error' => null,
            'message' => 'Data pasien berhasil diperbarui.',
            'data' => $updatedData
        ], 200);
    }

    /**
     * Hapus data pasien (DELETE /api/pasien/{id})
     */
    public function delete($id = null)
    {
        $pasien = $this->model->find($id);
        if (!$pasien) {
            return $this->failNotFound('Data pasien dengan ID ' . $id . ' tidak ditemukan.');
        }

        if ($this->model->delete($id)) {
            return $this->respondDeleted([
                'status' => 200,
                'error' => null,
                'message' => 'Data pasien berhasil dihapus.',
                'data' => ['id' => $id]
            ]);
        }

        return $this->fail('Gagal menghapus data pasien.', 500);
    }

    /**
     * Statistik ringkas untuk dashboard (GET /api/statistik):
     * total pasien, kunjungan hari ini, antrian hari ini per status,
     * poli tersibuk hari ini, kunjungan 7 hari terakhir, dan
     * rincian per poli hari ini.
     */
    public function statistik()
    {
        $hariIni = date('Y-m-d');
        $db = \Config\Database::connect();

        $totalPasien = (int) ($db->table('pasien')
            ->select('COUNT(DISTINCT nik) AS total')->get()->getRow()->total ?? 0);
        $kunjunganHariIni = (int) $db->table('pasien')
            ->where('tgl_kunjungan', $hariIni)->countAllResults();

        $perStatus = $db->table('pendaftaran')
            ->select('status, COUNT(id) AS total')
            ->where('DATE(tanggal_pendaftaran)', $hariIni)
            ->groupBy('status')->get()->getResultArray();
        $jumlahStatus = ['menunggu' => 0, 'dipanggil' => 0, 'diperiksa' => 0, 'terlewat' => 0, 'selesai' => 0, 'batal' => 0];
        foreach ($perStatus as $baris) {
            if (isset($jumlahStatus[$baris['status']])) {
                $jumlahStatus[$baris['status']] = (int) $baris['total'];
            }
        }

        $perPoli = $db->table('pendaftaran')
            ->select('kode_poliklinik, nama_poliklinik, COUNT(id) AS total')
            ->where('DATE(tanggal_pendaftaran)', $hariIni)
            ->groupBy('kode_poliklinik, nama_poliklinik')
            ->orderBy('total', 'DESC')->get()->getResultArray();
        $poliTersibuk = $perPoli[0] ?? null;

        $grafik = [];
        for ($i = 6; $i >= 0; $i--) {
            $tgl = date('Y-m-d', strtotime("-{$i} days"));
            $grafik[] = [
                'tanggal' => $tgl,
                'label'   => date('d M', strtotime($tgl)),
                'total'   => (int) $db->table('pasien')
                    ->where('tgl_kunjungan', $tgl)->countAllResults(),
            ];
        }

        return $this->respond([
            'status' => 200,
            'error'  => null,
            'message' => 'Statistik dashboard berhasil dimuat.',
            'data' => [
                'tanggal'           => $hariIni,
                'total_pasien'      => $totalPasien,
                'kunjungan_hari_ini' => $kunjunganHariIni,
                'menunggu'          => $jumlahStatus['menunggu'],
                'dipanggil'         => $jumlahStatus['dipanggil'],
                'diperiksa'         => $jumlahStatus['diperiksa'],
                'terlewat'          => $jumlahStatus['terlewat'],
                'selesai'           => $jumlahStatus['selesai'],
                'batal'             => $jumlahStatus['batal'],
                'poli_tersibuk'     => $poliTersibuk,
                'per_poli'          => $perPoli,
                'grafik_7_hari'     => $grafik,
            ],
        ], 200);
    }

    /**
     * Halaman riwayat pemeriksaan satu pasien (GET /pasien/riwayat/{nik}).
     *
     * Timeline gabungan, terbaru dulu: baris kunjungan di tabel `pasien`
     * dipasangkan dengan pendaftarannya lewat `kunjungan_id` (poli, nomor
     * antrian, status, catatan pemeriksaan). Kunjungan yang tidak punya
     * pendaftaran (data lama / input manual) tetap tampil sebagai
     * kunjungan tanpa pendaftaran; pendaftaran yang kunjungan_id-nya
     * kosong juga ikut tampil supaya tidak ada data yang hilang.
     */
    public function riwayat($nik = null)
    {
        $nik = trim((string) $nik);
        if (strlen($nik) !== 16 || ! is_numeric($nik)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $pendaftaranModel = new \App\Models\PendaftaranModel();

        $kunjungan = $this->model->where('nik', $nik)
            ->orderBy('tgl_kunjungan', 'DESC')->findAll();
        if (empty($kunjungan)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $pendaftaran = $pendaftaranModel->getPendaftaranByNik($nik);
        $byKunjungan = [];
        $diagnosisById = [];
        foreach ($pendaftaran as $p) {
            if (! empty($p['kunjungan_id'])) {
                $byKunjungan[(int) $p['kunjungan_id']] = $p;
            }
            // Diagnosis dari SOAP (kalau ada), supaya tampil di timeline.
            $diagnosisById[(int) $p['id']] = $p['diagnosis'] ?? null;
        }

        $timeline = [];
        foreach ($kunjungan as $k) {
            $p = $byKunjungan[(int) $k['id']] ?? null;
            $timeline[] = [
                'tanggal'             => $p['tanggal_pendaftaran'] ?? $k['tgl_kunjungan'],
                'tgl_kunjungan'       => $k['tgl_kunjungan'],
                'nama_poliklinik'     => $p['nama_poliklinik'] ?? null,
                'kode_poliklinik'     => $p['kode_poliklinik'] ?? null,
                'nomor_antrian'       => $p['nomor_antrian'] ?? null,
                'nomor_tampil'        => $p['nomor_tampil'] ?? null,
                'status'              => $p['status'] ?? null,
                'catatan_pemeriksaan' => $p['catatan_pemeriksaan'] ?? null,
                'dokter_pemeriksa'    => $p['dokter_pemeriksa'] ?? null,
                'diagnosis'           => $p ? ($diagnosisById[(int) $p['id']] ?? null) : null,
                'no_pendaftaran'      => $p['no_pendaftaran'] ?? null,
                'pendaftaran_id'      => $p['id'] ?? null,
            ];
        }
        foreach ($pendaftaran as $p) {
            if (empty($p['kunjungan_id'])) {
                $timeline[] = [
                    'tanggal'             => $p['tanggal_pendaftaran'],
                    'tgl_kunjungan'       => substr($p['tanggal_pendaftaran'], 0, 10),
                    'nama_poliklinik'     => $p['nama_poliklinik'],
                    'kode_poliklinik'     => $p['kode_poliklinik'],
                    'nomor_antrian'       => $p['nomor_antrian'],
                    'status'              => $p['status'],
                    'catatan_pemeriksaan' => $p['catatan_pemeriksaan'],
                    'dokter_pemeriksa'    => $p['dokter_pemeriksa'] ?? null,
                    'diagnosis'           => $diagnosisById[(int) $p['id']] ?? null,
                    'no_pendaftaran'      => $p['no_pendaftaran'],
                    'pendaftaran_id'      => $p['id'],
                ];
            }
        }
        usort($timeline, static fn ($a, $b) => strcmp($b['tanggal'], $a['tanggal']));

        $totalPemeriksaan = 0;
        foreach ($pendaftaran as $p) {
            if (($p['status'] ?? '') === 'selesai' && ! empty($p['catatan_pemeriksaan'])) {
                $totalPemeriksaan++;
            }
        }

        return view('pasien/riwayat', [
            'pasien'            => $kunjungan[0],
            'timeline'          => $timeline,
            'total_kunjungan'   => count($kunjungan),
            'total_pemeriksaan' => $totalPemeriksaan,
            'kunjungan_terakhir' => $kunjungan[0]['tgl_kunjungan'],
        ]);
    }
}
