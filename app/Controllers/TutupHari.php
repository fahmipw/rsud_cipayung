<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ArsipHarianModel;
use App\Models\PendaftaranModel;

/**
 * Tutup Hari — penutupan operasional harian: semua pendaftaran hari
 * ini yang masih menggantung (menunggu/dipanggil/diperiksa/terlewat)
 * dibatalkan, lalu ringkasannya disimpan ke arsip harian. Satu tanggal
 * hanya bisa ditutup sekali.
 */
class TutupHari extends BaseController
{
    protected $pendaftaranModel;
    protected $arsipModel;

    public function __construct()
    {
        $this->pendaftaranModel = new PendaftaranModel();
        $this->arsipModel       = new ArsipHarianModel();
    }

    /**
     * Halaman Tutup Hari: ringkasan hari ini + daftar arsip sebelumnya.
     * GET /tutup-hari
     */
    public function index()
    {
        $tanggal = date('Y-m-d');

        $hitung = $this->pendaftaranModel
            ->select('status, COUNT(id) AS total')
            ->where('DATE(tanggal_pendaftaran)', $tanggal)
            ->groupBy('status')
            ->findAll();
        $jumlah = ['menunggu' => 0, 'dipanggil' => 0, 'diperiksa' => 0, 'terlewat' => 0, 'selesai' => 0, 'batal' => 0, 'total' => 0];
        foreach ($hitung as $baris) {
            $jumlah[$baris['status']] = (int) $baris['total'];
            $jumlah['total'] += (int) $baris['total'];
        }

        return view('tutup-hari/index', [
            'tanggal'      => $tanggal,
            'jumlah'       => $jumlah,
            'sudahDitutup' => $this->arsipModel->byTanggal($tanggal) !== null,
            'arsip'        => $this->arsipModel->getSemua(),
        ]);
    }

    /**
     * Eksekusi Tutup Hari. POST /tutup-hari
     */
    public function tutup()
    {
        $tanggal = date('Y-m-d');

        if ($this->arsipModel->byTanggal($tanggal)) {
            return redirect()->to(base_url('tutup-hari'))
                ->with('error', 'Hari ini sudah ditutup. Penutupan hanya bisa dilakukan sekali sehari.');
        }

        $menggantung = $this->pendaftaranModel
            ->where('DATE(tanggal_pendaftaran)', $tanggal)
            ->whereIn('status', ['menunggu', 'dipanggil', 'diperiksa', 'terlewat'])
            ->findAll();

        $total   = (int) $this->pendaftaranModel
            ->where('DATE(tanggal_pendaftaran)', $tanggal)->countAllResults();
        $selesai = (int) $this->pendaftaranModel
            ->where('DATE(tanggal_pendaftaran)', $tanggal)
            ->where('status', 'selesai')->countAllResults();

        // Batalkan satu per satu lewat updateStatus supaya baris
        // kunjungan yang dibuat pendaftaran itu ikut terhapus — sama
        // seperti tombol Batal di halaman pendaftaran.
        $dibatalkan = 0;
        foreach ($menggantung as $row) {
            $hasil = $this->pendaftaranModel->updateStatus((int) $row['id'], 'batal');
            if ($hasil['ok']) {
                $dibatalkan++;
            }
        }

        if (! $this->arsipModel->insert([
            'tanggal'           => $tanggal,
            'total_pendaftaran' => $total,
            'selesai'           => $selesai,
            'dibatalkan'        => $dibatalkan,
        ])) {
            return redirect()->to(base_url('tutup-hari'))
                ->with('error', 'Gagal menyimpan arsip harian: ' . implode(' ', $this->arsipModel->errors()));
        }

        return redirect()->to(base_url('tutup-hari'))
            ->with('success', "Operasional hari ini ditutup. {$dibatalkan} antrean yang masih menggantung dibatalkan, {$selesai} selesai. Arsip tersimpan.");
    }
}
