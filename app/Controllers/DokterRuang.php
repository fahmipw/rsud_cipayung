<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DokterAkunModel;
use App\Models\DokterModel;
use App\Models\JadwalDokterModel;
use App\Models\PendaftaranModel;
use App\Models\PemeriksaanModel;
use App\Models\PoliklinikModel;

/**
 * Ruang Dokter versi dokter (login sendiri).
 * Bedanya dengan RuangDokter (admin): dokternya tetap — diambil dari
 * session login, bukan dari dropdown. Dokter hanya melihat antrean
 * polinya sendiri, dan nama dokter pemeriksa diisi otomatis dari
 * nama dokter yang login (bukan dari input request).
 *
 * Alur sama seperti versi admin: Panggil Berikutnya (menunggu ->
 * dipanggil) atau Periksa langsung dari daftar tunggu, lalu Selesai
 * Periksa menyimpan SOAP dan mengubah status menjadi selesai.
 */
class DokterRuang extends BaseController
{
    protected $dokterModel;
    protected $akunModel;
    protected $pendaftaranModel;
    protected $pemeriksaanModel;
    protected $poliklinikModel;

    public function __construct()
    {
        $this->dokterModel      = new DokterModel();
        $this->akunModel        = new DokterAkunModel();
        $this->pendaftaranModel = new PendaftaranModel();
        $this->pemeriksaanModel = new PemeriksaanModel();
        $this->poliklinikModel  = new PoliklinikModel();
    }

    /**
     * Dokter yang sedang login (dari session). Null bila tidak ada.
     */
    protected function dokterLogin(): ?array
    {
        $dokterId = (int) (session()->get('dokterId') ?? 0);
        if ($dokterId <= 0) {
            return null;
        }

        return $this->dokterModel->find($dokterId);
    }

