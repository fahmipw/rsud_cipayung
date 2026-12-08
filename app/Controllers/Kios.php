<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PasienModel;
use App\Models\PendaftaranModel;
use App\Models\PoliklinikModel;
use CodeIgniter\RESTful\ResourceController;

/**
 * Kios mandiri (publik, tanpa login) — pasien mengambil nomor antrean
 * sendiri di tablet depan loket. Alur: pilih poliklinik -> isi form
 * (cari pasien terdaftar / pasien baru) -> nomor antrean berhuruf +
 * estimasi tunggu -> cetak.
 *
 * Nomor antrean memakai PendaftaranModel::daftarPasien() yang sama
 * dengan loket, jadi penomoran konsisten (per poli per hari).
 */
class Kios extends ResourceController
{
    protected $format = 'json';
    protected $poliklinikModel;
    protected $pendaftaranModel;

    public function __construct()
    {
        $this->poliklinikModel  = new PoliklinikModel();
        $this->pendaftaranModel = new PendaftaranModel();
    }

    /**
     * Halaman kios: pilih poliklinik, lalu form pendaftaran mandiri.
     * GET /kios
     */
    public function index()
    {
        $tanggal = date('Y-m-d');
        $polis   = $this->poliklinikModel->getAktif();
        $huruf   = $this->poliklinikModel->getHurufMap();

        // Antrean menunggu per poli hari ini, supaya pasien tahu
        // seberapa ramai poli itu sebelum memilih.
        $menunggu = [];
        foreach ($polis as $p) {
            $menunggu[$p['kode']] = (int) $this->pendaftaranModel
                ->where('kode_poliklinik', $p['kode'])
                ->where('DATE(tanggal_pendaftaran)', $tanggal)
                ->where('status', 'menunggu')
                ->countAllResults();
        }

        return view('kios/index', [
            'polis'    => $polis,
            'huruf'    => $huruf,
            'menunggu' => $menunggu,
        ]);
    }

    /**
     * API publik: cari pasien (nama / No. RM / NIK) untuk isi otomatis
     * form kios — sama seperti form loket. GET /kios/cari-pasien?q=...
     */
    public function cariPasien()
    {
        $keyword = trim($this->request->getGet('q') ?? '');
        if (mb_strlen($keyword) < 2) {
            return $this->respond(['status' => 200, 'data' => []]);
        }

        return $this->respond([
            'status' => 200,
            'data'   => $this->pendaftaranModel->cariPasien($keyword),
        ]);
    }

    /**
     * Simpan pendaftaran dari kios. Validasi sama seperti loket:
     * NIK 16 digit, poli aktif, No. RM dipakai ulang bila NIK sudah
     * terdaftar (atau dibuat bila baru), RM milik NIK lain ditolak.
     * POST /kios/store (publik, tanpa login)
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

        $input['prioritas'] = ! empty($input['prioritas']) ? 1 : 0;

        $noRm = trim($input['no_rm'] ?? '');
        $pasienModel = new PasienModel();
        if ($noRm === '') {
            $lama = $pasienModel->where('nik', $nik)->first();
            $noRm = $lama ? $lama['no_rm'] : $this->pendaftaranModel->generateNoRm();
        } else {
            $pemilik = $pasienModel->where('no_rm', $noRm)->first();
            if ($pemilik && $pemilik['nik'] !== $nik) {
                return $this->failValidationErrors(['no_rm' => 'No. RM ini sudah dipakai pasien lain.']);
            }
        }
        $input['no_rm'] = $noRm;
        $input['nik']   = $nik;

        $input['tanggal_pendaftaran'] = date('Y-m-d H:i:s');

        if (empty($input['no_pendaftaran'])) {
            $input['no_pendaftaran'] = 'REG-' . date('YmdHis');
        }
        while ($this->pendaftaranModel->where('no_pendaftaran', $input['no_pendaftaran'])->first()) {
            $input['no_pendaftaran'] = 'REG-' . date('YmdHis') . '-' . str_pad((string) mt_rand(0, 999), 3, '0', STR_PAD_LEFT);
        }

        $input['no_hp']  = trim($input['no_hp'] ?? '') !== '' ? trim($input['no_hp']) : null;
        $input['alergi'] = trim($input['alergi'] ?? '') !== '' ? trim($input['alergi']) : null;
        $input['keluhan'] = trim($input['keluhan'] ?? '') !== '' ? trim($input['keluhan']) : null;

        $hasil = $this->pendaftaranModel->daftarPasien($input);
        if (! $hasil['ok']) {
            return $this->failValidationErrors($hasil['errors'] ?? ['Gagal menyimpan pendaftaran.']);
        }
        $data = $this->pendaftaranModel->attachNomorTampil([$hasil['data']])[0];

        return $this->respondCreated([
            'status'  => 201,
            'message' => 'Pendaftaran berhasil. Nomor antrian: ' . $data['nomor_tampil'] . '.',
            'data'    => $data,
        ]);
    }

    /**
     * Layar sukses kios: nomor antrean besar berhuruf + estimasi tunggu.
     * GET /kios/sukses/(:num)
     */
    public function sukses($id = null)
    {
        $data = $this->pendaftaranModel->find((int) $id);
        if (! $data) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $data = $this->pendaftaranModel->attachNomorTampil([$data])[0];

        return view('kios/sukses', [
            'pendaftaran' => $data,
            'estimasi'    => $this->pendaftaranModel->estimasiTunggu((int) $id),
        ]);
    }
}
