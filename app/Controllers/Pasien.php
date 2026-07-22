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
     * Dapatkan 5 pasien teratas dengan kunjungan terbanyak
     * GET /api/pasien/top-visits
     */
    public function topVisits()
    {
        $data = $this->model->getTopVisits(5);

        return $this->respond([
            'status' => 200,
            'error' => null,
            'message' => '5 Pasien dengan kunjungan terbanyak berhasil dimuat.',
            'data' => $data
        ], 200);
    }
}
