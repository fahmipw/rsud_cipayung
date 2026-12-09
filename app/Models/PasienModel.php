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
     * Query dasar daftar pasien unik (tanpa limit): 1 baris per NIK.
     * Dipakai bersama oleh daftarUnik() dan hitungTotalUnik() supaya
     * filter pencarian dan urutan selalu sama di keduanya.
     */
    private function queryUnik($keyword = null)
    {
        $sub = $this->db->table('pasien')
            ->select('nik, MAX(id) AS max_id, COUNT(*) AS total_kunjungan, MAX(tgl_kunjungan) AS tgl_terakhir')
            ->groupBy('nik');

        $builder = $this->db->table('pasien p')
            ->select('p.id, p.nama_pasien, p.no_rm, p.nik, g.total_kunjungan, g.tgl_terakhir AS tgl_kunjungan')
            ->join('(' . $sub->getCompiledSelect() . ') g', 'g.max_id = p.id', 'inner')
            ->orderBy('g.tgl_terakhir', 'DESC')
            ->orderBy('p.nama_pasien', 'ASC');

        if ($keyword !== null && trim((string) $keyword) !== '') {
            $builder->groupStart()
                ->like('p.nama_pasien', $keyword)
                ->orLike('p.no_rm', $keyword)
                ->orLike('p.nik', $keyword)
                ->groupEnd();
        }

        return $builder;
    }

    /**
     * Daftar pasien unik: 1 baris per NIK. Tabel `pasien` menyimpan
     * 1 baris per KUNJUNGAN, jadi pasien yang sama yang berkunjung
     * berkali-kali harus tampil cukup sekali di daftar pasien.
     *
     * - id: baris kunjungan TERAKHIR (dipakai Edit/Hapus)
     * - nama_pasien/no_rm: dari kunjungan terakhir
     * - total_kunjungan: jumlah baris kunjungan NIK itu
     * - tgl_kunjungan: tanggal kunjungan terakhir
     * Pencarian mencocokkan nama / No. RM / NIK.
     * $limit/$offset untuk paginasi (10 baris/halaman); tanpa limit
     * mengembalikan semua baris seperti sebelumnya.
     */
    public function daftarUnik($keyword = null, ?int $limit = null, int $offset = 0): array
    {
        $builder = $this->queryUnik($keyword);

        if ($limit !== null) {
            $builder->limit($limit, max(0, $offset));
        }

        return $builder->get()->getResultArray();
    }

    /**
     * Jumlah NIK unik yang cocok dengan pencarian — total untuk
     * paginasi daftar pasien (dipakai bersama daftarUnik()).
     */
    public function hitungTotalUnik($keyword = null): int
    {
        return (int) $this->queryUnik($keyword)->countAllResults();
    }

}

