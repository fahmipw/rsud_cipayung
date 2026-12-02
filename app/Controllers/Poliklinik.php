<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PoliklinikModel;

/**
 * Kelola master data poliklinik (admin).
 * Poli yang ditambahkan di sini langsung muncul di form pendaftaran,
 * filter, dan ringkasan antrian — tidak perlu ubah kode lagi.
 */
class Poliklinik extends BaseController
{
    protected $poliklinikModel;

    public function __construct()
    {
        $this->poliklinikModel = new PoliklinikModel();
    }

    /**
     * Halaman daftar poliklinik + form tambah.
     * GET /poliklinik
     */
    public function index()
    {
        return view('poliklinik/index', [
            'polis' => $this->poliklinikModel->orderBy('kode', 'ASC')->findAll(),
        ]);
    }

    /**
     * Tambah poliklinik baru.
     * POST /poliklinik/store
     */
    public function store()
    {
        $kode = strtoupper(trim($this->request->getPost('kode') ?? ''));
        $nama = trim($this->request->getPost('nama') ?? '');

        $data = ['kode' => $kode, 'nama' => $nama, 'aktif' => 1];
        if (! $this->poliklinikModel->insert($data)) {
            return redirect()->back()->with('error', implode(' ', $this->poliklinikModel->errors()));
        }

        return redirect()->to(base_url('poliklinik'))->with('success', "Poliklinik {$nama} ({$kode}) berhasil ditambahkan.");
    }

    /**
     * Aktifkan / nonaktifkan poliklinik.
     * POST /poliklinik/toggle/(:num)
     */
    public function toggle($id = null)
    {
        $row = $this->poliklinikModel->toggleAktif((int) $id);
        if (! $row) {
            return redirect()->back()->with('error', 'Poliklinik tidak ditemukan.');
        }

        $status = $row['aktif'] ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->to(base_url('poliklinik'))->with('success', "Poliklinik {$row['nama']} berhasil {$status}.");
    }
}
