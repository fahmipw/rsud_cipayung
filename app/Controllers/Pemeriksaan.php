<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PemeriksaanModel;

/**
 * Halaman cetak resep dokter (admin).
 * Data resep diambil dari pemeriksaan yang sudah tersimpan
 * (SOAP), lengkap dengan data pasien dan dokter pemeriksa.
 */
class Pemeriksaan extends BaseController
{
    protected $pemeriksaanModel;

    public function __construct()
    {
        $this->pemeriksaanModel = new PemeriksaanModel();
    }

    /**
     * Cetak resep satu pemeriksaan.
     * GET /pemeriksaan/resep/(:num) — admin saja.
     */
    public function resep($id = null)
    {
        $data = $this->pemeriksaanModel->getResepData((int) $id);
        if (! $data || ! $data['pemeriksaan']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('pemeriksaan/resep', [
            'pemeriksaan' => $data['pemeriksaan'],
            'pendaftaran' => $data['pendaftaran'],
            'dokter'      => $data['dokter'],
            'umur'        => $data['umur'],
            'kembaliUrl'  => base_url('pendaftaran'),
            'kembaliLabel' => 'Kembali ke Pendaftaran',
        ]);
    }
}
