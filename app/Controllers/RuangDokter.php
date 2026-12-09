<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DokterModel;
use App\Models\JadwalDokterModel;
use App\Models\PendaftaranModel;
use App\Models\PemeriksaanModel;
use App\Models\PoliklinikModel;

/**
 * Ruang Dokter — dokter bertugas melihat antrean polinya sendiri,
 * memanggil pasien, memeriksa (status Diperiksa), lalu menyelesaikan
 * konsultasi dengan catatan SOAP.
 *
 * Alur: Panggil Berikutnya (menunggu -> dipanggil) atau Periksa
 * langsung dari daftar tunggu (menunggu -> dipanggil -> diperiksa),
 * lalu Selesai Periksa menyimpan SOAP dan mengubah status menjadi
 * selesai dengan nama dokter terpilih sebagai dokter_pemeriksa.
 * Alur Selesai lama di halaman pendaftaran tetap jalan seperti biasa.
 */
class RuangDokter extends BaseController
{
    protected $dokterModel;
    protected $pendaftaranModel;
    protected $pemeriksaanModel;
    protected $poliklinikModel;

    public function __construct()
    {
        $this->dokterModel       = new DokterModel();
        $this->pendaftaranModel  = new PendaftaranModel();
        $this->pemeriksaanModel  = new PemeriksaanModel();
        $this->poliklinikModel   = new PoliklinikModel();
    }

    /**
     * Halaman ruang dokter. GET /ruang-dokter?dokter_id=DOK-001
     */
    public function index()
    {
        $tanggal   = date('Y-m-d');
        $dokters   = $this->dokterModel->getAktif();
        $dokterId  = (int) ($this->request->getGet('dokter_id') ?? 0);
        $dokter    = $dokterId > 0 ? $this->dokterModel->find($dokterId) : null;
        if (! $dokter && ! empty($dokters)) {
            $dokter = $dokters[0];
        }

        $poli        = null;
        $menunggu    = [];
        $aktif       = null;
        $selesaiHari = [];
        // Paginasi hanya untuk "Selesai Hari Ini" (?page=, 10/halaman);
        // daftar tunggu & pasien aktif tidak dipaginasi (antrean kerja).
        $page       = 1;
        $totalPages = 1;
        $total      = 0;
        $jadwalHariIni = null;
        if ($dokter && ! empty($dokter['kode_poliklinik'])) {
            $poli = $this->poliklinikModel->where('kode', $dokter['kode_poliklinik'])->first();
            $jadwalHariIni = (new JadwalDokterModel())->getJadwalHariIni((int) $dokter['id'], $tanggal);

            // Daftar tunggu poli ini hari ini (prioritas dulu, lalu nomor).
            $menunggu = $this->pendaftaranModel
                ->where('kode_poliklinik', $dokter['kode_poliklinik'])
                ->where('DATE(tanggal_pendaftaran)', $tanggal)
                ->where('status', 'menunggu')
                ->orderBy('prioritas', 'DESC')
                ->orderBy('nomor_antrian', 'ASC')
                ->findAll();
            $menunggu = $this->pendaftaranModel->attachNomorTampil($menunggu);

            // Pasien aktif = yang dipanggil / diperiksa TERAKHIR di poli
            // ini hari ini (sama logikanya dengan hero layar antrian).
            $aktif = $this->pendaftaranModel
                ->where('kode_poliklinik', $dokter['kode_poliklinik'])
                ->where('DATE(tanggal_pendaftaran)', $tanggal)
                ->whereIn('status', ['dipanggil', 'diperiksa'])
                ->orderBy('updated_at', 'DESC')
                ->orderBy('nomor_antrian', 'DESC')
                ->first();
            if ($aktif) {
                $aktif['pemeriksaan'] = $this->pendaftaranModel
                    ->getPemeriksaanByPendaftaranId((int) $aktif['id']);
                $aktif = $this->pendaftaranModel->attachNomorTampil([$aktif])[0];
            }

            // Riwayat kunjungan pasien aktif sebelumnya (tanpa
            // pendaftaran yang sedang aktif ini) — untuk dibaca dokter
            // saat memeriksa.
            $riwayatSebelumnya = ['rows' => [], 'total' => 0];
            if ($aktif) {
                $riwayatSebelumnya = $this->pendaftaranModel->getRiwayatSebelumnya(
                    $aktif['nik'] ?? '',
                    $aktif['no_rm'] ?? '',
                    (int) $aktif['id']
                );
            }

            // Selesai hari ini oleh dokter ini (nama dokter sama),
            // dipaginasi 10/halaman. countAllResults() me-reset builder,
            // jadi rantai where diulang untuk query halaman.
            $total = $this->pendaftaranModel
                ->where('kode_poliklinik', $dokter['kode_poliklinik'])
                ->where('DATE(tanggal_pendaftaran)', $tanggal)
                ->where('status', 'selesai')
                ->where('dokter_pemeriksa', $dokter['nama_dokter'])
                ->countAllResults();
            $totalPages = max(1, (int) ceil($total / 10));
            $page       = max(1, min((int) ($this->request->getGet('page') ?? 1), $totalPages));
            $selesaiHari = $this->pendaftaranModel
                ->where('kode_poliklinik', $dokter['kode_poliklinik'])
                ->where('DATE(tanggal_pendaftaran)', $tanggal)
                ->where('status', 'selesai')
                ->where('dokter_pemeriksa', $dokter['nama_dokter'])
                ->orderBy('updated_at', 'DESC')
                ->findAll(10, ($page - 1) * 10);
            $selesaiHari = $this->pendaftaranModel->attachNomorTampil($this->pendaftaranModel->attachPemeriksaan($selesaiHari));
        }

        return view('ruang-dokter/index', [
            'dokters'       => $dokters,
            'dokter'        => $dokter,
            'poli'          => $poli,
            'menunggu'      => $menunggu,
            'aktif'         => $aktif,
            'riwayatSebelumnya'      => $riwayatSebelumnya['rows'] ?? [],
            'riwayatSebelumnyaTotal' => $riwayatSebelumnya['total'] ?? 0,
            'selesaiHari'   => $selesaiHari,
            'page'          => $page,
            'totalPages'    => $totalPages,
            'total'         => $total,
            'jadwalHariIni' => $jadwalHariIni,
            'hariIni'       => JadwalDokterModel::hariDariTanggal($tanggal),
        ]);
    }