    /**
     * Halaman ruang dokter. GET /dokter/ruang
     */
    public function index()
    {
        $tanggal  = date('Y-m-d');
        $dokter   = $this->dokterLogin();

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
            'dokters'       => [],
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
            'modeDokter'    => true,
        ]);
    }

    /**
     * Panggil pasien berikutnya di poli dokter yang login
     * (menunggu -> dipanggil). POST /dokter/ruang/panggil-berikutnya
     */
    public function panggilBerikutnya()
    {
        $dokter = $this->dokterLogin();
        if (! $dokter || empty($dokter['kode_poliklinik'])) {
            return redirect()->to(base_url('dokter/ruang'))->with('error', 'Akun Anda belum ditautkan ke poliklinik. Minta admin menautkannya di menu Dokter.');
        }

        $row = $this->pendaftaranModel->panggilBerikutnya($dokter['kode_poliklinik'], date('Y-m-d'));
        if (! $row) {
            return redirect()->to(base_url('dokter/ruang'))
                ->with('error', 'Tidak ada lagi pasien yang menunggu di ' . $dokter['nama_dokter'] . '.');
        }

        return redirect()->to(base_url('dokter/ruang'))
            ->with('success', 'Memanggil nomor ' . PendaftaranModel::formatNomor($this->poliklinikModel->getHurufMap()[$row['kode_poliklinik']] ?? null, $row['nomor_antrian']) . ' — ' . $row['nama_pasien'] . '.');
    }

    /**
     * Panggil ulang nomor yang sedang dipanggil di poli dokter
     * yang login (dipakai tombol "Panggil Ulang" di banner pasien).
     * POST /dokter/ruang/panggil-ulang/(:segment) — JSON.
     */
    public function panggilUlang($kodePoli = null)
    {
        $dokter = $this->dokterLogin();
        if (! $dokter || empty($dokter['kode_poliklinik']) || $kodePoli !== $dokter['kode_poliklinik']) {
            return $this->response->setJSON([
                'status'  => 403,
                'message' => 'Anda hanya bisa memanggil ulang antrean poliklinik Anda sendiri.',
            ])->setStatusCode(403);
        }

        $row = $this->pendaftaranModel->panggilUlang($kodePoli, date('Y-m-d'));
        if (! $row) {
            return $this->response->setJSON([
                'status'  => 404,
                'message' => 'Belum ada nomor yang dipanggil di poliklinik ini.',
            ])->setStatusCode(404);
        }

        return $this->response->setJSON([
            'status'  => 200,
            'message' => 'Memanggil ulang nomor antrian ' . $this->pendaftaranModel->attachNomorTampil([$row])[0]['nomor_tampil'] . ' — ' . $row['nama_pasien'] . '.',
            'data'    => $row,
        ]);
    }

    /**
     * Mulai periksa satu pendaftaran. Kalau masih menunggu, pasien
     * dipanggil dulu lalu langsung diperiksa. Hanya pendaftaran
     * poli dokter yang login yang boleh diperiksa di sini.
     * POST /dokter/ruang/mulai-periksa/(:num)
     */
    public function mulaiPeriksa($id = null)
    {
        $dokter = $this->dokterLogin();
        $row    = $this->pendaftaranModel->find((int) $id);
        if (! $dokter || ! $row) {
            return redirect()->to(base_url('dokter/ruang'))->with('error', 'Pendaftaran tidak ditemukan.');
        }
        if (($row['kode_poliklinik'] ?? '') !== $dokter['kode_poliklinik']) {
            return redirect()->to(base_url('dokter/ruang'))
                ->with('error', 'Pendaftaran ini bukan antrean poliklinik Anda.');
        }

        $status = $row['status'] ?? 'menunggu';
        if ($status === 'menunggu') {
            $hasil = $this->pendaftaranModel->updateStatus((int) $id, 'dipanggil');
            if (! $hasil['ok']) {
                return redirect()->to(base_url('dokter/ruang'))->with('error', $hasil['error']);
            }
            $status = 'dipanggil';
        }
        if ($status === 'dipanggil') {
            $hasil = $this->pendaftaranModel->updateStatus((int) $id, 'diperiksa');
            if (! $hasil['ok']) {
                return redirect()->to(base_url('dokter/ruang'))->with('error', $hasil['error']);
            }
        } else {
            return redirect()->to(base_url('dokter/ruang'))
                ->with('error', 'Pasien dengan status ' . $status . ' tidak bisa mulai diperiksa.');
        }

        return redirect()->to(base_url('dokter/ruang'))
            ->with('success', 'Pasien ' . $row['nama_pasien'] . ' mulai diperiksa.');
    }

    /**
     * Selesai periksa: simpan SOAP lalu ubah status menjadi selesai.
     * Nama dokter pemeriksa diambil dari dokter yang login — BUKAN
     * dari input request. S (keluhan) dan A (diagnosis) wajib.
     * POST /dokter/ruang/selesai-periksa/(:num)
     */
    public function selesaiPeriksa($id = null)
    {
        $dokter = $this->dokterLogin();
        $row    = $this->pendaftaranModel->find((int) $id);
        if (! $dokter || ! $row) {
            return redirect()->to(base_url('dokter/ruang'))->with('error', 'Dokter atau pendaftaran tidak ditemukan.');
        }
        if (($row['kode_poliklinik'] ?? '') !== $dokter['kode_poliklinik']) {
            return redirect()->to(base_url('dokter/ruang'))
                ->with('error', 'Pendaftaran ini bukan antrean poliklinik Anda.');
        }
        if (! in_array($row['status'] ?? '', ['dipanggil', 'diperiksa'], true)) {
            return redirect()->to(base_url('dokter/ruang'))
                ->with('error', 'Hanya pasien yang sedang dipanggil / diperiksa yang bisa diselesaikan di sini.');
        }

        $soapS = trim($this->request->getPost('soap_s') ?? '');
        $soapO = trim($this->request->getPost('soap_o') ?? '');
        $soapA = trim($this->request->getPost('soap_a') ?? '');
        $soapP = trim($this->request->getPost('soap_p') ?? '');
        if ($soapS === '' || $soapA === '') {
            return redirect()->to(base_url('dokter/ruang'))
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

            return redirect()->to(base_url('dokter/ruang'))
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

            return redirect()->to(base_url('dokter/ruang'))->with('error', $hasil['error']);
        }
        $this->pendaftaranModel->db->transComplete();

        if (! $this->pendaftaranModel->db->transStatus()) {
            return redirect()->to(base_url('dokter/ruang'))
                ->with('error', 'Gagal menyimpan rekam medis, silakan coba lagi.');
        }

        return redirect()->to(base_url('dokter/ruang'))
            ->with('success', 'Konsultasi ' . $row['nama_pasien'] . ' selesai. Rekam medis SOAP tersimpan.');
    }

    /**
     * Riwayat Saya — daftar pemeriksaan yang dilakukan dokter
     * yang login, terbaru dulu. GET /dokter/riwayat
     */
    public function riwayat()
    {
        $dokter = $this->dokterLogin();
        if (! $dokter) {
            return redirect()->to(base_url('login-dokter'));
        }

        // Riwayat Saya dipaginasi 10/halaman (?page=, clamp 1..totalPages).
        // countAllResults() me-reset builder, jadi rantai join+where
        // diulang untuk query halaman.
        $perPage    = 10;
        $total      = $this->pemeriksaanModel
            ->join('pendaftaran', 'pendaftaran.id = pemeriksaan.pendaftaran_id', 'left')
            ->where('pemeriksaan.nama_dokter', $dokter['nama_dokter'])
            ->countAllResults();
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page       = max(1, min((int) ($this->request->getGet('page') ?? 1), $totalPages));

        $rows = $this->pemeriksaanModel
            ->select('pemeriksaan.*, pendaftaran.nama_pasien, pendaftaran.no_rm, pendaftaran.nama_poliklinik, pendaftaran.tanggal_pendaftaran')
            ->join('pendaftaran', 'pendaftaran.id = pemeriksaan.pendaftaran_id', 'left')
            ->where('pemeriksaan.nama_dokter', $dokter['nama_dokter'])
            ->orderBy('pemeriksaan.created_at', 'DESC')
            ->findAll($perPage, ($page - 1) * $perPage);

        return view('dokter/riwayat', [
            'dokter'     => $dokter,
            'rows'       => $rows,
            'page'       => $page,
            'totalPages' => $totalPages,
            'total'      => $total,
        ]);
    }

    /**
     * Cetak resep satu pemeriksaan.
     * GET /dokter/ruang/resep/(:num) — hanya resep dari pemeriksaan
     * dokter yang login sendiri; resep dokter lain ditolak.
     */
    public function resep($id = null)
    {
        $dokter = $this->dokterLogin();
        if (! $dokter) {
            return redirect()->to(base_url('login-dokter'));
        }

        $data = $this->pemeriksaanModel->getResepData((int) $id);
        if (! $data || ! $data['pemeriksaan']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        if (($data['pemeriksaan']['nama_dokter'] ?? '') !== $dokter['nama_dokter']) {
            return redirect()->to(base_url('dokter/ruang'))
                ->with('error', 'Resep ini bukan dari pemeriksaan Anda.');
        }

        return view('pemeriksaan/resep', [
            'pemeriksaan' => $data['pemeriksaan'],
            'pendaftaran' => $data['pendaftaran'],
            'dokter'      => $data['dokter'],
            'umur'        => $data['umur'],
            'kembaliUrl'  => base_url('dokter/ruang'),
            'kembaliLabel' => 'Kembali ke Ruang Dokter',
        ]);
    }

    /**
     * Form ganti password. GET /dokter/ganti-password
     */
    public function gantiPassword()
    {
        $dokter = $this->dokterLogin();
        if (! $dokter) {
            return redirect()->to(base_url('login-dokter'));
        }

        return view('dokter/ganti_password', ['dokter' => $dokter]);
    }

    /**
     * Simpan password baru. POST /dokter/ganti-password
     */
    public function simpanPasswordBaru()
    {
        $dokter = $this->dokterLogin();
        if (! $dokter) {
            return redirect()->to(base_url('login-dokter'));
        }

        $akun = $this->akunModel->where('dokter_id', (int) $dokter['id'])->first();
        if (! $akun) {
            return redirect()->to(base_url('dokter/ganti-password'))
                ->with('error', 'Akun Anda tidak ditemukan. Minta admin membuatkan akun baru.');
        }

        $lama       = $this->request->getPost('password_lama') ?? '';
        $baru       = $this->request->getPost('password_baru') ?? '';
        $konfirmasi = $this->request->getPost('password_konfirmasi') ?? '';

        if (! password_verify($lama, $akun['password'])) {
            return redirect()->to(base_url('dokter/ganti-password'))
                ->with('error', 'Password lama salah.');
        }
        if (strlen($baru) < 6) {
            return redirect()->to(base_url('dokter/ganti-password'))
                ->with('error', 'Password baru minimal 6 karakter.');
        }
        if ($baru !== $konfirmasi) {
            return redirect()->to(base_url('dokter/ganti-password'))
                ->with('error', 'Konfirmasi password baru tidak cocok.');
        }

        $this->akunModel->update((int) $akun['id'], ['password' => password_hash($baru, PASSWORD_DEFAULT)]);

        return redirect()->to(base_url('dokter/ruang'))
            ->with('success', 'Password berhasil diganti. Gunakan password baru saat login berikutnya.');
    }
}
