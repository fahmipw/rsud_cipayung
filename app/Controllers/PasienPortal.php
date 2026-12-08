<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PasienModel;
use App\Models\PendaftaranModel;

class PasienPortal extends BaseController
{
    protected $pasienModel;

    public function __construct()
    {
        $this->pasienModel = new PasienModel();
    }

    /**
     * Portal pasien publik — cek antrean & riwayat tanpa akun/login.
     * GET /pasien            : form pencarian (NIK 16 digit / No. RM)
     * GET /pasien?q=...      : hasil pencarian untuk NIK / No. RM tersebut
     */
    public function index()
    {
        $q = trim($this->request->getGet('q') ?? '');

        $data = [
            'pasien'              => null,
            'visits'              => [],
            'pendaftaran'         => [],
            'riwayat_pemeriksaan' => [],
            'q'                   => $q,
            'tidak_ditemukan'     => false,
        ];

        if ($q === '') {
            return view('pasien_dashboard_view', $data);
        }

        // NIK = 16 digit angka; selain itu dianggap No. RM (mis. RM-00001).
        if (preg_match('/^\d{16}$/', $q)) {
            $pasien = $this->pasienModel
                ->where('nik', $q)
                ->orderBy('tgl_kunjungan', 'DESC')
                ->first();
            $nik = $q;
        } else {
            $pasien = $this->pasienModel
                ->where('no_rm', $q)
                ->orderBy('tgl_kunjungan', 'DESC')
                ->first();
            $nik = $pasien['nik'] ?? null;
        }

        if (! $pasien || ! $nik) {
            $data['tidak_ditemukan'] = true;

            return view('pasien_dashboard_view', $data);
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

        $data['pasien']              = $pasien;
        $data['visits']              = $visits;
        $data['pendaftaran']         = $pendaftaran;
        $data['riwayat_pemeriksaan'] = $riwayatPemeriksaan;

        return view('pasien_dashboard_view', $data);
    }
}