    /**
     * Panggil pasien berikutnya di poli dokter terpilih
     * (menunggu -> dipanggil). POST /ruang-dokter/panggil-berikutnya
     */
    public function panggilBerikutnya()
    {
        $dokterId = (int) ($this->request->getPost('dokter_id') ?? 0);
        $dokter   = $this->dokterModel->find($dokterId);
        if (! $dokter || empty($dokter['kode_poliklinik'])) {
            return redirect()->to(base_url('ruang-dokter'))->with('error', 'Pilih dokter yang sudah ditautkan ke poliklinik.');
        }

        $row = $this->pendaftaranModel->panggilBerikutnya($dokter['kode_poliklinik'], date('Y-m-d'));
        if (! $row) {
            return redirect()->to(base_url('ruang-dokter') . '?dokter_id=' . $dokterId)
                ->with('error', 'Tidak ada lagi pasien yang menunggu di ' . $dokter['nama_dokter'] . '.');
        }

        return redirect()->to(base_url('ruang-dokter') . '?dokter_id=' . $dokterId)
            ->with('success', 'Memanggil nomor ' . PendaftaranModel::formatNomor($this->poliklinikModel->getHurufMap()[$row['kode_poliklinik']] ?? null, $row['nomor_antrian']) . ' — ' . $row['nama_pasien'] . '.');
    }

