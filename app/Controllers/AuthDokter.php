<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DokterAkunModel;
use App\Models\DokterModel;

/**
 * Login dokter — akunnya dibuat admin dari menu Dokter
 * (tabel dokter_akun). Dokter yang login masuk ke Ruang Dokter
 * versinya sendiri (/dokter/ruang), bukan ke halaman admin.
 */
class AuthDokter extends BaseController
{
    protected $akunModel;
    protected $dokterModel;

    public function __construct()
    {
        $this->akunModel   = new DokterAkunModel();
        $this->dokterModel = new DokterModel();
    }

    /**
     * Tampilkan halaman login dokter.
     * GET /login-dokter
     */
    public function login()
    {
        // Jika sudah login sebagai dokter, otomatis alihkan ke ruang dokter
        if (session()->get('isDokterLoggedIn')) {
            return redirect()->to(base_url('dokter/ruang'));
        }

        return view('login_dokter_view');
    }

    /**
     * Proses autentikasi akun dokter.
     * POST /login-dokter (JSON + X-CSRF-TOKEN, seperti login admin)
     */
    public function attemptLogin()
    {
        // Ambil input JSON atau POST
        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        $username = $input['username'] ?? '';
        $password = $input['password'] ?? '';

        // Validasi input wajib
        if (empty($username) || empty($password)) {
            return $this->response->setJSON([
                'status'  => 400,
                'message' => 'Username dan password wajib diisi.'
            ])->setStatusCode(400);
        }

        // Cek akun dokter, lalu verifikasi hash password.
        // Akun harus aktif DAN dokternya harus aktif.
        $akun = $this->akunModel->where('username', $username)->first();

        $dokter = null;
        if ($akun) {
            $dokter = $this->dokterModel->find((int) $akun['dokter_id']);
        }

        if ($akun && (int) $akun['aktif'] === 1 && $dokter && (int) $dokter['aktif'] === 1
            && password_verify($password, $akun['password'])) {
            // Regenerasi session ID untuk mencegah session fixation.
            session()->regenerate();
            session()->set([
                'dokterId'         => (int) $dokter['id'],
                'dokterKode'       => $dokter['kode_dokter'],
                'dokterNama'       => $dokter['nama_dokter'],
                'isDokterLoggedIn' => true,
            ]);

            return $this->response->setJSON([
                'status'  => 200,
                'message' => 'Login berhasil! Mengalihkan ke Ruang Dokter...'
            ]);
        }

        // Jika kredensial salah (pesan sengaja generik agar tidak
        // membocorkan apakah username-nya ada atau tidak).
        return $this->response->setJSON([
            'status'  => 401,
            'message' => 'Username atau password salah.'
        ])->setStatusCode(401);
    }

    /**
     * Proses keluar (logout dokter). Hanya session dokter yang
     * dihapus — session admin (kalau ada) tetap utuh.
     * GET /logout-dokter
     */
    public function logout()
    {
        session()->remove(['dokterId', 'dokterKode', 'dokterNama', 'isDokterLoggedIn']);

        return redirect()->to(base_url('login-dokter'))->with('success', 'Anda telah berhasil keluar sistem.');
    }
}
