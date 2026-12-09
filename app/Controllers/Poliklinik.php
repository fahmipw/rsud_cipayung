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
        // Daftar poliklinik dipaginasi 10/halaman (?page=, clamp 1..totalPages).
        $perPage    = 10;
        $total      = $this->poliklinikModel->countAllResults();
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page       = max(1, min((int) ($this->request->getGet('page') ?? 1), $totalPages));

        return view('poliklinik/index', [
            'polis'      => $this->poliklinikModel->orderBy('kode', 'ASC')->findAll($perPage, ($page - 1) * $perPage),
            'page'       => $page,
            'totalPages' => $totalPages,
            'total'      => $total,
        ]);
    }

    /**
     * Tambah poliklinik baru. Huruf boleh dikosongkan — otomatis huruf
     * bebas berikutnya (A, B, C, ...).
     * POST /poliklinik/store
     */
    public function store()
    {
        $kode = strtoupper(trim($this->request->getPost('kode') ?? ''));
        $nama = trim($this->request->getPost('nama') ?? '');
        $huruf = strtoupper(trim($this->request->getPost('huruf') ?? ''));
        $durasi = (int) ($this->request->getPost('durasi_rata_rata') ?? 15);
        $durasi = max(1, min(120, $durasi));

        if ($huruf === '') {
            $huruf = $this->poliklinikModel->hurufBebasBerikutnya();
        } elseif (! preg_match('/^[A-Z]$/', $huruf)) {
            return redirect()->back()->with('error', 'Huruf harus 1 huruf A-Z.');
        }

        $data = ['kode' => $kode, 'nama' => $nama, 'huruf' => $huruf, 'durasi_rata_rata' => $durasi, 'aktif' => 1];
        if (! $this->poliklinikModel->insert($data)) {
            return redirect()->back()->with('error', implode(' ', $this->poliklinikModel->errors()));
        }

        return redirect()->to(base_url('poliklinik'))->with('success', "Poliklinik {$nama} ({$kode}) berhasil ditambahkan.");
    }

    /**
     * Ubah huruf antrean satu poliklinik (1 huruf A-Z, unik antar poli).
     * POST /poliklinik/huruf/(:num)
     */
    public function updateHuruf($id = null)
    {
        $huruf = strtoupper(trim($this->request->getPost('huruf') ?? ''));
        $hasil = $this->poliklinikModel->ubahHuruf((int) $id, $huruf);
        if (! $hasil['ok']) {
            return redirect()->back()->with('error', $hasil['error']);
        }

        return redirect()->to(base_url('poliklinik'))->with('success', "Huruf antrean {$hasil['data']['nama']} diubah menjadi {$hasil['data']['huruf']} — nomor tampil sebagai {$hasil['data']['huruf']}-001, dst.");
    }

    /**
     * Ubah durasi rata-rata per pasien (menit) satu poliklinik.
     * POST /poliklinik/durasi/(:num)
     */
    public function updateDurasi($id = null)
    {
        $durasi = (int) ($this->request->getPost('durasi_rata_rata') ?? 15);
        $row = $this->poliklinikModel->ubahDurasi((int) $id, $durasi);
        if (! $row) {
            return redirect()->back()->with('error', 'Poliklinik tidak ditemukan.');
        }

        return redirect()->to(base_url('poliklinik'))->with('success', "Durasi rata-rata {$row['nama']} diubah menjadi {$row['durasi_rata_rata']} menit/pasien.");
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
