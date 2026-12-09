<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DokterAkunModel;
use App\Models\DokterModel;
use App\Models\JadwalDokterModel;

/**
 * Kelola master data dokter (admin).
 * Dokter yang ditambahkan di sini tersimpan beserta informasinya
 * (spesialisasi, nomor telepon, alamat, status aktif).
 */
class Dokter extends BaseController
{
    protected $dokterModel;

    public function __construct()
    {
        $this->dokterModel = new DokterModel();
    }

    /**
     * Halaman daftar dokter + form tambah.
     * GET /dokter
     */
    public function index()
    {
        // Daftar dokter dipaginasi 10/halaman (?page=, clamp 1..totalPages).
        $perPage    = 10;
        $total      = $this->dokterModel->countAllResults();
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page       = max(1, min((int) ($this->request->getGet('page') ?? 1), $totalPages));

        $dokters = $this->dokterModel->orderBy('kode_dokter', 'ASC')->findAll($perPage, ($page - 1) * $perPage);
        $jadwalModel = new JadwalDokterModel();
        $jadwalByDokter = [];
        // Jadwal hanya diambil untuk dokter yang tampil di halaman ini,
        // supaya modal Jadwal selalu cocok dengan barisnya.
        foreach ($dokters as $d) {
            $jadwalByDokter[(int) $d['id']] = $jadwalModel->getByDokter((int) $d['id']);
        }

        // Akun login per dokter (dokter_id -> baris dokter_akun).
        $akunByDokter = [];
        foreach ((new DokterAkunModel())->findAll() as $akun) {
            $akunByDokter[(int) $akun['dokter_id']] = $akun;
        }

        return view('dokter/index', [
            'dokters'       => $dokters,
            'polis'         => (new \App\Models\PoliklinikModel())->getAktif(),
            'jadwalByDokter' => $jadwalByDokter,
            'akunByDokter'  => $akunByDokter,
            'hariList'      => JadwalDokterModel::HARI,
            'page'          => $page,
            'totalPages'    => $totalPages,
            'total'         => $total,
        ]);
    }

    /**
     * Tambah dokter baru. Kode boleh dikosongkan — otomatis DOK-001, dst.
     * POST /dokter/store
     */
    public function store()
    {
        $kode         = strtoupper(trim($this->request->getPost('kode_dokter') ?? ''));
        $nama         = trim($this->request->getPost('nama_dokter') ?? '');
        $spesialisasi = trim($this->request->getPost('spesialisasi') ?? '');
        $kodePoli     = trim($this->request->getPost('kode_poliklinik') ?? '');
        $ruangan      = trim($this->request->getPost('ruangan') ?? '');
        $noTelepon    = trim($this->request->getPost('no_telepon') ?? '');
        $alamat       = trim($this->request->getPost('alamat') ?? '');

        if ($kode === '') {
            $kode = $this->dokterModel->generateKode();
        }

        $data = [
            'kode_dokter'  => $kode,
            'nama_dokter'  => $nama,
            'spesialisasi' => $spesialisasi,
            'kode_poliklinik' => $kodePoli !== '' ? $kodePoli : null,
            'ruangan'      => $ruangan !== '' ? $ruangan : null,
            'no_telepon'   => $noTelepon !== '' ? $noTelepon : null,
            'alamat'       => $alamat !== '' ? $alamat : null,
            'aktif'        => 1,
        ];

        if (! $this->dokterModel->insert($data)) {
            return redirect()->back()->with('error', implode(' ', $this->dokterModel->errors()));
        }

        return redirect()->to(base_url('dokter'))->with('success', "Dokter {$nama} ({$kode}) berhasil ditambahkan.");
    }

    /**
     * Ubah data dokter.
     * POST /dokter/update/(:num)
     */
    public function update($id = null)
    {
        $row = $this->dokterModel->find((int) $id);
        if (! $row) {
            return redirect()->back()->with('error', 'Dokter tidak ditemukan.');
        }

        $kode         = strtoupper(trim($this->request->getPost('kode_dokter') ?? ''));
        $nama         = trim($this->request->getPost('nama_dokter') ?? '');
        $spesialisasi = trim($this->request->getPost('spesialisasi') ?? '');
        $kodePoli     = trim($this->request->getPost('kode_poliklinik') ?? '');
        $ruangan      = trim($this->request->getPost('ruangan') ?? '');
        $noTelepon    = trim($this->request->getPost('no_telepon') ?? '');
        $alamat       = trim($this->request->getPost('alamat') ?? '');

        $data = [
            'nama_dokter'  => $nama,
            'spesialisasi' => $spesialisasi,
            'kode_poliklinik' => $kodePoli !== '' ? $kodePoli : null,
            'ruangan'      => $ruangan !== '' ? $ruangan : null,
            'no_telepon'   => $noTelepon !== '' ? $noTelepon : null,
            'alamat'       => $alamat !== '' ? $alamat : null,
        ];

        // Kode hanya diubah bila diisi dan berbeda dari yang lama —
        // supaya validasi is_unique tidak menolak kode miliknya sendiri.
        if ($kode !== '' && $kode !== $row['kode_dokter']) {
            $data['kode_dokter'] = $kode;
        }

        if (! $this->dokterModel->update((int) $id, $data)) {
            return redirect()->back()->with('error', implode(' ', $this->dokterModel->errors()));
        }

        return redirect()->to(base_url('dokter'))->with('success', "Data dokter {$nama} berhasil diubah.");
    }

