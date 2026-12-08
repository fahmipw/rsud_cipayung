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
}
