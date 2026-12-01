<?php

namespace App\Controllers;

use App\Models\PendaftaranModel;
use CodeIgniter\RESTful\ResourceController;

class Pendaftaran extends ResourceController
{
    protected $modelName = 'App\Models\PendaftaranModel';
    protected $format = 'json';

    /**
     * Halaman Pendaftaran (Form & List)
     */
    public function index()
    {
        return view('pendaftaran/index');
    }

    /**
     * API: Get semua data pendaftaran
     */
    public function getData()
    {
        $data = $this->model->orderBy('tanggal_pendaftaran', 'DESC')->findAll();
        return $this->respond([
            'status' => 200,
            'data' => $data
        ]);
    }

    /**
     * Halaman Laporan Berdasarkan Poliklinik
     */
    public function laporan()
    {
        $start_date = $this->request->getGet('start_date');
        $end_date = $this->request->getGet('end_date');
        $kode_poliklinik = $this->request->getGet('kode_poliklinik'); // optional filter per poli
        
        $data = $this->model->getLaporanPoliklinik($kode_poliklinik, $start_date, $end_date);
        
        return view('pendaftaran/laporan', [
            'laporan' => $data['laporan'],
            'data_tabel' => $data['data_tabel'],
            'start_date' => $start_date,
            'end_date' => $end_date,
            'kode_poliklinik' => $kode_poliklinik
        ]);
    }

    /**
     * Halaman Laporan Berdasarkan Data Pasien
     */
    public function laporan_pasien()
    {
        $start_date = $this->request->getGet('start_date');
        $end_date = $this->request->getGet('end_date');
        
        $statistik = $this->model->getStatistikPasien($start_date, $end_date);
        
        return view('pendaftaran/laporan_pasien', [
            'statistik' => $statistik,
            'start_date' => $start_date,
            'end_date' => $end_date
        ]);
    }

    /**
     * Halaman Detail Pasien Terdaftar
     */
    public function detail($id = null)
    {
        $data = $this->model->find($id);
        if (!$data) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return view('pendaftaran/detail', ['pendaftaran' => $data]);
    }

    /**
     * Halaman Riwayat Kunjungan
     */
    public function riwayat()
    {
        $keyword = $this->request->getGet('keyword');
        $riwayat = $this->model->getRiwayatKunjungan($keyword);
        
        return view('pendaftaran/riwayat', [
            'riwayat' => $riwayat,
            'keyword' => $keyword
        ]);
    }

    /**
     * Proses Simpan Data Pendaftaran Baru
     */
    public function store()
    {
        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        // Autogenerate if empty. Tambah suffix acak jika nomor yang
        // dihasilkan sudah dipakai (dua pendaftaran di detik yang sama),
        // karena no_pendaftaran bersifat unik di database.
        if (empty($input['no_pendaftaran'])) {
            $input['no_pendaftaran'] = 'REG-' . date('YmdHis');
        }
        while ($this->model->where('no_pendaftaran', $input['no_pendaftaran'])->first()) {
            $input['no_pendaftaran'] = 'REG-' . date('YmdHis') . '-' . str_pad((string) mt_rand(0, 999), 3, '0', STR_PAD_LEFT);
        }
        if (empty($input['tanggal_pendaftaran'])) {
            $input['tanggal_pendaftaran'] = date('Y-m-d H:i:s');
        }

        if (!$this->model->insert($input)) {
            return $this->failValidationErrors($this->model->errors());
        }

        $input['id'] = $this->model->getInsertID();

        return $this->respondCreated([
            'status' => 201,
            'message' => 'Pendaftaran pasien berhasil.',
            'data' => $input
        ]);
    }
}
