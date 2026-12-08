<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Arsip penutupan operasional harian — satu baris per tanggal.
 * Dibuat sekali saat Tutup Hari dijalankan.
 */
class ArsipHarianModel extends Model
{
    protected $table            = 'arsip_harian';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['tanggal', 'total_pendaftaran', 'selesai', 'dibatalkan'];

    protected $useTimestamps = false;

    protected $validationRules = [
        'tanggal'           => 'required|valid_date[Y-m-d]|is_unique[arsip_harian.tanggal]',
        'total_pendaftaran' => 'permit_empty|integer',
        'selesai'           => 'permit_empty|integer',
        'dibatalkan'        => 'permit_empty|integer',
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    public function byTanggal(string $tanggal): ?array
    {
        return $this->where('tanggal', $tanggal)->first();
    }

    public function getSemua(): array
    {
        return $this->orderBy('tanggal', 'DESC')->findAll();
    }
}
