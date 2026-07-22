<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PasienModel;
use App\Models\PasienAkunModel;

class PasienPortal extends BaseController
{
    protected $pasienModel;
    protected $pasienAkunModel;

    public function __construct()
    {
        $this->pasienModel = new PasienModel();
        $this->pasienAkunModel = new PasienAkunModel();
    }

    /**
     * Tampilkan Dashboard Portal Pasien.
     * GET /pasien/dashboard
     */
    public function index()
    {
        $patientId = session()->get('patientId');
        $nik = session()->get('patientNik');

        // Ambil data profil terbaru pasien dari database
        $pasien = $this->pasienModel->find($patientId);

        // Jika data pasien tidak ditemukan di tabel pasien (misalnya terhapus)
        if (!$pasien) {
            session()->destroy();
            return redirect()->to(base_url('pasien/login'))->with('error', 'Data Rekam Medis Anda tidak ditemukan.');
        }

        // Ambil riwayat kunjungan berdasarkan NIK
        $visits = $this->pasienModel
            ->where('nik', $nik)
            ->orderBy('tgl_kunjungan', 'DESC')
            ->findAll();

        $data = [
            'pasien' => $pasien,
            'visits' => $visits,
            'username' => session()->get('patientUsername'),
            'email' => session()->get('patientEmail')
        ];

        return view('pasien_dashboard_view', $data);
    }
}
