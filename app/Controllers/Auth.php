<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Auth extends BaseController
{
    /**
     * Tampilkan halaman login.
     * GET /login
     */
    public function login()
    {
        // Jika sudah login, otomatis alihkan ke dashboard utama
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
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

        // Cek kecocokan kredensial (username: admin, password: admin123)
        if ($username === 'admin' && $password === 'admin123') {
            // Set session login sukses
            session()->set([
                'username'   => 'admin',
                'isLoggedIn' => true
            ]);

            return $this->response->setJSON([
                'status'  => 200,
                'message' => 'Login berhasil! Mengalihkan ke dashboard...'
            ]);
        }

        // Jika kredensial salah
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
