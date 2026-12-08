<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class Auth extends BaseController
{
    protected $adminModel;

    public function __construct()
    {
        $this->adminModel = new AdminModel();
    }

    /**
     * Tampilkan halaman login.
     * GET /login
     */
    public function login()
    {
        // Jika sudah login, otomatis alihkan ke dashboard utama
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url('dashboard'));
        }

        return view('login_view');
    }

    /**
     * Proses autentikasi akun.
     * POST /login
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

        // Cek akun admin di database, lalu verifikasi hash password.
        // Kredensial tidak lagi di-hardcode di kode (lihat AdminSeeder).
        $admin = $this->adminModel->where('username', $username)->first();

        if ($admin && password_verify($password, $admin['password'])) {
            // Regenerasi session ID untuk mencegah session fixation.
            session()->regenerate();
            session()->set([
                'adminId'    => $admin['id'],
                'username'   => $admin['username'],
                'isLoggedIn' => true,
            ]);

            return $this->response->setJSON([
                'status'  => 200,
                'message' => 'Login berhasil! Mengalihkan ke dashboard...'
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
     * Proses keluar (logout).
     * GET /logout
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'))->with('success', 'Anda telah berhasil keluar sistem.');
    }

    /**
     * Tampilkan form ganti password admin.
     * GET /ganti-password
     */
    public function gantiPassword()
    {
        $admin = $this->adminModel->find((int) (session()->get('adminId') ?? 0));
        if (! $admin) {
            return redirect()->to(base_url('login'));
        }

        return view('ganti_password', ['admin' => $admin]);
    }

    /**
     * Simpan password admin baru.
     * POST /ganti-password
     */
    public function simpanPasswordBaru()
    {
        $admin = $this->adminModel->find((int) (session()->get('adminId') ?? 0));
        if (! $admin) {
            return redirect()->to(base_url('login'));
        }

        $lama       = $this->request->getPost('password_lama') ?? '';
        $baru       = $this->request->getPost('password_baru') ?? '';
        $konfirmasi = $this->request->getPost('password_konfirmasi') ?? '';

        if (! password_verify($lama, $admin['password'])) {
            return redirect()->to(base_url('ganti-password'))
                ->with('error', 'Password lama salah.');
        }
        if (strlen($baru) < 6) {
            return redirect()->to(base_url('ganti-password'))
                ->with('error', 'Password baru minimal 6 karakter.');
        }
        if ($baru !== $konfirmasi) {
            return redirect()->to(base_url('ganti-password'))
                ->with('error', 'Konfirmasi password baru tidak cocok.');
        }

        $this->adminModel->update((int) $admin['id'], ['password' => password_hash($baru, PASSWORD_DEFAULT)]);

        return redirect()->to(base_url('dashboard'))
            ->with('success', 'Password berhasil diganti. Gunakan password baru saat login berikutnya.');
    }
}
