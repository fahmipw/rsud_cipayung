<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\PasienModel;
use App\Models\PendaftaranModel;
use App\Models\PoliklinikModel;
use CodeIgniter\RESTful\ResourceController;

/**
 * Janji temu (booking) — pasien dijadwalkan dulu, lalu check-in di
 * hari-H menjadi pendaftaran dengan nomor antrian (logika nomor yang
 * sama dengan loket, lewat PendaftaranModel::daftarPasien).
 */
class Booking extends ResourceController
{
    protected $format = 'json';
    protected $modelName = 'App\Models\BookingModel';
    protected $poliklinikModel;
    protected $pendaftaranModel;

    public function __construct()
    {
        $this->poliklinikModel  = new PoliklinikModel();
        $this->pendaftaranModel = new PendaftaranModel();
    }

    /**
     * Halaman daftar booking + form tambah.
     * GET /booking
     */
    public function index()
    {
        $perPage = 10;
        $page    = (int) ($this->request->getGet('page') ?? 1);
        $hasil   = $this->model->getSemua($page, $perPage);

        return view('booking/index', [
            'bookings'   => $hasil['rows'],
            'total'      => $hasil['total'],
            'page'       => $hasil['page'],
            'totalPages' => max(1, (int) ceil($hasil['total'] / $perPage)),
            'polis'      => $this->poliklinikModel->getAktif(),
        ]);
    }

    /**
     * API: booking yang masih terjadwal untuk satu tanggal (default:
     * hari ini) — dipakai seksi check-in di halaman pendaftaran.
     * GET /booking/hari-ini?tanggal=YYYY-MM-DD
     */
    public function hariIni()
    {
        $tanggal = $this->request->getGet('tanggal') ?: date('Y-m-d');
        $perPage    = 10;
        $total      = $this->model->countTerjadwal($tanggal);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page       = max(1, (int) ($this->request->getGet('page') ?: 1));
        $page       = min($page, $totalPages);

        return $this->respond([
            'status' => 200,
            'data'   => $this->model->getTerjadwal($tanggal, $page, $perPage),
            'pagination' => [
                'page'        => $page,
                'per_page'    => $perPage,
                'total'       => $total,
                'total_pages' => $totalPages,
            ],
        ]);
    }

    /**
     * API: dokter yang praktik di satu poli pada satu tanggal.
     * Dipakai form booking: setelah poli + tanggal dipilih, tampilkan
     * dokter yang praktik hari itu (atau peringatan bila tidak ada).
     * GET /booking/jadwal?kode_poli=POL-001&tanggal=YYYY-MM-DD
     */
    public function jadwal()
    {
        $kodePoli = trim($this->request->getGet('kode_poli') ?? '');
        $tanggal  = trim($this->request->getGet('tanggal') ?? '');
        if ($kodePoli === '' || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            return $this->respond(['status' => 200, 'data' => []]);
        }

        $dokters = (new \App\Models\JadwalDokterModel())->getDokterPraktik($kodePoli, $tanggal);
        foreach ($dokters as &$d) {
            $d['jam_mulai']   = substr($d['jam_mulai'], 0, 5);
            $d['jam_selesai'] = substr($d['jam_selesai'], 0, 5);
        }
        unset($d);

        return $this->respond([
            'status' => 200,
            'hari'   => \App\Models\JadwalDokterModel::hariDariTanggal($tanggal),
            'data'   => $dokters,
        ]);
    }