    /**
     * Mulai periksa satu pendaftaran. Kalau masih menunggu, pasien
     * dipanggil dulu lalu langsung diperiksa (dua transisi yang
     * diizinkan, dalam satu aksi). POST /ruang-dokter/mulai-periksa/(:num)
     */
    public function mulaiPeriksa($id = null)
    {
        $dokterId = (int) ($this->request->getPost('dokter_id') ?? 0);
        $row      = $this->pendaftaranModel->find((int) $id);
        if (! $row) {
            return redirect()->to(base_url('ruang-dokter'))->with('error', 'Pendaftaran tidak ditemukan.');
        }

        $status = $row['status'] ?? 'menunggu';
        if ($status === 'menunggu') {
            $hasil = $this->pendaftaranModel->updateStatus((int) $id, 'dipanggil');
            if (! $hasil['ok']) {
                return redirect()->to(base_url('ruang-dokter') . '?dokter_id=' . $dokterId)->with('error', $hasil['error']);
            }
            $status = 'dipanggil';
        }
        if ($status === 'dipanggil') {
            $hasil = $this->pendaftaranModel->updateStatus((int) $id, 'diperiksa');
            if (! $hasil['ok']) {
                return redirect()->to(base_url('ruang-dokter') . '?dokter_id=' . $dokterId)->with('error', $hasil['error']);
            }
        } else {
            return redirect()->to(base_url('ruang-dokter') . '?dokter_id=' . $dokterId)
                ->with('error', 'Pasien dengan status ' . $status . ' tidak bisa mulai diperiksa.');
        }

        return redirect()->to(base_url('ruang-dokter') . '?dokter_id=' . $dokterId)
            ->with('success', 'Pasien ' . $row['nama_pasien'] . ' mulai diperiksa.');
    }

    /**
     * Selesai periksa: simpan SOAP lalu ubah status menjadi selesai
     * dengan nama dokter terpilih. S (keluhan) dan A (diagnosis) wajib.
     * POST /ruang-dokter/selesai-periksa/(:num)
     */
    public function selesaiPeriksa($id = null)
    {
        $dokterId = (int) ($this->request->getPost('dokter_id') ?? 0);
        $dokter   = $this->dokterModel->find($dokterId);
        $row      = $this->pendaftaranModel->find((int) $id);
        if (! $dokter || ! $row) {
            return redirect()->to(base_url('ruang-dokter'))->with('error', 'Dokter atau pendaftaran tidak ditemukan.');
        }
        if (! in_array($row['status'] ?? '', ['dipanggil', 'diperiksa'], true)) {
            return redirect()->to(base_url('ruang-dokter') . '?dokter_id=' . $dokterId)
                ->with('error', 'Hanya pasien yang sedang dipanggil / diperiksa yang bisa diselesaikan di sini.');
        }

        $soapS = trim($this->request->getPost('soap_s') ?? '');
        $soapO = trim($this->request->getPost('soap_o') ?? '');
        $soapA = trim($this->request->getPost('soap_a') ?? '');
        $soapP = trim($this->request->getPost('soap_p') ?? '');
        if ($soapS === '' || $soapA === '') {
            return redirect()->to(base_url('ruang-dokter') . '?dokter_id=' . $dokterId)
                ->with('error', 'Keluhan (S) dan Diagnosis (A) wajib diisi.');
        }

        $this->pendaftaranModel->db->transStart();
        if (! $this->pemeriksaanModel->insert([
            'pendaftaran_id' => (int) $id,
            'no_pendaftaran' => $row['no_pendaftaran'],
            'nama_dokter'    => $dokter['nama_dokter'],
            'soap_s'         => $soapS,
            'soap_o'         => $soapO !== '' ? $soapO : null,
            'soap_a'         => $soapA,
            'soap_p'         => $soapP !== '' ? $soapP : null,
        ])) {
            $this->pendaftaranModel->db->transRollback();

            return redirect()->to(base_url('ruang-dokter') . '?dokter_id=' . $dokterId)
                ->with('error', implode(' ', $this->pemeriksaanModel->errors()));
        }

        // Catatan lama ikut diisi diagnosis supaya riwayat pemeriksaan
        // dan portal tetap menampilkan diagnosanya seperti biasa.
        $hasil = $this->pendaftaranModel->updateStatus(
            (int) $id,
            'selesai',
            'Diagnosa: ' . $soapA,
            $dokter['nama_dokter']
        );
        if (! $hasil['ok']) {
            $this->pendaftaranModel->db->transRollback();

            return redirect()->to(base_url('ruang-dokter') . '?dokter_id=' . $dokterId)->with('error', $hasil['error']);
        }
        $this->pendaftaranModel->db->transComplete();

        if (! $this->pendaftaranModel->db->transStatus()) {
            return redirect()->to(base_url('ruang-dokter') . '?dokter_id=' . $dokterId)
                ->with('error', 'Gagal menyimpan rekam medis, silakan coba lagi.');
        }

        return redirect()->to(base_url('ruang-dokter') . '?dokter_id=' . $dokterId)
            ->with('success', 'Konsultasi ' . $row['nama_pasien'] . ' selesai. Rekam medis SOAP tersimpan.');
    }
}
