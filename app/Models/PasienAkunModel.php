<?php

namespace App\Models;

use CodeIgniter\Model;

class PasienAkunModel extends Model
{
    protected $table            = 'pasien_akun';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['pasien_id', 'username', 'email', 'password'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'pasien_id' => 'permit_empty|integer|is_unique[pasien_akun.pasien_id,id,{id}]',
        'username'  => 'required|alpha_dash|min_length[4]|max_length[100]|is_unique[pasien_akun.username,id,{id}]',
        'email'     => 'required|valid_email|max_length[255]|is_unique[pasien_akun.email,id,{id}]',
        'password'  => 'required|min_length[6]|max_length[255]',
    ];

    protected $validationMessages = [
        'pasien_id' => [
            'is_unique' => 'Pasien ini sudah memiliki akun terdaftar.',
        ],
        'username' => [
            'required'   => 'Username wajib diisi.',
            'alpha_dash' => 'Username hanya boleh berisi huruf, angka, dash, dan underscore.',
            'min_length' => 'Username minimal 4 karakter.',
            'max_length' => 'Username maksimal 100 karakter.',
            'is_unique'  => 'Username sudah digunakan oleh akun lain.',
        ],
        'email' => [
            'required'    => 'Email wajib diisi.',
            'valid_email' => 'Format email tidak valid.',
            'max_length'  => 'Email maksimal 255 karakter.',
            'is_unique'   => 'Email sudah digunakan oleh akun lain.',
        ],
        'password' => [
            'required'   => 'Password wajib diisi.',
            'min_length' => 'Password minimal 6 karakter.',
            'max_length' => 'Password maksimal 255 karakter.',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;
}
