<?php

namespace App\Controllers;

use App\Models\PasienModel;
use App\Models\PendaftaranModel;
use App\Models\PoliklinikModel;
use CodeIgniter\RESTful\ResourceController;

class Pendaftaran extends ResourceController
{
    protected $modelName = 'App\Models\PendaftaranModel';
    protected $format = 'json';
    protected $poliklinikModel;

    public function __construct()
    {
        $this->poliklinikModel = new PoliklinikModel();
    }

    /**
     * Halaman Pendaftaran (Form & List)
     */
    public function index()
    {
        return view('pendaftaran/index');
    }

    /**
     * API: Get data pendaftaran.
     * Filter opsional: ?tanggal=YYYY-MM-DD (default: hari ini),
     * ?kode_poliklinik=POL-001, ?status=menunggu.
     */
    public function getData()
    {
        $tanggal         = $this->request->getGet('tanggal') ?: date('Y-m-d');
        $kodePoli        = $this->request->getGet('kode_poliklinik');
        $status          = $this->request->getGet('status');
        $perPage         = 10;
        $total           = $this->model->countAntrianHariIni($tanggal, $kodePoli ?: null, $status ?: null);
        $totalPages      = max(1, (int) ceil($total / $perPage));
        $page            = max(1, (int) ($this->request->getGet('page') ?: 1));
        $page            = min($page, $totalPages);
        $data = $this->model->getAntrianHariIni($tanggal, $kodePoli ?: null, $status ?: null, $page, $perPage);
        return $this->respond([
            'status' => 200,
            'data' => $data,
            'pagination' => [
                'page'        => $page,
                'per_page'    => $perPage,
                'total'       => $total,
                'total_pages' => $totalPages,
            ],
        ]);
    }

    /**
     * API: Ringkasan antrian hari ini per poliklinik — jumlah per status,
     * nomor yang sedang dipanggil, dan nomor antrian berikutnya.
     */
    public function antrianHariIni()
    {
        $tanggal = $this->request->getGet('tanggal') ?: date('Y-m-d');
        return $this->respond([
            'status'   => 200,
            'tanggal'  => $tanggal,
            'data'     => $this->model->getRingkasanAntrian($tanggal),
        ]);
    }

    /**
     * Layar antrian ruang tunggu (publik, tanpa login — untuk TV/monitor
     * di ruang tunggu). GET /layar-antrian
     */
    public function layarAntrian()
    {
        return view('pendaftaran/layar_antrian');
    }

    /**
     * Data layar antrian (publik): nomor yang terakhir dipanggil + nomor
     * yang sedang dipanggil dan daftar menunggu per poliklinik, hari ini.
     * GET /layar-antrian/data?tanggal=YYYY-MM-DD (default: hari ini)
     */
    public function layarAntrianData()
    {
        $tanggal = $this->request->getGet('tanggal') ?: date('Y-m-d');
        return $this->respond([
            'status'  => 200,
            'tanggal' => $tanggal,
            'data'    => $this->model->getLayarAntrian($tanggal),
        ]);
    }

    /**
     * API: Daftar poliklinik aktif dari master data.
     * Dipakai form pendaftaran, filter, dan laporan.
     */
    public function daftarPoliklinik()
    {
        return $this->respond([
            'status' => 200,
            'data'   => $this->poliklinikModel->getAktif(),
        ]);
    }

    /**
     * API: Cari pasien (nama / No. RM / NIK) untuk pengisi otomatis
     * form pendaftaran. GET pendaftaran/cari-pasien?q=andi
     */
    public function cariPasien()
    {
        $keyword = trim($this->request->getGet('q') ?? '');
        if (mb_strlen($keyword) < 2) {
            return $this->respond(['status' => 200, 'data' => []]);
        }

        return $this->respond([
            'status' => 200,
            'data'   => $this->model->cariPasien($keyword),
        ]);
    }

