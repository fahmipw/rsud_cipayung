<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Master data dokter — satu sumber kebenaran untuk daftar dokter.
 * Dikelola lewat menu Dokter di sidebar admin.
 */
class DokterModel extends Model
{
    protected $table            = 'dokter';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['kode_dokter', 'nama_dokter', 'spesialisasi', 'kode_poliklinik', 'ruangan', 'no_telepon', 'alamat', 'aktif'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'kode_dokter'  => 'required|max_length[20]|is_unique[dokter.kode_dokter]',
        'nama_dokter'  => 'required|max_length[100]',
        'spesialisasi' => 'required|max_length[100]',
        'kode_poliklinik' => 'permit_empty|max_length[20]',
        'ruangan'      => 'permit_empty|max_length[50]',
        'no_telepon'   => 'permit_empty|max_length[20]',
        'alamat'       => 'permit_empty',
        'aktif'        => 'permit_empty|in_list[0,1]',
    ];
    protected $validationMessages = [
        'kode_dokter' => [
            'required'  => 'Kode dokter wajib diisi.',
            'is_unique' => 'Kode dokter sudah dipakai.',
        ],
        'nama_dokter' => [
            'required' => 'Nama dokter wajib diisi.',
        ],
        'spesialisasi' => [
            'required' => 'Spesialisasi wajib diisi.',
        ],
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    /**
     * Daftar dokter aktif, urut berdasarkan kode.
     */
    public function getAktif(): array
    {
        return $this->where('aktif', 1)->orderBy('kode_dokter', 'ASC')->findAll();
    }

    /**
     * Balik status aktif/nonaktif satu dokter.
     * Dokter yang dinonaktifkan tidak muncul di daftar aktif, tapi
     * datanya tetap tersimpan.
     */
    public function toggleAktif(int $id): ?array
    {
        $row = $this->find($id);
        if (! $row) {
            return null;
        }

        $this->update($id, ['aktif' => $row['aktif'] ? 0 : 1]);

        return $this->find($id);
    }

    /**
     * Kode dokter berikutnya, format DOK-001, DOK-002, dst.
     * Dipakai saat form tambah dikosongkan kodenya.
     */
    public function generateKode(): string
    {
        $row = $this->selectMax('kode_dokter')->like('kode_dokter', 'DOK-', 'after')->first();
        $nomor = 0;
        if (! empty($row['kode_dokter']) && preg_match('/DOK-(\d+)$/', $row['kode_dokter'], $m)) {
            $nomor = (int) $m[1];
        }

        return sprintf('DOK-%03d', $nomor + 1);
    }
}