    /**
     * Tambah booking baru. NIK 16 digit, tanggal tidak boleh lampau,
     * poli wajib dari master data. POST /booking/store
     */
    public function store()
    {
        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        $nik = trim($input['nik'] ?? '');
        if (strlen($nik) !== 16 || ! is_numeric($nik)) {
            return $this->failValidationErrors(['nik' => 'NIK wajib diisi tepat 16 digit angka.']);
        }

        $tanggal = trim($input['tanggal_booking'] ?? '');
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) || $tanggal < date('Y-m-d')) {
            return $this->failValidationErrors(['tanggal_booking' => 'Tanggal booking tidak boleh lampau.']);
        }

        $poli = $this->poliklinikModel
            ->where('kode', $input['kode_poliklinik'] ?? '')
            ->where('aktif', 1)
            ->first();
        if (! $poli) {
            return $this->failValidationErrors(['kode_poliklinik' => 'Poliklinik tidak ditemukan atau tidak aktif.']);
        }

        // No. RM: kosong -> pakai RM lama kalau NIK sudah terdaftar,
        // baru generate kalau NIK benar-benar baru. Diisi -> pastikan
        // bukan milik NIK lain (sama seperti loket pendaftaran).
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

        $data = [
            'kode_booking'    => $this->model->generateKode($tanggal),
            'nama_pasien'     => trim($input['nama_pasien'] ?? ''),
            'nik'             => $nik,
            'no_rm'           => $noRm,
            'tanggal_booking' => $tanggal,
            'kode_poliklinik' => $poli['kode'],
            'nama_poliklinik' => $poli['nama'],
            'jam'             => trim($input['jam'] ?? '') !== '' ? trim($input['jam']) : null,
            'tanggal_lahir'   => trim($input['tanggal_lahir'] ?? ''),
            'alamat'          => trim($input['alamat'] ?? ''),
            'jenis_kelamin'   => $input['jenis_kelamin'] ?? 'L',
            'keluhan'         => trim($input['keluhan'] ?? '') !== '' ? trim($input['keluhan']) : null,
            'no_hp'           => trim($input['no_hp'] ?? '') !== '' ? trim($input['no_hp']) : null,
            'status'          => 'terjadwal',
        ];

        if (! $this->model->insert($data)) {
            return $this->failValidationErrors($this->model->errors());
        }
        $data['id'] = $this->model->getInsertID();

        return $this->respondCreated([
            'status'  => 201,
            'message' => 'Booking berhasil. Kode booking: ' . $data['kode_booking'] . '.',
            'data'    => $data,
        ]);
    }

    /**
     * Batalkan booking — hanya bila masih 'terjadwal'.
     * POST /booking/batal/(:num)
     */
    public function batal($id = null)
    {
        $hasil = $this->model->batalkan((int) $id);
        if (! $hasil['ok']) {
            return $this->respond(['status' => 422, 'message' => $hasil['error']], 422);
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Booking dibatalkan.',
            'data'    => $hasil['data'],
        ]);
    }

    /**
     * Ubah booking — hanya bila masih 'terjadwal'. Yang bisa diubah:
     * tanggal, jam, poli, keluhan. Pasien, kode booking, dan status
     * tidak bisa diubah (ganti pasien = booking baru).
     * POST /booking/update/(:num)
     */
    public function update($id = null)
    {
        $booking = $this->model->find((int) $id);
        if (! $booking) {
            return $this->respond(['status' => 400, 'message' => 'Booking tidak ditemukan.'], 400);
        }
        if (($booking['status'] ?? '') !== 'terjadwal') {
            return $this->respond(['status' => 400, 'message' => 'Booking ini sudah ' . $booking['status'] . ', tidak bisa diubah lagi.'], 400);
        }

        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        $tanggal = trim($input['tanggal_booking'] ?? '');
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) || $tanggal < date('Y-m-d')) {
            return $this->failValidationErrors(['tanggal_booking' => 'Tanggal booking tidak boleh lampau.']);
        }

        $poli = $this->poliklinikModel
            ->where('kode', $input['kode_poliklinik'] ?? '')
            ->where('aktif', 1)
            ->first();
        if (! $poli) {
            return $this->failValidationErrors(['kode_poliklinik' => 'Poliklinik tidak ditemukan atau tidak aktif.']);
        }

        $data = [
            'tanggal_booking' => $tanggal,
            'jam'             => trim($input['jam'] ?? '') !== '' ? trim($input['jam']) : null,
            'kode_poliklinik' => $poli['kode'],
            'nama_poliklinik' => $poli['nama'],
            'keluhan'         => trim($input['keluhan'] ?? '') !== '' ? trim($input['keluhan']) : null,
        ];

        if (! $this->model->update((int) $id, $data)) {
            return $this->failValidationErrors($this->model->errors());
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Booking berhasil diubah.',
            'data'    => $this->model->find((int) $id),
        ]);
    }

    /**
     * Hapus booking secara permanen (hard delete) — hanya bila masih
     * 'terjadwal'. Berbeda dengan Batal yang hanya mengubah status
     * dan menyimpan riwayat.
     * POST /booking/hapus/(:num)
     */
    public function hapus($id = null)
    {
        $booking = $this->model->find((int) $id);
        if (! $booking) {
            return $this->respond(['status' => 400, 'message' => 'Booking tidak ditemukan.'], 400);
        }
        if (($booking['status'] ?? '') !== 'terjadwal') {
            return $this->respond(['status' => 400, 'message' => 'Booking ini sudah ' . $booking['status'] . ', tidak bisa dihapus.'], 400);
        }

        $this->model->delete((int) $id);

        return $this->respond([
            'status'  => 200,
            'message' => 'Booking ' . $booking['kode_booking'] . ' berhasil dihapus permanen.',
        ]);
    }

    /**
     * Check-in booking menjadi pendaftaran hari ini. Hanya bila
     * tanggal booking == hari ini dan status masih 'terjadwal'.
     * Nomor antrian dihitung dengan logika yang sama seperti loket.
     * POST /booking/check-in/(:num)
     */
    public function checkIn($id = null)
    {
        $booking = $this->model->find((int) $id);
        if (! $booking) {
            return $this->respond(['status' => 404, 'message' => 'Booking tidak ditemukan.'], 404);
        }
        if (($booking['status'] ?? '') !== 'terjadwal') {
            return $this->respond(['status' => 422, 'message' => 'Booking ini sudah ' . $booking['status'] . ', tidak bisa check-in lagi.'], 422);
        }
        if (($booking['tanggal_booking'] ?? '') !== date('Y-m-d')) {
            return $this->respond(['status' => 422, 'message' => 'Check-in hanya bisa dilakukan pada tanggal booking (' . date('d-m-Y', strtotime($booking['tanggal_booking'])) . ').'], 422);
        }

        $input = [
            'no_pendaftaran'    => 'REG-' . date('YmdHis'),
            'no_rm'             => $booking['no_rm'],
            'nik'               => $booking['nik'],
            'nama_pasien'       => $booking['nama_pasien'],
            'tanggal_lahir'     => $booking['tanggal_lahir'],
            'alamat'            => $booking['alamat'],
            'jenis_kelamin'     => $booking['jenis_kelamin'],
            'kode_poliklinik'   => $booking['kode_poliklinik'],
            'nama_poliklinik'   => $booking['nama_poliklinik'],
            'tanggal_pendaftaran' => date('Y-m-d H:i:s'),
            'prioritas'         => 0,
            'no_hp'             => $booking['no_hp'],
            'alergi'            => null,
            'keluhan'           => $booking['keluhan'] ?? null,
        ];
        while ($this->pendaftaranModel->where('no_pendaftaran', $input['no_pendaftaran'])->first()) {
            $input['no_pendaftaran'] = 'REG-' . date('YmdHis') . '-' . str_pad((string) mt_rand(0, 999), 3, '0', STR_PAD_LEFT);
        }

        $hasil = $this->pendaftaranModel->daftarPasien($input);
        if (! $hasil['ok']) {
            return $this->respond(['status' => 500, 'message' => 'Gagal membuat pendaftaran: ' . json_encode($hasil['errors'] ?? [])], 500);
        }

        $this->model->update((int) $id, [
            'status'         => 'check-in',
            'pendaftaran_id' => (int) $hasil['data']['id'],
        ]);

        $pendaftaran = $this->pendaftaranModel->attachNomorTampil([$hasil['data']])[0];

        return $this->respond([
            'status'  => 200,
            'message' => 'Check-in berhasil. Nomor antrian: ' . $pendaftaran['nomor_tampil'] . '.',
            'data'    => [
                'booking'     => $this->model->find((int) $id),
                'pendaftaran' => $pendaftaran,
            ],
        ]);
    }
}
