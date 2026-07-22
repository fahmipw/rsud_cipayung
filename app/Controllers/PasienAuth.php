<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PasienAkunModel;
use App\Models\PasienModel;

class PasienAuth extends BaseController
{
    protected $pasienAkunModel;
    protected $pasienModel;

    public function __construct()
    {
        $this->pasienAkunModel = new PasienAkunModel();
        $this->pasienModel = new PasienModel();
    }

    /**
     * Tampilkan halaman login pasien.
     * GET /pasien/login
     */
    public function login()
    {
        if (session()->get('isPatientLoggedIn')) {
            return redirect()->to(base_url('pasien/dashboard'));
        }

        return view('pasien_login_view');
    }

    /**
     * Proses login pasien.
     * POST /pasien/login
     */
    public function attemptLogin()
    {
        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        $identifier = $input['identifier'] ?? ''; // Bisa username atau email
        $password = $input['password'] ?? '';

        if (empty($identifier) || empty($password)) {
            return $this->response->setJSON([
                'status'  => 400,
                'message' => 'Username/Email dan password wajib diisi.'
            ])->setStatusCode(400);
        }

        // Cari akun berdasarkan username atau email
        $account = $this->pasienAkunModel
            ->where('username', $identifier)
            ->orWhere('email', $identifier)
            ->first();

        if (!$account) {
            return $this->response->setJSON([
                'status'  => 401,
                'message' => 'Username/Email atau password salah.'
            ])->setStatusCode(401);
        }

        // Verifikasi password
        if (!password_verify($password, $account['password'])) {
            return $this->response->setJSON([
                'status'  => 401,
                'message' => 'Username/Email atau password salah.'
            ])->setStatusCode(401);
        }

        // Ambil data detail pasien
        $pasien = null;
        if ($account['pasien_id']) {
            $pasien = $this->pasienModel->find($account['pasien_id']);
        }

        // Set session login pasien
        session()->set([
            'isPatientLoggedIn' => true,
            'patientAccountId'  => $account['id'],
            'patientId'         => $account['pasien_id'],
            'patientUsername'   => $account['username'],
            'patientEmail'      => $account['email'],
            'patientName'       => $pasien ? $pasien['nama_pasien'] : 'Pasien',
            'patientNoRm'       => $pasien ? $pasien['no_rm'] : '-',
            'patientNik'        => $pasien ? $pasien['nik'] : '-',
        ]);

        return $this->response->setJSON([
            'status'  => 200,
            'message' => 'Login berhasil! Mengalihkan ke dashboard...'
        ]);
    }

    /**
     * Tampilkan halaman registrasi pasien.
     * GET /pasien/register
     */
    public function register()
    {
        if (session()->get('isPatientLoggedIn')) {
            return redirect()->to(base_url('pasien/dashboard'));
        }

        return view('pasien_register_view');
    }

