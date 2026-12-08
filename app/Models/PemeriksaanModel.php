<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Rekam medis SOAP — satu baris per pendaftaran (unique pendaftaran_id).
 * Diisi dokter dari Ruang Dokter saat "Selesai Periksa".
 */
class PemeriksaanModel extends Model
{
    protected $table            = 'pemeriksaan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'pendaftaran_id', 'no_pendaftaran', 'nama_dokter',
        'soap_s', 'soap_o', 'soap_a', 'soap_p',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Data lengkap satu resep untuk halaman cetak: baris pemeriksaan,
     * pendaftaran (data pasien + poli), dokter pemeriksa (bila ketemu
     * di master dokter, untuk ruangan), dan umur pasien saat diperiksa.
     * Null bila pemeriksaan tidak ada.
     */
    public function getResepData(int $id): ?array
    {
        $pemeriksaan = $this->find($id);
        if (! $pemeriksaan) {
            return null;
        }

        $pendaftaran = (new PendaftaranModel())->find((int) $pemeriksaan['pendaftaran_id']);
        $dokter = null;
        if (! empty($pemeriksaan['nama_dokter'])) {
            $dokter = (new DokterModel())->where('nama_dokter', $pemeriksaan['nama_dokter'])->first();
        }

        $umur = null;
        if ($pendaftaran && ! empty($pendaftaran['tanggal_lahir']) && ! empty($pemeriksaan['created_at'])) {
            $lahir = date_create($pendaftaran['tanggal_lahir']);
            $periksa = date_create(substr($pemeriksaan['created_at'], 0, 10));
            if ($lahir && $periksa) {
                $umur = $lahir->diff($periksa)->y;
            }
        }

        return [
            'pemeriksaan' => $pemeriksaan,
            'pendaftaran' => $pendaftaran,
            'dokter'      => $dokter,
            'umur'        => $umur,
        ];
    }

    protected $validationRules = [
        'pendaftaran_id' => 'required|integer|is_unique[pemeriksaan.pendaftaran_id]',
        'no_pendaftaran' => 'required|max_length[50]',
        'nama_dokter'    => 'required|max_length[100]',
        'soap_s'         => 'required',
        'soap_a'         => 'required|max_length[255]',
    ];
    protected $validationMessages = [
        'pendaftaran_id' => [
            'is_unique' => 'Pendaftaran ini sudah punya catatan pemeriksaan.',
        ],
        'soap_s' => [
            'required' => 'Keluhan (S — Subjektif) wajib diisi.',
        ],
        'soap_a' => [
            'required' => 'Diagnosis (A — Asesmen) wajib diisi.',
        ],
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    public function byPendaftaranId(int $pendaftaranId): ?array
    {
        return $this->where('pendaftaran_id', $pendaftaranId)->first();
    }
}
