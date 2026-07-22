<?php

namespace App\Models;

use CodeIgniter\Model;

class PendaftaranModel extends Model
{
    protected $table            = 'pendaftaran';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'no_pendaftaran', 'no_rm', 'nama_pasien', 'tanggal_lahir', 
        'alamat', 'jenis_kelamin', 'kode_poliklinik', 'nama_poliklinik', 
        'tanggal_pendaftaran'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'no_pendaftaran'      => 'required|max_length[50]',
        'no_rm'               => 'required|max_length[50]',
        'nama_pasien'         => 'required|max_length[255]',
        'tanggal_lahir'       => 'required|valid_date[Y-m-d]',
        'alamat'              => 'required',
        'jenis_kelamin'       => 'required|in_list[L,P]',
        'kode_poliklinik'     => 'required|max_length[50]',
        'nama_poliklinik'     => 'required|max_length[100]',
        'tanggal_pendaftaran' => 'required|valid_date[Y-m-d H:i:s]',
    ];
    protected $validationMessages   = [
        'no_pendaftaran' => [
            'required' => 'Nomor pendaftaran wajib diisi.'
        ],
        'no_rm' => [
            'required' => 'Nomor Rekam Medis wajib diisi.'
        ],
        'nama_pasien' => [
            'required' => 'Nama pasien wajib diisi.'
        ],
        'kode_poliklinik' => [
            'required' => 'Kode Poliklinik wajib diisi.'
        ]
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    /**
     * Dapatkan Laporan Berdasarkan Poliklinik
     * 
     * @param string $kode_poliklinik
     * @return array
     */
    public function getLaporanPoliklinik($kode_poliklinik = null, $start_date = null, $end_date = null)
    {
        $end_date_full = null;
        if ($start_date && $end_date) {
            $end_date_full = $end_date . ' 23:59:59';
        }

        // Statistik per Poli
        $builder = $this->builder();
        $builder->select('kode_poliklinik, nama_poliklinik, COUNT(id) as total_pasien');
        if ($kode_poliklinik) {
            $builder->where('kode_poliklinik', $kode_poliklinik);
        }
        if ($start_date && $end_date) {
            $builder->where('tanggal_pendaftaran >=', $start_date);
            $builder->where('tanggal_pendaftaran <=', $end_date_full);
        }
        $builder->groupBy('kode_poliklinik, nama_poliklinik');
        $builder->orderBy('total_pasien', 'DESC');
        $laporan = $builder->get()->getResultArray();

        // Data Tabel Pendaftaran Poli
        $builderTabel = $this->builder();
        $builderTabel->select('*');
        if ($kode_poliklinik) {
            $builderTabel->where('kode_poliklinik', $kode_poliklinik);
        }
        if ($start_date && $end_date) {
            $builderTabel->where('tanggal_pendaftaran >=', $start_date);
            $builderTabel->where('tanggal_pendaftaran <=', $end_date_full);
        }
        $data_tabel = $builderTabel->orderBy('tanggal_pendaftaran', 'DESC')->get()->getResultArray();

        return [
            'laporan' => $laporan,
            'data_tabel' => $data_tabel
        ];
    }
    
    /**
     * Dapatkan Statistik Berdasarkan Data Pasien (Demografi & Range Tanggal)
     */
    public function getStatistikPasien($start_date = null, $end_date = null)
    {
        $dateCondition = "";
        $end_date_full = null;
        
        if ($start_date && $end_date) {
            $end_date_full = $end_date . ' 23:59:59';
            // Escaping manual untuk safe query (opsional karena data dari controller, tapi best practice)
            $sd = $this->db->escape($start_date);
            $ed = $this->db->escape($end_date_full);
            $dateCondition = " WHERE tanggal_pendaftaran >= {$sd} AND tanggal_pendaftaran <= {$ed}";
        }

        // Total Pasien Unik berdasarkan no_rm
        $queryUnik = $this->db->query("SELECT COUNT(DISTINCT no_rm) as total_unik FROM {$this->table} {$dateCondition}");
        $total_unik = $queryUnik->getRow()->total_unik;

        // Distribusi Jenis Kelamin
        $builder1 = $this->builder();
        $builder1->select('jenis_kelamin, COUNT(id) as total');
        if ($start_date && $end_date) {
            $builder1->where('tanggal_pendaftaran >=', $start_date);
            $builder1->where('tanggal_pendaftaran <=', $end_date_full);
        }
        $gender = $builder1->groupBy('jenis_kelamin')->get()->getResultArray();

        // 5 Pasien Paling Sering Mendaftar
        $builder2 = $this->builder();
        $builder2->select('no_rm, nama_pasien, COUNT(id) as total_kunjungan');
        if ($start_date && $end_date) {
            $builder2->where('tanggal_pendaftaran >=', $start_date);
            $builder2->where('tanggal_pendaftaran <=', $end_date_full);
        }
        $top_pasien = $builder2->groupBy('no_rm, nama_pasien')
                               ->orderBy('total_kunjungan', 'DESC')
                               ->limit(5)
                               ->get()->getResultArray();

        // Tabel Data Pendaftaran
        $builder3 = $this->builder();
        $builder3->select('*');
        if ($start_date && $end_date) {
            $builder3->where('tanggal_pendaftaran >=', $start_date);
            $builder3->where('tanggal_pendaftaran <=', $end_date_full);
        }
        $data_tabel = $builder3->orderBy('tanggal_pendaftaran', 'DESC')->get()->getResultArray();

        return [
            'total_unik' => $total_unik,
            'gender' => $gender,
            'top_pasien' => $top_pasien,
            'data_tabel' => $data_tabel
        ];
    }
    
    /**
     * Dapatkan detail daftar pasien per poliklinik
     */
    public function getPasienByPoliklinik($kode_poliklinik)
    {
        return $this->where('kode_poliklinik', $kode_poliklinik)->orderBy('tanggal_pendaftaran', 'DESC')->findAll();
    }

    /**
     * Dapatkan Riwayat Kunjungan
     * 
     * @param string $keyword (no_rm atau nama_pasien)
     * @return array
     */
    public function getRiwayatKunjungan($keyword = null)
    {
        if ($keyword) {
            return $this->groupStart()
                        ->like('no_rm', $keyword)
                        ->orLike('nama_pasien', $keyword)
                        ->groupEnd()
                        ->orderBy('tanggal_pendaftaran', 'DESC')
                        ->findAll();
        }
        return $this->orderBy('tanggal_pendaftaran', 'DESC')->findAll();
    }
}