    /**
     * Proses registrasi pasien.
     * POST /pasien/register
     */
    public function attemptRegister()
    {
        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        // 1. Ambil input
        $username = $input['username'] ?? '';
        $email = $input['email'] ?? '';
        $password = $input['password'] ?? '';
        $namaPasien = $input['nama_pasien'] ?? '';
        $nik = $input['nik'] ?? '';
        $noRm = $input['no_rm'] ?? ''; // Opsional

        // Validasi input manual untuk mempercepat feedback
        if (empty($username) || empty($email) || empty($password) || empty($namaPasien) || empty($nik)) {
            return $this->response->setJSON([
                'status'  => 400,
                'message' => 'Semua field bertanda bintang (*) wajib diisi.'
            ])->setStatusCode(400);
        }

        if (strlen($nik) !== 16 || !is_numeric($nik)) {
            return $this->response->setJSON([
                'status'  => 400,
                'message' => 'NIK harus tepat 16 digit angka.'
            ])->setStatusCode(400);
        }

        // Cek keunikan akun
        if ($this->pasienAkunModel->where('username', $username)->first()) {
            return $this->response->setJSON([
                'status'  => 400,
                'message' => 'Username sudah digunakan.'
            ])->setStatusCode(400);
        }

        if ($this->pasienAkunModel->where('email', $email)->first()) {
            return $this->response->setJSON([
                'status'  => 400,
                'message' => 'Email sudah terdaftar.'
            ])->setStatusCode(400);
        }

        // 2. Logika pencarian/pembuatan pasien
        $pasienId = null;
        $existingPasien = $this->pasienModel->where('nik', $nik)->first();

        if ($existingPasien) {
            // Cek apakah NIK ini sudah memiliki akun
            $existingAccount = $this->pasienAkunModel->where('pasien_id', $existingPasien['id'])->first();
            if ($existingAccount) {
                return $this->response->setJSON([
                    'status'  => 400,
                    'message' => 'Nomor NIK ini sudah memiliki akun terdaftar. Silakan login.'
                ])->setStatusCode(400);
            }
            // Link ke pasien yang sudah ada
            $pasienId = $existingPasien['id'];
        } else {
            // Buat pasien baru
            // Jika user tidak memasukkan no_rm, generate otomatis
            if (empty($noRm)) {
                $noRm = $this->generateUniqueNoRm();
            } else {
                // Jika memasukkan no_rm, pastikan tidak duplikat di tabel pasien
                if ($this->pasienModel->where('no_rm', $noRm)->first()) {
                    return $this->response->setJSON([
                        'status'  => 400,
                        'message' => 'No. Rekam Medis (RM) sudah terdaftar atas nama pasien lain.'
                    ])->setStatusCode(400);
                }
            }

            // Simpan record pasien baru
            $pasienData = [
                'nama_pasien'   => $namaPasien,
                'no_rm'         => $noRm,
                'nik'           => $nik,
                'tgl_kunjungan' => date('Y-m-d') // Dianggap kunjungan pertama hari ini
            ];

            if (!$this->pasienModel->insert($pasienData)) {
                return $this->response->setJSON([
                    'status'  => 400,
                    'message' => 'Gagal membuat data pasien.',
                    'errors'  => $this->pasienModel->errors()
                ])->setStatusCode(400);
            }

            $pasienId = $this->pasienModel->getInsertID();
        }

        // 3. Simpan akun pasien
        $accountData = [
            'pasien_id' => $pasienId,
            'username'  => $username,
            'email'     => $email,
            'password'  => password_hash($password, PASSWORD_DEFAULT)
        ];

        if (!$this->pasienAkunModel->insert($accountData)) {
            return $this->response->setJSON([
                'status'  => 400,
                'message' => 'Gagal membuat akun pasien.',
                'errors'  => $this->pasienAkunModel->errors()
            ])->setStatusCode(400);
        }

        return $this->response->setJSON([
            'status'  => 201,
            'message' => 'Registrasi berhasil! Akun Anda telah aktif, silakan melakukan login.'
        ]);
    }

    /**
     * Proses keluar (logout).
     * GET /pasien/logout
     */
    public function logout()
    {
        // Hapus session pasien
        session()->remove([
            'isPatientLoggedIn',
            'patientAccountId',
            'patientId',
            'patientUsername',
            'patientEmail',
            'patientName',
            'patientNoRm',
            'patientNik'
        ]);

        return redirect()->to(base_url('pasien/login'))->with('success', 'Anda telah berhasil keluar dari portal pasien.');
    }

    /**
     * Generate No. RM unik dengan format RM-XXXXX
     */
    private function generateUniqueNoRm()
    {
        $isUnique = false;
        $newNoRm = '';

        while (!$isUnique) {
            $randomNum = str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
            $newNoRm = 'RM-' . $randomNum;

            // Cek apakah No. RM sudah ada
            $check = $this->pasienModel->where('no_rm', $newNoRm)->first();
            if (!$check) {
                $isUnique = true;
            }
        }

        return $newNoRm;
    }
}
