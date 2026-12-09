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
        'no_pendaftaran', 'nomor_antrian', 'status', 'prioritas', 'no_rm', 'nik', 'no_hp', 'alergi', 'keluhan', 'kunjungan_id',
        'nama_pasien', 'tanggal_lahir',
        'alamat', 'jenis_kelamin', 'kode_poliklinik', 'nama_poliklinik',
        'catatan_pemeriksaan', 'dokter_pemeriksa',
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
        'status'              => 'required|in_list[menunggu,dipanggil,diperiksa,terlewat,selesai,batal]',
        'prioritas'           => 'permit_empty|in_list[0,1]',
        'no_rm'               => 'required|max_length[50]',
        'nik'                 => 'permit_empty|numeric|exact_length[16]',
        'no_hp'               => 'permit_empty|max_length[20]',
        'alergi'              => 'permit_empty|max_length[255]',
        'keluhan'             => 'permit_empty',
        'kunjungan_id'        => 'permit_empty|integer',
        'nama_pasien'         => 'required|max_length[255]',
        'tanggal_lahir'       => 'required|valid_date[Y-m-d]',
        'alamat'              => 'required',
        'jenis_kelamin'       => 'required|in_list[L,P]',
        'kode_poliklinik'     => 'required|max_length[50]',
        'nama_poliklinik'     => 'required|max_length[100]',
        'catatan_pemeriksaan' => 'permit_empty',
        'dokter_pemeriksa'    => 'permit_empty|max_length[100]',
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
     * Tanpa $page: kembalikan semua baris tabel (dipakai juga export
     * CSV — export harus tetap mengunduh SEMUA baris, jadi jangan
     * pernah memanggil method ini dengan $page dari jalur export).
     * Dengan $page: data_tabel hanya berisi 10 baris halaman itu
     * (halaman di-clamp 1..totalPages) dan hasil ditambah kunci
     * 'total_tabel' (total baris yang cocok filter) dan 'page'.
     * Kartu ringkasan per poli ('laporan') tidak dipaginasi.
     *
     * @param string $kode_poliklinik
     * @return array
     */
    public function getLaporanPoliklinik($kode_poliklinik = null, $start_date = null, $end_date = null, ?int $page = null, int $perPage = 10)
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

        // Filter yang sama dipakai untuk hitung total, ambil halaman,
        // dan (tanpa $page) ambil semua baris untuk export.
        $terapkanFilterTabel = static function ($b) use ($kode_poliklinik, $start_date, $end_date, $end_date_full) {
            if ($kode_poliklinik) {
                $b->where('kode_poliklinik', $kode_poliklinik);
            }
            if ($start_date && $end_date) {
                $b->where('tanggal_pendaftaran >=', $start_date);
                $b->where('tanggal_pendaftaran <=', $end_date_full);
            }

            return $b;
        };

        // Data Tabel Pendaftaran Poli
        $builderTabel = $terapkanFilterTabel($this->db->table($this->table));
        $builderTabel->select('*');

        $hasil = [
            'laporan' => $laporan,
        ];

        if ($page !== null) {
            $total_tabel = $terapkanFilterTabel($this->db->table($this->table))->countAllResults();
            $totalPages  = max(1, (int) ceil($total_tabel / $perPage));
            $page        = max(1, min($page, $totalPages));
            $builderTabel->limit($perPage, ($page - 1) * $perPage);
            $hasil['total_tabel'] = $total_tabel;
            $hasil['page']        = $page;
        }

        $data_tabel = $builderTabel->orderBy('tanggal_pendaftaran', 'DESC')->get()->getResultArray();

        $hasil['data_tabel'] = $this->attachNomorTampil($data_tabel);

        return $hasil;
    }
    
    /**
     * Dapatkan Statistik Berdasarkan Data Pasien (Demografi & Range Tanggal)
     *
     * Tanpa $page: data_tabel berisi semua baris (dipakai juga export
     * CSV — export harus tetap mengunduh SEMUA baris, jadi jangan
     * pernah memanggil method ini dengan $page dari jalur export).
     * Dengan $page: data_tabel hanya berisi 10 baris halaman itu
     * (halaman di-clamp 1..totalPages) dan hasil ditambah kunci
     * 'total_tabel' dan 'page'. Agregat total_unik dan gender selalu
     * dihitung dari seluruh rentang (tidak dipaginasi).
     */
    public function getStatistikPasien($start_date = null, $end_date = null, ?int $page = null, int $perPage = 10)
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

        // Tabel Data Pendaftaran
        $builder3 = $this->builder();
        $builder3->select('*');
        if ($start_date && $end_date) {
            $builder3->where('tanggal_pendaftaran >=', $start_date);
            $builder3->where('tanggal_pendaftaran <=', $end_date_full);
        }

        $hasil = [
            'total_unik' => $total_unik,
            'gender' => $gender,
        ];

        if ($page !== null) {
            $builderHitung = $this->db->table($this->table);
            if ($start_date && $end_date) {
                $builderHitung->where('tanggal_pendaftaran >=', $start_date);
                $builderHitung->where('tanggal_pendaftaran <=', $end_date_full);
            }
            $total_tabel = $builderHitung->countAllResults();
            $totalPages  = max(1, (int) ceil($total_tabel / $perPage));
            $page        = max(1, min($page, $totalPages));
            $builder3->limit($perPage, ($page - 1) * $perPage);
            $hasil['total_tabel'] = $total_tabel;
            $hasil['page']        = $page;
        }

        $data_tabel = $builder3->orderBy('tanggal_pendaftaran', 'DESC')->get()->getResultArray();

        $hasil['data_tabel'] = $this->attachNomorTampil($data_tabel);

        return $hasil;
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
     * Tanpa $page: kembalikan semua baris (perilaku lama).
     * Dengan $page: kembalikan hanya 10 baris halaman itu plus
     * total dan halaman yang sudah di-clamp 1..totalPages:
     * ['rows' => [...], 'total' => int, 'page' => int].
     *
     * @param string $keyword (no_rm atau nama_pasien)
     * @return array
     */
    public function getRiwayatKunjungan($keyword = null, ?int $page = null, int $perPage = 10)
    {
        $terapkanFilter = static function ($builder) use ($keyword) {
            if ($keyword) {
                $builder->groupStart()
                    ->like('no_rm', $keyword)
                    ->orLike('nama_pasien', $keyword)
                    ->groupEnd();
            }

            return $builder;
        };

        if ($page === null) {
            $rows = $terapkanFilter($this->db->table($this->table))
                ->orderBy('tanggal_pendaftaran', 'DESC')
                ->get()->getResultArray();

            return $this->attachNomorTampil($rows);
        }

        $total      = $terapkanFilter($this->db->table($this->table))->countAllResults();
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page       = max(1, min($page, $totalPages));

        $rows = $terapkanFilter($this->db->table($this->table))
            ->orderBy('tanggal_pendaftaran', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()->getResultArray();

        return ['rows' => $this->attachNomorTampil($rows), 'total' => $total, 'page' => $page];
    }

    // -----------------------------------------------------------------
    // Nomor Antrian Berhuruf ("A-001")
    // -----------------------------------------------------------------

    /**
     * Format tampilan nomor antrean: huruf poli + nomor 3 digit
     * ("A-001"). Kalau poli belum punya huruf, tampil nomor saja
     * ("001"). Kalau nomor kosong, tampil "—".
     */
    public static function formatNomor(?string $huruf, $nomor): string
    {
        if ($nomor === null || $nomor === '' || (int) $nomor <= 0) {
            return '—';
        }
        $angka = str_pad((string) (int) $nomor, 3, '0', STR_PAD_LEFT);
        $huruf = strtoupper(trim((string) $huruf));

        return $huruf !== '' ? $huruf . '-' . $angka : $angka;
    }

    /**
     * Bentuk nomor yang diucapkan TTS: huruf + tiap digit dipisah
     * spasi ("A 0 0 1") supaya dibaca "A nol nol satu", bukan
     * "A seribu satu". Tanpa huruf: "0 0 1".
     */
    public static function formatNomorSuara(?string $huruf, $nomor): string
    {
        if ($nomor === null || $nomor === '' || (int) $nomor <= 0) {
            return '';
        }
        $digit = str_split(str_pad((string) (int) $nomor, 3, '0', STR_PAD_LEFT));
        $huruf = strtoupper(trim((string) $huruf));
        $bagian = $huruf !== '' ? array_merge([$huruf], $digit) : $digit;

        return implode(' ', $bagian);
    }

    /**
     * Peta kode poli -> huruf antrean (cache per request, supaya
     * attachNomorTampil tidak query berulang-ulang).
     */
    private ?array $petaHuruf = null;

    public function getHurufMap(): array
    {
        if ($this->petaHuruf === null) {
            $this->petaHuruf = (new PoliklinikModel())->getHurufMap();
        }

        return $this->petaHuruf;
    }

    /**
     * Tempelkan nomor tampilan berhuruf ke tiap baris pendaftaran:
     * 'nomor_tampil' ("A-001") dan 'nomor_suara' ("A 0 0 1").
     * Dipakai semua endpoint/view supaya formatnya satu sumber.
     */
    public function attachNomorTampil(array $rows): array
    {
        $peta = $this->getHurufMap();
        foreach ($rows as &$row) {
            $huruf = $peta[$row['kode_poliklinik'] ?? ''] ?? null;
            $row['nomor_tampil'] = self::formatNomor($huruf, $row['nomor_antrian'] ?? null);
            $row['nomor_suara']  = self::formatNomorSuara($huruf, $row['nomor_antrian'] ?? null);
        }
        unset($row);

        return $rows;
    }

    // -----------------------------------------------------------------
    // Nomor Antrian & Status Pendaftaran
    // -----------------------------------------------------------------

    /**
     * Alur status yang diizinkan. 'selesai' bersifat terminal.
     * 'terlewat' = pasien dipanggil tapi tidak datang: bisa dipanggil
     * lagi ('dipanggil') atau dibatalkan — tidak bisa langsung selesai.
     * 'diperiksa' = pasien sudah masuk ruang dokter: hanya bisa selesai
     * atau batal — tidak bisa terlewat lagi.
     */
    private const STATUS_TRANSISI = [
        'menunggu' => ['dipanggil', 'terlewat', 'batal'],
        'dipanggil' => ['diperiksa', 'selesai', 'terlewat', 'batal'],
        'diperiksa' => ['selesai', 'batal'],
        'terlewat' => ['dipanggil', 'batal'],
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
     *
     * Paginasi (10 baris/halaman): isi $page (1-based) untuk memotong
     * hasil dengan limit/offset; $page = null mengembalikan semua
     * baris (dipakai layar antrean yang butuh daftar lengkap).
     */
    public function getAntrianHariIni(string $tanggal, ?string $kodePoli = null, ?string $status = null, ?int $page = null, int $perPage = 10): array
    {
        $builder = $this->where('DATE(tanggal_pendaftaran)', $tanggal);
        if ($kodePoli) {
            $builder->where('kode_poliklinik', $kodePoli);
        }
        if ($status) {
            $builder->where('status', $status);
        }

        $builder->orderBy('kode_poliklinik', 'ASC')
            ->orderBy('prioritas', 'DESC')
            ->orderBy('nomor_antrian', 'ASC')
            ->orderBy('tanggal_pendaftaran', 'ASC');
        if ($page !== null) {
            $page = max(1, $page);
            $builder->limit($perPage, ($page - 1) * $perPage);
        }

        return $this->attachNomorTampil($builder->findAll());
    }

    /**
     * Jumlah pendaftaran yang cocok dengan filter yang sama seperti
     * getAntrianHariIni — dipakai menghitung total halaman.
     */
    public function countAntrianHariIni(string $tanggal, ?string $kodePoli = null, ?string $status = null): int
    {
        $builder = $this->db->table($this->table)
            ->where('DATE(tanggal_pendaftaran)', $tanggal);
        if ($kodePoli) {
            $builder->where('kode_poliklinik', $kodePoli);
        }
        if ($status) {
            $builder->where('status', $status);
        }

        return (int) $builder->countAllResults();
    }

    /**
     * Ringkasan antrian per poliklinik untuk satu tanggal: jumlah per
     * status, nomor yang sedang dipanggil, dan nomor antrian berikutnya.
     *
     * Daftar poli dibaca dari tabel master `poliklinik` (yang aktif),
     * supaya poli yang hari itu belum ada pendaftarannya tetap tampil
     * dengan angka 0 — bukan hilang dari ringkasan.
     */
    public function getRingkasanAntrian(string $tanggal): array
    {
        $polis = $this->db->table('poliklinik')
            ->select('kode AS kode_poliklinik, nama AS nama_poliklinik, huruf')
            ->where('aktif', 1)
            ->orderBy('kode', 'ASC')
            ->get()->getResultArray();

        $ringkasan = [];
        foreach ($polis as $poli) {
            $hitung = $this->db->table($this->table)
                ->select('status, COUNT(id) AS total')
                ->where('kode_poliklinik', $poli['kode_poliklinik'])
                ->where('DATE(tanggal_pendaftaran)', $tanggal)
                ->groupBy('status')
                ->get()->getResultArray();

            $jumlah = ['menunggu' => 0, 'dipanggil' => 0, 'diperiksa' => 0, 'terlewat' => 0, 'selesai' => 0, 'batal' => 0];
            foreach ($hitung as $baris) {
                $jumlah[$baris['status']] = (int) $baris['total'];
            }

            // Yang sedang dilayani = dipanggil atau diperiksa yang
            // TERAKHIR diperbarui (updated_at terbaru; mulai periksa
            // memperbarui updated_at). Seri di detik yang sama
            // dimenangkan nomor terbesar.
            $sedang = $this->where('kode_poliklinik', $poli['kode_poliklinik'])
                ->where('DATE(tanggal_pendaftaran)', $tanggal)
                ->whereIn('status', ['dipanggil', 'diperiksa'])
                ->orderBy('updated_at', 'DESC')
                ->orderBy('nomor_antrian', 'DESC')
                ->first();

            // Yang akan dipanggil berikutnya (prioritas dulu, lalu nomor
            // terkecil) — dipakai kartu ringkasan supaya petugas tahu
            // siapa giliran berikutnya tanpa membuka tabel.
            $berikutnya = $this->where('kode_poliklinik', $poli['kode_poliklinik'])
                ->where('DATE(tanggal_pendaftaran)', $tanggal)
                ->where('status', 'menunggu')
                ->where('nomor_antrian IS NOT NULL')
                ->orderBy('prioritas', 'DESC')
                ->orderBy('nomor_antrian', 'ASC')
                ->first();

            $nomorBerikutnya = $this->nomorAntrianBerikutnyaTanpaKunci($poli['kode_poliklinik'], $tanggal);
            $ringkasan[] = [
                'kode_poliklinik'    => $poli['kode_poliklinik'],
                'nama_poliklinik'    => $poli['nama_poliklinik'],
                'huruf'              => $poli['huruf'] ?? null,
                'menunggu'           => $jumlah['menunggu'],
                'dipanggil'          => $jumlah['dipanggil'],
                'diperiksa'          => $jumlah['diperiksa'],
                'terlewat'           => $jumlah['terlewat'],
                'selesai'            => $jumlah['selesai'],
                'batal'              => $jumlah['batal'],
                'sedang_dipanggil'   => $sedang['nomor_antrian'] ?? null,
                'sedang_tampil'      => self::formatNomor($poli['huruf'] ?? null, $sedang['nomor_antrian'] ?? null),
                'berikutnya_dipanggil' => $berikutnya ? [
                    'nomor_antrian' => (int) $berikutnya['nomor_antrian'],
                    'nomor_tampil'  => self::formatNomor($poli['huruf'] ?? null, $berikutnya['nomor_antrian']),
                    'nama'          => $this->namaDepan($berikutnya['nama_pasien']),
                    'prioritas'     => (int) ($berikutnya['prioritas'] ?? 0) === 1,
                ] : null,
                'nomor_berikutnya'   => $nomorBerikutnya,
                'nomor_berikutnya_tampil' => self::formatNomor($poli['huruf'] ?? null, $nomorBerikutnya),
            ];
        }

        return $ringkasan;
    }

    /**
     * Buat satu pendaftaran baru beserta baris kunjungannya di tabel
     * `pasien`, dalam satu transaksi — dipakai loket (Pendaftaran::store)
     * dan check-in booking (Booking::checkIn) supaya logika nomor
     * antrian tidak ditulis dua kali.
     *
     * Input harus sudah lengkap dan tervalidasi: no_pendaftaran (unik),
     * no_rm, nik, nama_pasien, tanggal_lahir, alamat, jenis_kelamin,
     * kode_poliklinik, nama_poliklinik, tanggal_pendaftaran (Y-m-d H:i:s).
     * Field opsional: prioritas, no_hp, alergi, keluhan.
     * Kembalikan ['ok' => bool, 'data' => row] atau ['ok' => false,
     * 'errors' => ...].
     */
    public function daftarPasien(array $input): array
    {
        $tanggalHari = substr($input['tanggal_pendaftaran'], 0, 10);

        $this->db->transStart();

        // 1) Baris kunjungan di tabel pasien — inilah yang membuat
        // pendaftaran langsung tercatat sebagai kunjungan.
        $pasienModel = new PasienModel();
        $kunjungan = [
            'nama_pasien'   => $input['nama_pasien'],
            'no_rm'         => $input['no_rm'],
            'nik'           => $input['nik'],
            'tgl_kunjungan' => $tanggalHari,
        ];
        if (! $pasienModel->insert($kunjungan)) {
            $this->db->transRollback();

            return ['ok' => false, 'errors' => $pasienModel->errors()];
        }
        $input['kunjungan_id'] = $pasienModel->getInsertID();

        // 2) Nomor antrian dihitung di dalam transaksi: SELECT ... FOR UPDATE
        // mengunci baris poli hari itu supaya dua pendaftaran bersamaan
        // tidak mendapat nomor yang sama. Status awal selalu 'menunggu'.
        $input['nomor_antrian'] = $this->nomorAntrianBerikutnya($input['kode_poliklinik'], $tanggalHari);
        $input['status'] = 'menunggu';

        if (! $this->insert($input)) {
            $this->db->transRollback();

            return ['ok' => false, 'errors' => $this->errors()];
        }

        $input['id'] = $this->getInsertID();
        $this->db->transComplete();

        if (! $this->db->transStatus()) {
            return ['ok' => false, 'errors' => ['Gagal menyimpan pendaftaran.']];
        }

        return ['ok' => true, 'data' => $input];
    }

    /**
     * Generate No. RM unik dengan format RM-XXXXX.
     */
    public function generateNoRm(): string
    {
        $pasienModel = new PasienModel();
        do {
            $noRm = 'RM-' . str_pad((string) mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
        } while ($pasienModel->where('no_rm', $noRm)->first());

        return $noRm;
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
     * Data layar antrian ruang tunggu untuk satu tanggal: per poliklinik
     * (yang aktif) nomor yang sedang dipanggil + 5 nomor menunggu berikutnya
     * (nama depan saja, supaya layar publik tidak menampilkan nama lengkap),
     * plus nomor yang terakhir dipanggil di semua poli — dipakai hero besar
     * di layar. "Terakhir" dilihat dari updated_at baris yang dipanggil,
     * karena status 'dipanggil' selalu memperbarui updated_at.
     */
    public function getLayarAntrian(string $tanggal): array
    {
        $polis = $this->db->table('poliklinik')
            ->select('kode AS kode_poliklinik, nama AS nama_poliklinik, huruf')
            ->where('aktif', 1)
            ->orderBy('kode', 'ASC')
            ->get()->getResultArray();

        $daftar   = [];
        $terakhir = null;
        foreach ($polis as $poli) {
            $huruf = $poli['huruf'] ?? null;
            $rows = $this->getAntrianHariIni($tanggal, $poli['kode_poliklinik']);

            $sedang   = null;
            $menunggu = [];
            $selesai  = 0;
            foreach ($rows as $row) {
                // 'diperiksa' dihitung sebagai sedang dilayani juga:
                // pasien sudah masuk ruang dokter, jadi nomornya tetap
                // tampil di layar sampai selesai.
                if ($row['status'] === 'dipanggil' || $row['status'] === 'diperiksa') {
                    $calon = [
                        'nomor_antrian' => (int) $row['nomor_antrian'],
                        'nomor_tampil'  => self::formatNomor($huruf, $row['nomor_antrian']),
                        'nomor_suara'   => self::formatNomorSuara($huruf, $row['nomor_antrian']),
                        'nama'          => $this->namaDepan($row['nama_pasien']),
                        'prioritas'     => (int) ($row['prioritas'] ?? 0) === 1,
                        'updated_at'    => $row['updated_at'] ?? null,
                    ];
                    // Yang sedang dipanggil = yang TERAKHIR dipanggil
                    // (updated_at terbaru; panggil ulang memperbarui
                    // updated_at). Seri di detik yang sama dimenangkan
                    // nomor terbesar, karena panggilan berjalan urut naik.
                    if ($sedang === null
                        || ($calon['updated_at'] ?? '') > ($sedang['updated_at'] ?? '')
                        || (($calon['updated_at'] ?? '') === ($sedang['updated_at'] ?? '') && $calon['nomor_antrian'] > $sedang['nomor_antrian'])) {
                        $sedang = $calon;
                    }
                } elseif ($row['status'] === 'menunggu' && count($menunggu) < 5) {
                    $menunggu[] = [
                        'nomor_antrian' => (int) $row['nomor_antrian'],
                        'nomor_tampil'  => self::formatNomor($huruf, $row['nomor_antrian']),
                        'nama'          => $this->namaDepan($row['nama_pasien']),
                        'prioritas'     => (int) ($row['prioritas'] ?? 0) === 1,
                    ];
                }
                if ($row['status'] === 'selesai') {
                    $selesai++;
                }
            }

            if ($sedang !== null && ($terakhir === null || ($sedang['updated_at'] ?? '') >= ($terakhir['updated_at'] ?? ''))) {
                $terakhir = $sedang + [
                    'kode_poliklinik' => $poli['kode_poliklinik'],
                    'nama_poliklinik' => $poli['nama_poliklinik'],
                ];
            }

            $daftar[] = [
                'kode_poliklinik'  => $poli['kode_poliklinik'],
                'nama_poliklinik'  => $poli['nama_poliklinik'],
                'huruf'            => $huruf,
                'sedang_dipanggil' => $sedang ? ['nomor_antrian' => $sedang['nomor_antrian'], 'nomor_tampil' => $sedang['nomor_tampil'], 'nama' => $sedang['nama'], 'prioritas' => $sedang['prioritas']] : null,
                'menunggu'         => $menunggu,
                'jumlah_menunggu'  => count(array_filter($rows, static fn ($r) => $r['status'] === 'menunggu')),
                'jumlah_selesai'   => $selesai,
            ];
        }

        if ($terakhir !== null) {
            // Waktu panggil ikut dikirim supaya layar tahu kalau nomor yang
            // sama dipanggil ulang (nomor sama, waktu berbeda = panggilan baru).
            $terakhir['dipanggil_pada'] = $terakhir['updated_at'];
            unset($terakhir['updated_at']);
        }

        return [
            'terakhir_dipanggil' => $terakhir,
            'poli'                => $daftar,
        ];
    }

    /**
     * Nama depan saja dari nama lengkap ("Andi Pratama" -> "Andi"),
     * untuk layar publik.
     */
    private function namaDepan(string $nama): string
    {
        $nama = trim($nama);
        if ($nama === '') {
            return '-';
        }
        $bagian = explode(' ', $nama);

        return $bagian[0];
    }

    /**
     * Panggil pasien berikutnya: 'menunggu' untuk poli + tanggal itu.
     * Jalur prioritas dipanggil lebih dulu, baru nomor antrian terkecil
     * di dalam masing-masing kelompok. Kembalikan barisnya, atau null
     * kalau tidak ada lagi yang menunggu.
     */
    public function panggilBerikutnya(string $kodePoli, string $tanggal): ?array
    {
        $row = $this->where('kode_poliklinik', $kodePoli)
            ->where('DATE(tanggal_pendaftaran)', $tanggal)
            ->where('status', 'menunggu')
            ->where('nomor_antrian IS NOT NULL')
            ->orderBy('prioritas', 'DESC')
            ->orderBy('nomor_antrian', 'ASC')
            ->first();

        if (! $row) {
            return null;
        }

        $this->update($row['id'], ['status' => 'dipanggil']);

        return $this->find($row['id']);
    }

    /**
     * Panggil lagi pasien yang berstatus 'terlewat': status kembali
     * menjadi 'dipanggil' dan updated_at diperbarui supaya layar
     * antrian menampilkannya lagi (berkedip + berbunyi + bersuara).
     * Kembalikan barisnya, atau null kalau statusnya bukan terlewat.
     */
    public function panggilTerlewat(int $id): ?array
    {
        $row = $this->find($id);
        if (! $row || ($row['status'] ?? '') !== 'terlewat') {
            return null;
        }

        $this->update($id, ['status' => 'dipanggil', 'updated_at' => date('Y-m-d H:i:s')]);

        return $this->find($id);
    }

    /**
     * Estimasi waktu tunggu satu pendaftaran (untuk tiket antrean):
     * jumlah pasien yang antre di depannya (dalam urutan panggil:
     * prioritas dulu, lalu nomor) dikali durasi rata-rata per pasien
     * di poliklinik itu. Pasien yang sedang dipanggil: 0 menit.
     * Selesai/batal: null (tidak ada estimasi).
     */
    public function estimasiTunggu(int $id): ?array
    {
        $row = $this->find($id);
        if (! $row) {
            return null;
        }
        if (($row['status'] ?? '') !== 'menunggu') {
            return in_array($row['status'] ?? '', ['dipanggil', 'diperiksa'], true)
                ? ['di_depan' => 0, 'menit' => 0, 'durasi_per_pasien' => 0]
                : null;
        }

        $poli = $this->db->table('poliklinik')->where('kode', $row['kode_poliklinik'])->get()->getRowArray();
        $durasi = (int) ($poli['durasi_rata_rata'] ?? 15);
        if ($durasi < 1) {
            $durasi = 15;
        }

        $tanggal = substr($row['tanggal_pendaftaran'], 0, 10);
        $diDepan = (int) $this->db->table($this->table)
            ->where('kode_poliklinik', $row['kode_poliklinik'])
            ->where('DATE(tanggal_pendaftaran)', $tanggal)
            ->where('status', 'menunggu')
            ->groupStart()
                ->where('prioritas >', (int) ($row['prioritas'] ?? 0))
                ->orGroupStart()
                    ->where('prioritas', (int) ($row['prioritas'] ?? 0))
                    ->where('nomor_antrian <', (int) $row['nomor_antrian'])
                ->groupEnd()
            ->groupEnd()
            ->countAllResults();

        return [
            'di_depan'          => $diDepan,
            'menit'             => $diDepan * $durasi,
            'durasi_per_pasien' => $durasi,
        ];
    }

    /**
     * Panggil ulang nomor yang sedang dipanggil di satu poliklinik:
     * nomor dan antrean tidak berubah, hanya waktu panggilnya diperbarui
     * supaya layar antrian menampilkannya lagi (berkedip + berbunyi).
     */
    public function panggilUlang(string $kodePoli, string $tanggal): ?array
    {
        $row = $this->where('kode_poliklinik', $kodePoli)
            ->where('DATE(tanggal_pendaftaran)', $tanggal)
            ->where('status', 'dipanggil')
            // updated_at beresolusi 1 detik: dua panggilan dalam detik yang
            // sama diurutkan dengan nomor antrian (panggilan berjalan urut
            // naik, jadi nomor terbesar = yang terakhir dipanggil).
            ->orderBy('updated_at', 'DESC')
            ->orderBy('nomor_antrian', 'DESC')
            ->first();

        if (! $row) {
            return null;
        }

        $this->db->table('pendaftaran')->where('id', $row['id'])
            ->update(['updated_at' => date('Y-m-d H:i:s')]);

        return $this->find($row['id']);
    }

    /**
     * Ubah status pendaftaran dengan menjaga alur yang diizinkan.
     * - Saat menjadi 'selesai', catatan pemeriksaan (kalau diisi) ikut
     *   disimpan — dan nama dokter pemeriksa WAJIB dicatat, karena
     *   catatan itu sumbernya dari dokter, bukan dari petugas loket.
     * - Saat menjadi 'batal', baris kunjungan di tabel `pasien` yang
     *   dibuat oleh pendaftaran ini ikut dihapus — pendaftaran yang
     *   dibatalkan bukan kunjungan, jadi tidak boleh muncul di riwayat.
     *   Aman: kunjungan_id selalu menunjuk baris kunjungan yang dibuat
     *   saat store, bukan baris yang ditunjuk akun pasien.
     * Kembalikan ['ok' => bool, 'data' => row] atau ['ok' => false,
     * 'error' => pesan].
     */
    public function updateStatus(int $id, string $statusBaru, ?string $catatan = null, ?string $dokterPemeriksa = null): array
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

        $update = ['status' => $statusBaru];
        if ($statusBaru === 'selesai') {
            $dokter = trim((string) $dokterPemeriksa);
            if ($dokter === '') {
                return ['ok' => false, 'error' => 'Nama dokter pemeriksa wajib diisi.'];
            }
            $update['dokter_pemeriksa'] = $dokter;
            if ($catatan !== null) {
                $update['catatan_pemeriksaan'] = $catatan;
            }
        }
        if ($statusBaru === 'batal' && ! empty($row['kunjungan_id'])) {
            $this->db->table('pasien')->where('id', $row['kunjungan_id'])->delete();
            $update['kunjungan_id'] = null;
        }

        $this->update($id, $update);

        return ['ok' => true, 'data' => $this->find($id)];
    }

    /**
     * Ubah catatan pemeriksaan (dan nama dokter pemeriksanya). Hanya
     * boleh saat status sudah 'selesai'. Nama dokter boleh dikosongkan
     * di form edit — kalau dikirim kosong, nilainya dihapus (NULL).
     */
    public function updateCatatan(int $id, string $catatan, ?string $dokterPemeriksa = null): array
    {
        $row = $this->find($id);
        if (! $row) {
            return ['ok' => false, 'error' => 'Pendaftaran tidak ditemukan.'];
        }
        if (($row['status'] ?? '') !== 'selesai') {
            return ['ok' => false, 'error' => 'Catatan pemeriksaan hanya bisa diisi setelah status Selesai.'];
        }

        $update = ['catatan_pemeriksaan' => $catatan];
        if ($dokterPemeriksa !== null) {
            $dokter = trim($dokterPemeriksa);
            $update['dokter_pemeriksa'] = $dokter !== '' ? $dokter : null;
        }

        $this->update($id, $update);

        return ['ok' => true, 'data' => $this->find($id)];
    }

    /**
     * Ubah data pendaftaran. Hanya boleh saat status masih 'menunggu'
     * (sebelum dipanggil), supaya nomor antrian yang sudah dipanggil
     * tidak berubah di tengah jalan.
     *
     * Kalau poliklinik atau tanggal berubah, nomor antrian dihitung
     * ulang untuk poli + tanggal yang baru. Baris kunjungan di tabel
     * `pasien` yang terhubung ikut diperbarui (nama, tanggal).
     */
    public function updatePendaftaran(int $id, array $data): array
    {
        $row = $this->find($id);
        if (! $row) {
            return ['ok' => false, 'error' => 'Pendaftaran tidak ditemukan.'];
        }
        if (($row['status'] ?? 'menunggu') !== 'menunggu') {
            return ['ok' => false, 'error' => 'Pendaftaran hanya bisa diubah saat status masih Menunggu.'];
        }

        $poliBerubah = isset($data['kode_poliklinik']) && $data['kode_poliklinik'] !== $row['kode_poliklinik'];
        $tanggalBerubah = isset($data['tanggal_pendaftaran'])
            && substr($data['tanggal_pendaftaran'], 0, 10) !== substr($row['tanggal_pendaftaran'], 0, 10);

        $this->db->transStart();

        if ($poliBerubah || $tanggalBerubah) {
            $tanggal = substr($data['tanggal_pendaftaran'], 0, 10);
            $data['nomor_antrian'] = $this->nomorAntrianBerikutnya($data['kode_poliklinik'], $tanggal);
        }

        if (! $this->update($id, $data)) {
            $this->db->transRollback();

            return ['ok' => false, 'error' => 'Gagal menyimpan perubahan.', 'errors' => $this->errors()];
        }

        // Sinkronkan baris kunjungan terkait di tabel pasien.
        if (! empty($row['kunjungan_id'])) {
            $this->db->table('pasien')->where('id', $row['kunjungan_id'])->update([
                'nama_pasien'   => $data['nama_pasien'] ?? $row['nama_pasien'],
                'tgl_kunjungan' => substr($data['tanggal_pendaftaran'] ?? $row['tanggal_pendaftaran'], 0, 10),
            ]);
        }

        $this->db->transComplete();

        if (! $this->db->transStatus()) {
            return ['ok' => false, 'error' => 'Gagal menyimpan perubahan.'];
        }

        return ['ok' => true, 'data' => $this->find($id)];
    }

    // -----------------------------------------------------------------
    // Keterhubungan dengan data pasien
    // -----------------------------------------------------------------

    /**
     * Cari pasien berdasarkan nama / No. RM / NIK untuk pengisi otomatis
     * form pendaftaran. Satu orang dikembalikan sekali (per NIK), memakai
     * baris kunjungan terakhirnya.
     *
     * Tabel pasien tidak menyimpan tanggal lahir, alamat, dan jenis
     * kelamin — tiga field itu diambil dari pendaftaran terakhir pasien
     * tersebut kalau ada, supaya form terisi selengkap mungkin.
     */
    public function cariPasien(string $keyword): array
    {
        $rows = $this->db->table('pasien')
            ->groupStart()
                ->like('nama_pasien', $keyword)
                ->orLike('no_rm', $keyword)
                ->orLike('nik', $keyword)
            ->groupEnd()
            ->orderBy('tgl_kunjungan', 'DESC')
            ->limit(30)
            ->get()->getResultArray();

        $hasil = [];
        foreach ($rows as $r) {
            if (isset($hasil[$r['nik']])) {
                continue;
            }
            $terakhir = $this->where('nik', $r['nik'])
                ->orderBy('tanggal_pendaftaran', 'DESC')
                ->first();
            $hasil[$r['nik']] = [
                'nik'                   => $r['nik'],
                'no_rm'                 => $r['no_rm'],
                'nama_pasien'           => $r['nama_pasien'],
                'tanggal_lahir'         => $terakhir['tanggal_lahir'] ?? null,
                'alamat'                => $terakhir['alamat'] ?? null,
                'jenis_kelamin'         => $terakhir['jenis_kelamin'] ?? null,
                'tgl_kunjungan_terakhir' => $r['tgl_kunjungan'],
            ];
            if (count($hasil) >= 10) {
                break;
            }
        }

        return array_values($hasil);
    }

    /**
     * Semua pendaftaran satu pasien (berdasarkan NIK), terbaru dulu.
     * Dipakai portal pasien ("Pendaftaran & Antrian Saya").
     */
    public function getPendaftaranByNik(string $nik): array
    {
        $rows = $this->where('nik', $nik)
            ->orderBy('tanggal_pendaftaran', 'DESC')
            ->findAll();

        return $this->attachNomorTampil($this->attachPemeriksaan($rows));
    }

    /**
     * Riwayat kunjungan SEBELUMNYA satu pasien, untuk ditampilkan di
     * Ruang Dokter saat pasien itu sedang diperiksa: pendaftaran
     * yang sudah selesai dan punya baris pemeriksaan, terbaru dulu.
     * Pendaftaran yang sedang aktif dikecualikan lewat $kecualiId.
     * Identitas dicocokkan NIK dulu, fallback No. RM bila NIK kosong.
     * Kembalikan ['rows' => maksimal $limit baris, 'total' => jumlah
     * semua kunjungan sebelumnya] supaya view bisa menulis
     * "dan N kunjungan sebelumnya" bila lebih dari $limit.
     */
    public function getRiwayatSebelumnya(string $nik, string $noRm, int $kecualiId, int $limit = 5): array
    {
        if ($nik === '' && $noRm === '') {
            return ['rows' => [], 'total' => 0];
        }

        $builder = $this->where('status', 'selesai')
            ->where('id !=', $kecualiId);
        if ($nik !== '') {
            $builder->where('nik', $nik);
        } else {
            $builder->where('no_rm', $noRm);
        }
        $rows = $builder->orderBy('tanggal_pendaftaran', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();

        // Hanya yang punya baris pemeriksaan (SOAP) — tanpa itu tidak
        // ada diagnosis yang bisa ditampilkan.
        $rows = $this->attachPemeriksaan($rows);
        $rows = array_values(array_filter($rows, static fn($r) => !empty($r['pemeriksaan'])));

        return [
            'rows'  => array_slice($this->attachNomorTampil($rows), 0, $limit),
            'total' => count($rows),
        ];
    }

    /**
     * Riwayat pemeriksaan satu pasien: pendaftaran yang sudah selesai
     * dan punya catatan pemeriksaan, terbaru dulu.
     * Dipakai portal pasien ("Riwayat Pemeriksaan Saya") dan halaman
     * riwayat pasien admin.
     */
    public function getRiwayatPemeriksaanByNik(string $nik): array
    {
        $rows = $this->where('nik', $nik)
            ->where('status', 'selesai')
            ->where('catatan_pemeriksaan IS NOT NULL')
            ->where('catatan_pemeriksaan !=', '')
            ->orderBy('tanggal_pendaftaran', 'DESC')
            ->findAll();

        return $this->attachNomorTampil($this->attachPemeriksaan($rows));
    }

    // -----------------------------------------------------------------
    // Rekam medis SOAP (tabel pemeriksaan)
    // -----------------------------------------------------------------

    /**
     * Satu baris SOAP untuk satu pendaftaran, atau null.
     */
    public function getPemeriksaanByPendaftaranId(int $pendaftaranId): ?array
    {
        return $this->db->table('pemeriksaan')
            ->where('pendaftaran_id', $pendaftaranId)
            ->get()->getRowArray();
    }

    /**
     * Tempelkan data SOAP (soap_s/o/a/p + nama_dokter + waktu) ke
     * tiap baris pendaftaran — dipakai detail, riwayat, dan portal
     * supaya diagnosis tampil tanpa query tambahan di view.
     */
    public function attachPemeriksaan(array $rows): array
    {
        if (empty($rows)) {
            return $rows;
        }

        $ids = array_column($rows, 'id');
        $soap = $this->db->table('pemeriksaan')
            ->whereIn('pendaftaran_id', $ids)
            ->get()->getResultArray();
        $byId = [];
        foreach ($soap as $s) {
            $byId[(int) $s['pendaftaran_id']] = $s;
        }

        foreach ($rows as &$row) {
            $row['pemeriksaan'] = $byId[(int) ($row['id'] ?? 0)] ?? null;
            $row['diagnosis']   = $row['pemeriksaan']['soap_a'] ?? null;
        }
        unset($row);

        return $rows;
    }
}