    /**
     * API: Ubah status satu pendaftaran (menunggu/dipanggil/terlewat/
     * selesai/batal). Alur yang diizinkan dijaga di model; transisi
     * tidak valid -> 422. Saat status menjadi 'selesai', field
     * catatan_pemeriksaan (opsional) ikut disimpan.
     */
    public function updateStatus($id = null)
    {
        $input  = $this->request->getJSON(true) ?? $this->request->getPost();
        $status = $input['status'] ?? null;

        if (! in_array($status, ['menunggu', 'dipanggil', 'diperiksa', 'terlewat', 'selesai', 'batal'], true)) {
            return $this->failValidationErrors(['status' => 'Status tidak valid.']);
        }

        $hasil = $this->model->updateStatus((int) $id, $status, $input['catatan_pemeriksaan'] ?? null, $input['dokter_pemeriksa'] ?? null);
        if (! $hasil['ok']) {
            return $this->respond(['status' => 422, 'message' => $hasil['error']], 422);
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Status pendaftaran diubah.',
            'data'    => $hasil['data'],
        ]);
    }

    /**
     * API: Ubah catatan pemeriksaan. Hanya boleh saat status 'selesai'.
     */
    public function updateCatatan($id = null)
    {
        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        $hasil = $this->model->updateCatatan((int) $id, (string) ($input['catatan_pemeriksaan'] ?? ''), $input['dokter_pemeriksa'] ?? null);
        if (! $hasil['ok']) {
            return $this->respond(['status' => 422, 'message' => $hasil['error']], 422);
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Catatan pemeriksaan disimpan.',
            'data'    => $hasil['data'],
        ]);
    }

    /**
     * API: Ubah data pendaftaran. Hanya boleh saat status 'menunggu'.
     * Kalau poliklinik atau tanggal berubah, nomor antrian dihitung ulang.
     */
    public function update($id = null)
    {
        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        $data = [];
        foreach (['nama_pasien', 'tanggal_lahir', 'alamat', 'jenis_kelamin', 'kode_poliklinik', 'tanggal_pendaftaran', 'no_hp', 'alergi'] as $field) {
            if (isset($input[$field])) {
                $data[$field] = $input[$field];
            }
        }
        // Jalur prioritas boleh diubah selama masih menunggu.
        if (isset($input['prioritas'])) {
            $data['prioritas'] = ! empty($input['prioritas']) ? 1 : 0;
        }

        if (isset($data['kode_poliklinik'])) {
            $poli = $this->poliklinikModel
                ->where('kode', $data['kode_poliklinik'])
                ->where('aktif', 1)
                ->first();
            if (! $poli) {
                return $this->failValidationErrors(['kode_poliklinik' => 'Poliklinik tidak ditemukan atau tidak aktif.']);
            }
            $data['nama_poliklinik'] = $poli['nama'];
        }

        if (isset($data['tanggal_pendaftaran']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['tanggal_pendaftaran'])) {
            $data['tanggal_pendaftaran'] .= ' ' . date('H:i:s');
        }

        $hasil = $this->model->updatePendaftaran((int) $id, $data);
        if (! $hasil['ok']) {
            return $this->respond(['status' => 422, 'message' => $hasil['error']], 422);
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Pendaftaran berhasil diubah.',
            'data'    => $hasil['data'],
        ]);
    }

    /**
     * API: Panggil pasien berikutnya di satu poliklinik — 'menunggu'
     * dengan nomor terkecil hari ini menjadi 'dipanggil'.
     */
    public function panggilBerikutnya($kodePoli = null)
    {
        $tanggal = $this->request->getGet('tanggal') ?: date('Y-m-d');
        $row     = $this->model->panggilBerikutnya($kodePoli, $tanggal);

        if (! $row) {
            return $this->respond([
                'status'  => 404,
                'message' => 'Tidak ada lagi pasien yang menunggu di poliklinik ini.',
            ], 404);
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Memanggil nomor antrian ' . $this->model->attachNomorTampil([$row])[0]['nomor_tampil'] . ' — ' . $row['nama_pasien'] . '.',
            'data'    => $row,
        ]);
    }

    /**
     * Panggil ulang nomor yang sedang dipanggil di satu poliklinik
     * (mis. pasien kelewat saat dipanggil pertama kali).
     */
    public function panggilUlang($kodePoli = null)
    {
        $tanggal = $this->request->getGet('tanggal') ?: date('Y-m-d');
        $row     = $this->model->panggilUlang($kodePoli, $tanggal);

        if (! $row) {
            return $this->respond([
                'status'  => 404,
                'message' => 'Belum ada nomor yang dipanggil di poliklinik ini.',
            ], 404);
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Memanggil ulang nomor antrian ' . $this->model->attachNomorTampil([$row])[0]['nomor_tampil'] . ' — ' . $row['nama_pasien'] . '.',
            'data'    => $row,
        ]);
    }

    /**
     * Panggil lagi pasien yang berstatus 'terlewat' di satu pendaftaran
     * (mis. pasien tidak datang saat dipanggil pertama kali).
     * POST /pendaftaran/panggil-terlewat/(:num)
     */
    public function panggilTerlewat($id = null)
    {
        $row = $this->model->panggilTerlewat((int) $id);

        if (! $row) {
            return $this->respond([
                'status'  => 404,
                'message' => 'Pendaftaran tidak ditemukan atau statusnya bukan Terlewat.',
            ], 404);
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Memanggil lagi nomor antrian ' . $this->model->attachNomorTampil([$row])[0]['nomor_tampil'] . ' — ' . $row['nama_pasien'] . '.',
            'data'    => $row,
        ]);
    }

    /**
     * Bukti pendaftaran untuk dicetak — 1 lembar A4.
     * GET /pendaftaran/bukti/(:num) — admin saja. Data lengkap
     * pendaftaran (pasien, RM, NIK, poli, nomor antrean, estimasi).
     */
    public function bukti($id = null)
    {
        $data = $this->model->find($id);
        if (! $data) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $data = $this->model->attachNomorTampil([$data])[0];

        return view('pendaftaran/bukti', [
            'pendaftaran' => $data,
            'estimasi'    => $this->model->estimasiTunggu((int) $id),
        ]);
    }

    /**
     * Tiket antrean untuk dicetak (halaman kecil, khusus print).
     * GET /pendaftaran/tiket/(:num) — admin saja. Menampilkan nomor
     * antrian besar, data pasien, poli, dan estimasi waktu tunggu.
     */
    public function tiket($id = null)
    {
        $data = $this->model->find($id);
        if (! $data) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $data = $this->model->attachNomorTampil([$data])[0];

        return view('pendaftaran/tiket', [
            'pendaftaran' => $data,
            'estimasi'    => $this->model->estimasiTunggu((int) $id),
        ]);
    }

    /**
     * Halaman Laporan Berdasarkan Poliklinik
     */
    public function laporan()
    {
        $start_date = $this->request->getGet('start_date');
        $end_date = $this->request->getGet('end_date');
        $kode_poliklinik = $this->request->getGet('kode_poliklinik'); // optional filter per poli

        $perPage = 10;
        $page    = (int) ($this->request->getGet('page') ?? 1);
        $data    = $this->model->getLaporanPoliklinik($kode_poliklinik, $start_date, $end_date, $page, $perPage);

        return view('pendaftaran/laporan', [
            'laporan' => $data['laporan'],
            'data_tabel' => $data['data_tabel'],
            'total' => $data['total_tabel'],
            'page' => $data['page'],
            'totalPages' => max(1, (int) ceil($data['total_tabel'] / $perPage)),
            'start_date' => $start_date,
            'end_date' => $end_date,
            'kode_poliklinik' => $kode_poliklinik,
            'polis' => $this->poliklinikModel->getAktif(),
        ]);
    }

    /**
     * Halaman Laporan Berdasarkan Data Pasien
     */
    public function laporan_pasien()
    {
        $start_date = $this->request->getGet('start_date');
        $end_date = $this->request->getGet('end_date');

        $perPage   = 10;
        $page      = (int) ($this->request->getGet('page') ?? 1);
        $statistik = $this->model->getStatistikPasien($start_date, $end_date, $page, $perPage);

        return view('pendaftaran/laporan_pasien', [
            'statistik' => $statistik,
            'total' => $statistik['total_tabel'],
            'page' => $statistik['page'],
            'totalPages' => max(1, (int) ceil($statistik['total_tabel'] / $perPage)),
            'start_date' => $start_date,
            'end_date' => $end_date
        ]);
    }

    /**
     * Export laporan per poliklinik ke CSV.
     * GET /pendaftaran/laporan/export — filter sama dengan halaman
     * laporan (?start_date, ?end_date, ?kode_poliklinik). File memakai
     * pemisah ';' dan BOM UTF-8 supaya langsung terbuka rapi di Excel
     * Indonesia.
     */
    public function exportLaporan()
    {
        $start_date = $this->request->getGet('start_date');
        $end_date = $this->request->getGet('end_date');
        $kode_poliklinik = $this->request->getGet('kode_poliklinik');

        $data = $this->model->getLaporanPoliklinik($kode_poliklinik, $start_date, $end_date);

        return $this->unduhCsv('laporan-poliklinik-' . date('Y-m-d'), $data['data_tabel']);
    }

    /**
     * Export laporan per pasien ke CSV.
     * GET /pendaftaran/laporan-pasien/export — filter sama dengan halaman
     * laporan pasien (?start_date, ?end_date).
     */
    public function exportLaporanPasien()
    {
        $start_date = $this->request->getGet('start_date');
        $end_date = $this->request->getGet('end_date');

        $statistik = $this->model->getStatistikPasien($start_date, $end_date);

        return $this->unduhCsv('laporan-pasien-' . date('Y-m-d'), $statistik['data_tabel']);
    }

    /**
     * Bangun file CSV dari baris-baris pendaftaran dan kembalikan sebagai
     * unduhan. Dibangun di memori (php://temp) supaya header HTTP tetap
     * terkirim dengan benar lewat Response CodeIgniter.
     */
    private function unduhCsv(string $namaFile, array $rows)
    {
        $tmp = fopen('php://temp', 'r+');
        fwrite($tmp, "\xEF\xBB\xBF"); // BOM UTF-8 untuk Excel
        fputcsv($tmp, [
            'No Pendaftaran', 'Tanggal Daftar', 'Nama Pasien', 'No RM', 'NIK',
            'Jenis Kelamin', 'Poliklinik', 'No Antrian', 'Status',
            'Dokter Pemeriksa', 'Catatan Pemeriksaan',
        ], ';');
        foreach ($rows as $r) {
            fputcsv($tmp, [
                $r['no_pendaftaran'] ?? '',
                $r['tanggal_pendaftaran'] ?? '',
                $r['nama_pasien'] ?? '',
                $r['no_rm'] ?? '',
                $r['nik'] ?? '',
                ($r['jenis_kelamin'] ?? '') === 'L' ? 'Laki-Laki' : 'Perempuan',
                $r['nama_poliklinik'] ?? '',
                $r['nomor_antrian'] ?? '',
                $r['status'] ?? '',
                $r['dokter_pemeriksa'] ?? '',
                $r['catatan_pemeriksaan'] ?? '',
            ], ';');
        }
        rewind($tmp);
        $csv = stream_get_contents($tmp);
        fclose($tmp);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $namaFile . '.csv"')
            ->setHeader('Cache-Control', 'no-store')
            ->setBody($csv);
    }

    /**
     * Halaman Detail Pasien Terdaftar
     */
    public function detail($id = null)
    {
        $data = $this->model->find($id);
        if (!$data) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $data = $this->model->attachNomorTampil([$data])[0];

        return view('pendaftaran/detail', [
            'pendaftaran' => $data,
            'pemeriksaan' => $this->model->getPemeriksaanByPendaftaranId((int) $id),
        ]);
    }

    /**
     * Halaman Riwayat Kunjungan
     */
    public function riwayat()
    {
        $keyword = $this->request->getGet('keyword');

        $perPage = 10;
        $page    = (int) ($this->request->getGet('page') ?? 1);
        $hasil   = $this->model->getRiwayatKunjungan($keyword, $page, $perPage);

        return view('pendaftaran/riwayat', [
            'riwayat' => $hasil['rows'],
            'total' => $hasil['total'],
            'page' => $hasil['page'],
            'totalPages' => max(1, (int) ceil($hasil['total'] / $perPage)),
            'keyword' => $keyword
        ]);
    }

    /**
     * Proses Simpan Data Pendaftaran Baru.
     *
     * Alur yang terhubung:
     * - Pasien dicari dari data pasien (NIK). No. RM boleh kosong untuk
     *   pasien baru -> dibuat otomatis RM-XXXXX (pola yang sama dengan
     *   pendaftaran akun pasien). No. RM yang diisi tidak boleh milik
     *   pasien dengan NIK lain.
     * - Poliklinik wajib dari master data (yang aktif).
     * - Dalam satu transaksi: buat baris kunjungan di tabel `pasien`
     *   (supaya pendaftaran langsung masuk riwayat kunjungan
     *   dan portal pasien), lalu buat pendaftaran dengan nomor antrian
     *   dan kunjungan_id yang menunjuk baris kunjungan itu.
     */
    public function store()
    {
        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        $nik = trim($input['nik'] ?? '');
        if (strlen($nik) !== 16 || ! is_numeric($nik)) {
            return $this->failValidationErrors(['nik' => 'NIK wajib diisi tepat 16 digit angka.']);
        }

        $poli = $this->poliklinikModel
            ->where('kode', $input['kode_poliklinik'] ?? '')
            ->where('aktif', 1)
            ->first();
        if (! $poli) {
            return $this->failValidationErrors(['kode_poliklinik' => 'Poliklinik tidak ditemukan atau tidak aktif.']);
        }
        $input['nama_poliklinik'] = $poli['nama'];

        // Jalur prioritas (lansia >=60 thn, ibu hamil, disabilitas):
        // checkbox form mengirim "on" kalau dicentang, tidak ada kalau
        // tidak — normalkan ke 1/0 sebelum disimpan.
        $input['prioritas'] = ! empty($input['prioritas']) ? 1 : 0;

        // No. RM: kosong -> pakai RM lama kalau NIK sudah terdaftar,
        // baru generate kalau NIK benar-benar baru. Diisi -> pastikan
        // bukan milik NIK lain.
        $noRm = trim($input['no_rm'] ?? '');
        $pasienModel = new PasienModel();
        if ($noRm === '') {
            $lama = $pasienModel->where('nik', $nik)->first();
            $noRm = $lama ? $lama['no_rm'] : $this->model->generateNoRm();
        } else {
            $pemilik = $pasienModel->where('no_rm', $noRm)->first();
            if ($pemilik && $pemilik['nik'] !== $nik) {
                return $this->failValidationErrors(['no_rm' => 'No. RM ini sudah dipakai pasien lain.']);
            }
        }
        $input['no_rm'] = $noRm;

        // Tanggal pendaftaran: boleh tanggal saja (Y-m-d) -> jam memakai jam sekarang.
        $tanggal = trim($input['tanggal_pendaftaran'] ?? '');
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            $tanggal .= ' ' . date('H:i:s');
        }
        if ($tanggal === '' || ! strtotime($tanggal)) {
            $tanggal = date('Y-m-d H:i:s');
        }
        $input['tanggal_pendaftaran'] = $tanggal;

        // Autogenerate if empty. Tambah suffix acak jika nomor yang
        // dihasilkan sudah dipakai (dua pendaftaran di detik yang sama),
        // karena no_pendaftaran bersifat unik di database.
        if (empty($input['no_pendaftaran'])) {
            $input['no_pendaftaran'] = 'REG-' . date('YmdHis');
        }
        while ($this->model->where('no_pendaftaran', $input['no_pendaftaran'])->first()) {
            $input['no_pendaftaran'] = 'REG-' . date('YmdHis') . '-' . str_pad((string) mt_rand(0, 999), 3, '0', STR_PAD_LEFT);
        }

        // No. HP dan alergi (opsional) diteruskan apa adanya.
        $input['no_hp']  = trim($input['no_hp'] ?? '') !== '' ? trim($input['no_hp']) : null;
        $input['alergi'] = trim($input['alergi'] ?? '') !== '' ? trim($input['alergi']) : null;
        $input['nik']    = $nik;

        // Simpan lewat model — transaksi kunjungan + nomor antrian ada
        // di PendaftaranModel::daftarPasien (dipakai juga check-in
        // booking, supaya logika nomor tidak ditulis dua kali).
        $hasil = $this->model->daftarPasien($input);
        if (! $hasil['ok']) {
            return $this->failValidationErrors($hasil['errors'] ?? ['Gagal menyimpan pendaftaran.']);
        }
        $input = $this->model->attachNomorTampil([$hasil['data']])[0];

        return $this->respondCreated([
            'status' => 201,
            'message' => 'Pendaftaran pasien berhasil. Nomor antrian: ' . $input['nomor_tampil'] . '.',
            'data' => $input
        ]);
    }
}
