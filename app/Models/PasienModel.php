<?php

namespace App\Models;

use CodeIgniter\Model;

class PasienModel extends Model
{
    protected $table            = 'pasien';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nama_pasien', 'no_rm', 'nik', 'tgl_kunjungan'];

    // Validation rules
    protected $validationRules = [
        'nama_pasien'   => 'required|min_length[3]|max_length[255]',
        'no_rm'         => 'required|min_length[3]|max_length[50]',
        'nik'           => 'required|numeric|exact_length[16]',
        'tgl_kunjungan' => 'required|valid_date[Y-m-d]',
    ];

    // Validation error messages
    protected $validationMessages = [
        'nama_pasien' => [
            'required'   => 'Nama pasien wajib diisi.',
            'min_length' => 'Nama pasien minimal 3 karakter.',
            'max_length' => 'Nama pasien maksimal 255 karakter.'
        ],
        'no_rm' => [
            'required'   => 'Nomor Rekam Medis (No. RM) wajib diisi.',
            'min_length' => 'No. RM minimal 3 karakter.',
            'max_length' => 'No. RM maksimal 50 karakter.'
        ],
        'nik' => [
            'required'     => 'NIK wajib diisi.',
            'numeric'      => 'NIK harus berupa angka.',
            'exact_length' => 'NIK harus tepat 16 digit.'
        ],
        'tgl_kunjungan' => [
            'required'   => 'Tanggal kunjungan wajib diisi.',
            'valid_date' => 'Format tanggal kunjungan tidak valid (YYYY-MM-DD).'
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    /**
     * Query pencarian berdasarkan nama_pasien atau no_rm
     * 
     * @param string $keyword
     * @return $this
     */
    public function search($keyword)
    {
        return $this->groupStart()
                    ->like('nama_pasien', $keyword)
                    ->orLike('no_rm', $keyword)
                    ->groupEnd();
    }

    /**
     * Dapatkan 5 pasien teratas dengan jumlah kunjungan terbanyak.
     * Dikelompokkan berdasarkan NIK untuk mengidentifikasi keunikan pasien.
     * 
     * @param int $limit
     * @return array
     */
    public function getTopVisits($limit = 5)
    {
        return $this->select('nama_pasien, no_rm, nik, COUNT(*) as total_kunjungan, MAX(tgl_kunjungan) as tgl_kunjungan_terakhir')
                    ->groupBy(['nik', 'nama_pasien', 'no_rm'])
                    ->orderBy('total_kunjungan', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }
}

