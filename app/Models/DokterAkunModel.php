<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Akun login dokter — satu akun per dokter.
 * Username dibuat dari nama depan dokter (huruf kecil), password
 * awal dokter123. Dikelola admin dari menu Dokter.
 */
class DokterAkunModel extends Model
{
    public const PASSWORD_AWAL = 'dokter123';

    protected $table            = 'dokter_akun';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['dokter_id', 'username', 'password', 'aktif'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'dokter_id' => 'required|integer|is_unique[dokter_akun.dokter_id,id,{id}]',
        'username'  => 'required|alpha_dash|min_length[3]|max_length[100]|is_unique[dokter_akun.username,id,{id}]',
        'password'  => 'required|min_length[6]|max_length[255]',
        'aktif'     => 'permit_empty|in_list[0,1]',
    ];
    protected $validationMessages = [
        'dokter_id' => [
            'is_unique' => 'Dokter ini sudah punya akun.',
        ],
        'username' => [
            'required'   => 'Username wajib diisi.',
            'alpha_dash' => 'Username hanya boleh berisi huruf, angka, dash, dan underscore.',
            'is_unique'  => 'Username sudah digunakan.',
        ],
        'password' => [
            'required'   => 'Password wajib diisi.',
            'min_length' => 'Password minimal 6 karakter.',
        ],
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    /**
     * Username dari nama dokter: gelar "dr."/"drg." dibuang, lalu
     * nama depan huruf kecil. Contoh: "dr. Ahmad Hidayat" -> "ahmad".
     */
    public static function usernameDariNama(string $namaDokter): string
    {
        $nama = trim($namaDokter);
        $nama = preg_replace('/^(drg?\.?)\s+/i', '', $nama);
        $bagian = preg_split('/\s+/', $nama);
        $depan = strtolower($bagian[0] ?? 'dokter');
        // Buang karakter selain huruf/angka supaya lolos alpha_dash.
        $depan = preg_replace('/[^a-z0-9]/', '', $depan);

        return $depan !== '' ? $depan : 'dokter';
    }

    /**
     * Username yang belum dipakai: nama depan, tambah angka bila
     * sudah dipakai (ahmad, ahmad2, ahmad3, ...).
     */
    public function usernameTersedia(string $namaDokter): string
    {
        $dasar = self::usernameDariNama($namaDokter);
        $calon = $dasar;
        $n = 2;
        while ($this->where('username', $calon)->first()) {
            $calon = $dasar . $n;
            $n++;
        }

        return $calon;
    }

    /**
     * Buatkan akun untuk satu dokter (hanya bila belum punya akun).
     * Kembalikan ['ok'=>true,'username'=>...] atau ['ok'=>false,'error'=>...].
     */
    public function buatAkun(int $dokterId, string $namaDokter, string $passwordAwal = self::PASSWORD_AWAL): array
    {
        if ($this->where('dokter_id', $dokterId)->first()) {
            return ['ok' => false, 'error' => 'Dokter ini sudah punya akun.'];
        }

        $username = $this->usernameTersedia($namaDokter);
        $id = $this->insert([
            'dokter_id' => $dokterId,
            'username'  => $username,
            'password'  => password_hash($passwordAwal, PASSWORD_DEFAULT),
            'aktif'     => 1,
        ]);
        if (! $id) {
            return ['ok' => false, 'error' => implode(' ', $this->errors())];
        }

        return ['ok' => true, 'username' => $username, 'password' => $passwordAwal];
    }

    /**
     * Reset password akun dokter ke password awal.
     */
    public function resetPassword(int $dokterId, string $passwordBaru = self::PASSWORD_AWAL): array
    {
        $akun = $this->where('dokter_id', $dokterId)->first();
        if (! $akun) {
            return ['ok' => false, 'error' => 'Dokter ini belum punya akun.'];
        }

        $this->update((int) $akun['id'], ['password' => password_hash($passwordBaru, PASSWORD_DEFAULT)]);

        return ['ok' => true, 'username' => $akun['username'], 'password' => $passwordBaru];
    }

    /**
     * Balik status aktif/nonaktif akun. Akun nonaktif tidak bisa login.
     */
    public function toggleAktif(int $dokterId): ?array
    {
        $akun = $this->where('dokter_id', $dokterId)->first();
        if (! $akun) {
            return null;
        }

        $this->update((int) $akun['id'], ['aktif' => $akun['aktif'] ? 0 : 1]);

        return $this->where('dokter_id', $dokterId)->first();
    }
}
