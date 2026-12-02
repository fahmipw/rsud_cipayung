<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PasienModel;
use App\Models\PasienAkunModel;
use App\Models\PendaftaranModel;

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

        // Ambil pendaftaran & antrian pasien berdasarkan NIK — karena
        // pendaftaran kini membuat baris kunjungan, riwayat di atas sudah
        // mencakupnya; daftar ini menambahkan nomor antrian + status.
        $pendaftaran = (new PendaftaranModel())->getPendaftaranByNik($nik);

        // Riwayat pemeriksaan: pendaftaran selesai yang punya catatan.
        $riwayatPemeriksaan = (new PendaftaranModel())->getRiwayatPemeriksaanByNik($nik);

        $data = [
            'pasien' => $pasien,
            'visits' => $visits,
            'pendaftaran' => $pendaftaran,
            'riwayat_pemeriksaan' => $riwayatPemeriksaan,
            'username' => session()->get('patientUsername'),
            'email' => session()->get('patientEmail')
        ];

        return view('pasien_dashboard_view', $data);
    }
}
