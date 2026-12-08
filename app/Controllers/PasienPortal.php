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
     * Hanya menerima NIK (16 digit angka).
     * GET /pasien                      : form pencarian NIK
     * GET /pasien?q=<NIK>              : hasil pencarian untuk NIK tersebut
     * GET /pasien?q=<NIK>&bulan=YYYY-MM: riwayat kunjungan difilter per bulan
     */
    public function index()
    {
        $q     = trim($this->request->getGet('q') ?? '');
        $bulan = trim($this->request->getGet('bulan') ?? '');

        $data = [
            'pasien'              => null,
            'visits'              => [],
            'pendaftaran'         => [],
            'riwayat_pemeriksaan' => [],
            'profil'              => null,
            'q'                   => $q,
            'bulan'               => $bulan,
            'tidak_ditemukan'     => false,
            'nik_tidak_valid'     => false,
        ];

        if ($q === '') {
            return view('pasien_dashboard_view', $data);
        }

        // Portal hanya menerima NIK: 16 digit angka.
        if (! preg_match('/^\d{16}$/', $q)) {
            $data['nik_tidak_valid'] = true;

            return view('pasien_dashboard_view', $data);
        }

        $nik = $q;

        $pasien = $this->pasienModel
            ->where('nik', $nik)
            ->orderBy('tgl_kunjungan', 'DESC')
            ->first();

        if (! $pasien) {
            $data['tidak_ditemukan'] = true;

            return view('pasien_dashboard_view', $data);
        }

        // Ambil riwayat kunjungan berdasarkan NIK
        $visits = $this->pasienModel
            ->where('nik', $nik)
            ->orderBy('tgl_kunjungan', 'DESC')
            ->findAll();

        // Filter riwayat kunjungan per bulan (format YYYY-MM).
        if ($bulan !== '' && preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            $visits = array_values(array_filter(
                $visits,
                static fn (array $v): bool => substr($v['tgl_kunjungan'], 0, 7) === $bulan
            ));
        }

        // Ambil pendaftaran & antrian pasien berdasarkan NIK — karena
        // pendaftaran kini membuat baris kunjungan, riwayat di atas sudah
        // mencakupnya; daftar ini menambahkan nomor antrian + status.
        $pendaftaran = (new PendaftaranModel())->getPendaftaranByNik($nik);

        // Riwayat pemeriksaan: pendaftaran selesai yang punya catatan.
        $riwayatPemeriksaan = (new PendaftaranModel())->getRiwayatPemeriksaanByNik($nik);

        // Profil lengkap pasien: data terbaru dari pendaftaran
        // (tanggal lahir, alamat, jenis kelamin) — tabel pasien sendiri
        // hanya menyimpan nama, No. RM, NIK, dan tanggal kunjungan.
        $data['pasien']              = $pasien;
        $data['visits']              = $visits;
        $data['pendaftaran']         = $pendaftaran;
        $data['riwayat_pemeriksaan'] = $riwayatPemeriksaan;
        $data['profil']              = $pendaftaran[0] ?? null;

        return view('pasien_dashboard_view', $data);
    }
}
