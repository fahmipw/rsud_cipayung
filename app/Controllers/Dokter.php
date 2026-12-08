<?php

namespace App\Controllers;

use App\Controllers\BaseController;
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
        $dokters = $this->dokterModel->orderBy('kode_dokter', 'ASC')->findAll();
        $jadwalModel = new JadwalDokterModel();
        $jadwalByDokter = [];
        foreach ($dokters as $d) {
            $jadwalByDokter[(int) $d['id']] = $jadwalModel->getByDokter((int) $d['id']);
        }

        return view('dokter/index', [
            'dokters'       => $dokters,
            'polis'         => (new \App\Models\PoliklinikModel())->getAktif(),
            'jadwalByDokter' => $jadwalByDokter,
            'hariList'      => JadwalDokterModel::HARI,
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
}
