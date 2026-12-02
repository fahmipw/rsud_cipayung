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
        'no_pendaftaran', 'nomor_antrian', 'status', 'no_rm', 'nama_pasien', 'tanggal_lahir',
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
        'nomor_antrian'       => 'permit_empty|integer|greater_than[0]',
        'status'              => 'required|in_list[menunggu,dipanggil,selesai,batal]',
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

    // -----------------------------------------------------------------
    // Nomor Antrian & Status Pendaftaran
    // -----------------------------------------------------------------

    /**
     * Alur status yang diizinkan. 'selesai' bersifat terminal.
     */
    private const STATUS_TRANSISI = [
        'menunggu' => ['dipanggil', 'batal'],
        'dipanggil' => ['selesai', 'batal'],
        'selesai'  => [],
        'batal'    => [],
    ];

    /**
     * Nomor antrian berikutnya untuk satu poliklinik pada satu tanggal.
     * Nomor urut per poli per hari, mulai dari 1 setiap hari.
     *
     * WAJIB dipanggil di dalam transaksi (lihat Pendaftaran::store):
     * SELECT ... FOR UPDATE mengunci baris-baris poli hari itu supaya
     * dua pendaftaran bersamaan tidak mendapat nomor yang sama.
     */
    public function nomorAntrianBerikutnya(string $kodePoli, string $tanggal): int
    {
        $row = $this->db->query(
            'SELECT MAX(nomor_antrian) AS maks FROM pendaftaran WHERE kode_poliklinik = ? AND DATE(tanggal_pendaftaran) = ? FOR UPDATE',
            [$kodePoli, $tanggal]
        )->getRow();

        return (int) ($row->maks ?? 0) + 1;
    }

    /**
     * Daftar antrian satu hari (default: hari ini), diurutkan per poli
     * lalu nomor antrian. Dipakai halaman pendaftaran dan papan antrian.
     */
    public function getAntrianHariIni(string $tanggal, ?string $kodePoli = null, ?string $status = null): array
    {
        $builder = $this->where('DATE(tanggal_pendaftaran)', $tanggal);
        if ($kodePoli) {
            $builder->where('kode_poliklinik', $kodePoli);
        }
        if ($status) {
            $builder->where('status', $status);
        }

        return $builder->orderBy('kode_poliklinik', 'ASC')
            ->orderBy('nomor_antrian', 'ASC')
            ->orderBy('tanggal_pendaftaran', 'ASC')
            ->findAll();
    }

    /**
     * Ringkasan antrian per poliklinik untuk satu tanggal: jumlah per
     * status, nomor yang sedang dipanggil, dan nomor antrian berikutnya.
     */
    public function getRingkasanAntrian(string $tanggal): array
    {
        $polis = $this->db->table($this->table)
            ->select('kode_poliklinik, nama_poliklinik')
            ->where('DATE(tanggal_pendaftaran)', $tanggal)
            ->groupBy('kode_poliklinik, nama_poliklinik')
            ->orderBy('kode_poliklinik', 'ASC')
            ->get()->getResultArray();

        $ringkasan = [];
        foreach ($polis as $poli) {
            $hitung = $this->db->table($this->table)
                ->select('status, COUNT(id) AS total')
                ->where('kode_poliklinik', $poli['kode_poliklinik'])
                ->where('DATE(tanggal_pendaftaran)', $tanggal)
                ->groupBy('status')
                ->get()->getResultArray();

            $jumlah = ['menunggu' => 0, 'dipanggil' => 0, 'selesai' => 0, 'batal' => 0];
            foreach ($hitung as $baris) {
                $jumlah[$baris['status']] = (int) $baris['total'];
            }

            $sedang = $this->where('kode_poliklinik', $poli['kode_poliklinik'])
                ->where('DATE(tanggal_pendaftaran)', $tanggal)
                ->where('status', 'dipanggil')
                ->orderBy('nomor_antrian', 'ASC')
                ->first();

            $ringkasan[] = [
                'kode_poliklinik'    => $poli['kode_poliklinik'],
                'nama_poliklinik'    => $poli['nama_poliklinik'],
                'menunggu'           => $jumlah['menunggu'],
                'dipanggil'          => $jumlah['dipanggil'],
                'selesai'            => $jumlah['selesai'],
                'batal'              => $jumlah['batal'],
                'sedang_dipanggil'   => $sedang['nomor_antrian'] ?? null,
                'nomor_berikutnya'   => $this->nomorAntrianBerikutnyaTanpaKunci($poli['kode_poliklinik'], $tanggal),
            ];
        }

        return $ringkasan;
    }

    /**
     * Nomor antrian berikutnya tanpa kunci baris (untuk ringkasan/tampilan
     * saja). Penomoran saat simpan memakai nomorAntrianBerikutnya() di
     * dalam transaksi.
     */
    public function nomorAntrianBerikutnyaTanpaKunci(string $kodePoli, string $tanggal): int
    {
        $row = $this->selectMax('nomor_antrian', 'maks')
            ->where('kode_poliklinik', $kodePoli)
            ->where('DATE(tanggal_pendaftaran)', $tanggal)
            ->first();

        return (int) ($row['maks'] ?? 0) + 1;
    }

    /**
     * Panggil pasien berikutnya: 'menunggu' dengan nomor terkecil untuk
     * poli + tanggal itu menjadi 'dipanggil'. Kembalikan barisnya, atau
     * null kalau tidak ada lagi yang menunggu.
     */
    public function panggilBerikutnya(string $kodePoli, string $tanggal): ?array
    {
        $row = $this->where('kode_poliklinik', $kodePoli)
            ->where('DATE(tanggal_pendaftaran)', $tanggal)
            ->where('status', 'menunggu')
            ->where('nomor_antrian IS NOT NULL')
            ->orderBy('nomor_antrian', 'ASC')
            ->first();

        if (! $row) {
            return null;
        }

        $this->update($row['id'], ['status' => 'dipanggil']);

        return $this->find($row['id']);
    }

    /**
     * Ubah status pendaftaran dengan menjaga alur yang diizinkan.
     * Kembalikan ['ok' => bool, 'data' => row] atau ['ok' => false,
     * 'error' => pesan].
     */
    public function updateStatus(int $id, string $statusBaru): array
    {
        $row = $this->find($id);
        if (! $row) {
            return ['ok' => false, 'error' => 'Pendaftaran tidak ditemukan.'];
        }

        $statusLama = $row['status'] ?? 'menunggu';
        if ($statusBaru === $statusLama) {
            return ['ok' => true, 'data' => $row];
        }

        $diizinkan = self::STATUS_TRANSISI[$statusLama] ?? [];
        if (! in_array($statusBaru, $diizinkan, true)) {
            return ['ok' => false, 'error' => "Status tidak bisa diubah dari '{$statusLama}' ke '{$statusBaru}'."];
        }

        $this->update($id, ['status' => $statusBaru]);

        return ['ok' => true, 'data' => $this->find($id)];
    }
}