    /**
     * Hapus dokter.
     * POST /dokter/delete/(:num)
     */
    public function delete($id = null)
    {
        $row = $this->dokterModel->find((int) $id);
        if (! $row) {
            return redirect()->back()->with('error', 'Dokter tidak ditemukan.');
        }

        $this->dokterModel->delete((int) $id);

        return redirect()->to(base_url('dokter'))->with('success', "Dokter {$row['nama_dokter']} berhasil dihapus.");
    }

    /**
     * Aktifkan / nonaktifkan dokter.
     * POST /dokter/toggle/(:num)
     */
    public function toggle($id = null)
    {
        $row = $this->dokterModel->toggleAktif((int) $id);
        if (! $row) {
            return redirect()->back()->with('error', 'Dokter tidak ditemukan.');
        }

        $status = $row['aktif'] ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->to(base_url('dokter'))->with('success', "Dokter {$row['nama_dokter']} berhasil {$status}.");
    }

    /**
     * Tambah jadwal praktik satu dokter (hari + jam mulai/selesai).
     * Satu hari hanya sekali per dokter.
     * POST /dokter/jadwal/store
     */
    public function jadwalStore()
    {
        $dokterId = (int) ($this->request->getPost('dokter_id') ?? 0);
        $dokter   = $this->dokterModel->find($dokterId);
        if (! $dokter) {
            return redirect()->back()->with('error', 'Dokter tidak ditemukan.');
        }

        $hari       = trim($this->request->getPost('hari') ?? '');
        $jamMulai   = trim($this->request->getPost('jam_mulai') ?? '');
        $jamSelesai = trim($this->request->getPost('jam_selesai') ?? '');
        if ($jamMulai === '' || $jamSelesai === '') {
            return redirect()->back()->with('error', 'Jam mulai dan jam selesai wajib diisi.');
        }

        $hasil = (new JadwalDokterModel())->tambah($dokterId, $hari, $jamMulai, $jamSelesai);
        if (! $hasil['ok']) {
            return redirect()->back()->with('error', $hasil['error']);
        }

        return redirect()->to(base_url('dokter'))->with('success', "Jadwal {$dokter['nama_dokter']} hari {$hari} ({$jamMulai}–{$jamSelesai}) berhasil ditambahkan.");
    }

    /**
     * Hapus satu baris jadwal dokter.
     * POST /dokter/jadwal/delete/(:num)
     */
    public function jadwalDelete($id = null)
    {
        $ok = (new JadwalDokterModel())->hapus((int) $id);
        if (! $ok) {
            return redirect()->back()->with('error', 'Jadwal tidak ditemukan.');
        }

        return redirect()->to(base_url('dokter'))->with('success', 'Jadwal dokter berhasil dihapus.');
    }

    /**
     * Buat akun login untuk satu dokter (hanya dokter aktif).
     * Username otomatis dari nama depan; password awal dokter123.
     * Kembalikan JSON supaya UI menampilkannya sekali di dialog.
     * POST /dokter/akun/buat/(:num)
     */
    public function buatAkun($id = null)
    {
        $dokter = $this->dokterModel->find((int) $id);
        if (! $dokter) {
            return $this->response->setJSON(['status' => 404, 'message' => 'Dokter tidak ditemukan.'])->setStatusCode(404);
        }
        if (! (int) $dokter['aktif']) {
            return $this->response->setJSON(['status' => 400, 'message' => 'Dokter nonaktif tidak bisa dibuatkan akun. Aktifkan dulu dokternya.'])->setStatusCode(400);
        }

        $hasil = (new DokterAkunModel())->buatAkun((int) $id, $dokter['nama_dokter']);
        if (! $hasil['ok']) {
            return $this->response->setJSON(['status' => 400, 'message' => $hasil['error']])->setStatusCode(400);
        }

        return $this->response->setJSON([
            'status'   => 200,
            'message'  => 'Akun login berhasil dibuat untuk ' . $dokter['nama_dokter'] . '.',
            'username' => $hasil['username'],
            'password' => $hasil['password'],
        ]);
    }

    /**
     * Reset password akun dokter ke password awal (dokter123).
     * POST /dokter/akun/reset/(:num)
     */
    public function resetAkun($id = null)
    {
        $dokter = $this->dokterModel->find((int) $id);
        if (! $dokter) {
            return $this->response->setJSON(['status' => 404, 'message' => 'Dokter tidak ditemukan.'])->setStatusCode(404);
        }

        $hasil = (new DokterAkunModel())->resetPassword((int) $id);
        if (! $hasil['ok']) {
            return $this->response->setJSON(['status' => 400, 'message' => $hasil['error']])->setStatusCode(400);
        }

        return $this->response->setJSON([
            'status'   => 200,
            'message'  => 'Password akun ' . $hasil['username'] . ' berhasil direset.',
            'username' => $hasil['username'],
            'password' => $hasil['password'],
        ]);
    }

    /**
     * Aktifkan / nonaktifkan akun login dokter.
     * Akun nonaktif tidak bisa login.
     * POST /dokter/akun/toggle/(:num)
     */
    public function toggleAkun($id = null)
    {
        $dokter = $this->dokterModel->find((int) $id);
        if (! $dokter) {
            return $this->response->setJSON(['status' => 404, 'message' => 'Dokter tidak ditemukan.'])->setStatusCode(404);
        }

        $akun = (new DokterAkunModel())->toggleAktif((int) $id);
        if (! $akun) {
            return $this->response->setJSON(['status' => 400, 'message' => 'Dokter ini belum punya akun.'])->setStatusCode(400);
        }

        $status = $akun['aktif'] ? 'diaktifkan' : 'dinonaktifkan';

        return $this->response->setJSON([
            'status'  => 200,
            'message' => 'Akun ' . $akun['username'] . ' berhasil ' . $status . '.',
            'aktif'   => (int) $akun['aktif'],
        ]);
    }
}
