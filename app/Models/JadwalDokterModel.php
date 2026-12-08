<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Jadwal praktik dokter — hari + jam per dokter. Satu dokter boleh
 * punya beberapa hari; satu hari hanya sekali per dokter (unique
 * dokter_id + hari). Dipakai header Ruang Dokter ("jadwal hari ini")
 * dan form Booking (dokter yang praktik di tanggal yang dipilih).
 */
class JadwalDokterModel extends Model
{
    protected $table            = 'jadwal_dokter';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['dokter_id', 'hari', 'jam_mulai', 'jam_selesai', 'aktif'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    protected $validationRules = [
        'dokter_id'   => 'required|integer',
        'hari'        => 'required|in_list[Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu]',
        'jam_mulai'   => 'required',
        'jam_selesai' => 'required',
        'aktif'       => 'permit_empty|in_list[0,1]',
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    /**
     * Nama hari (Indonesia) dari tanggal Y-m-d.
     */
    public static function hariDariTanggal(string $tanggal): string
    {
        // date('N'): 1 = Senin ... 7 = Minggu.
        $n = (int) date('N', strtotime($tanggal));

        return self::HARI[$n - 1];
    }

    /**
     * Jadwal satu dokter, urut Senin s.d. Minggu.
     */
    public function getByDokter(int $dokterId): array
    {
        $rows = $this->where('dokter_id', $dokterId)->findAll();
        $urut = array_flip(self::HARI);
        usort($rows, static fn ($a, $b) => ($urut[$a['hari']] ?? 99) <=> ($urut[$b['hari']] ?? 99));

        return $rows;
    }

    /**
     * Jadwal satu dokter pada satu tanggal (hari itu), yang aktif.
     */
    public function getJadwalHariIni(int $dokterId, ?string $tanggal = null): ?array
    {
        $tanggal = $tanggal ?: date('Y-m-d');

        return $this->where('dokter_id', $dokterId)
            ->where('hari', self::hariDariTanggal($tanggal))
            ->where('aktif', 1)
            ->first();
    }

    /**
     * Tambah jadwal. Tolak bila dokter itu sudah punya jadwal di hari
     * yang sama (unique dokter_id + hari).
     */
    public function tambah(int $dokterId, string $hari, string $jamMulai, string $jamSelesai): array
    {
        if (! in_array($hari, self::HARI, true)) {
            return ['ok' => false, 'error' => 'Hari tidak valid.'];
        }
        if ($jamSelesai <= $jamMulai) {
            return ['ok' => false, 'error' => 'Jam selesai harus setelah jam mulai.'];
        }
        $ada = $this->where('dokter_id', $dokterId)->where('hari', $hari)->first();
        if ($ada) {
            return ['ok' => false, 'error' => "Dokter ini sudah punya jadwal hari {$hari}."];
        }

        if (! $this->insert([
            'dokter_id'   => $dokterId,
            'hari'        => $hari,
            'jam_mulai'   => $jamMulai,
            'jam_selesai' => $jamSelesai,
            'aktif'       => 1,
        ])) {
            return ['ok' => false, 'error' => implode(' ', $this->errors())];
        }

        return ['ok' => true, 'data' => $this->find($this->getInsertID())];
    }

    /**
     * Hapus satu baris jadwal.
     */
    public function hapus(int $id): bool
    {
        $row = $this->find($id);
        if (! $row) {
            return false;
        }

        return (bool) $this->delete($id);
    }

    /**
     * Dokter aktif satu poli yang praktik pada tanggal itu (hari
     * tanggal tersebut), beserta jam praktiknya. Dipakai form Booking.
     */
    public function getDokterPraktik(string $kodePoli, string $tanggal): array
    {
        $hari = self::hariDariTanggal($tanggal);

        return $this->db->table('jadwal_dokter j')
            ->select('d.id AS dokter_id, d.kode_dokter, d.nama_dokter, d.spesialisasi, d.ruangan, j.hari, j.jam_mulai, j.jam_selesai')
            ->join('dokter d', 'd.id = j.dokter_id')
            ->where('d.kode_poliklinik', $kodePoli)
            ->where('d.aktif', 1)
            ->where('j.hari', $hari)
            ->where('j.aktif', 1)
            ->orderBy('d.kode_dokter', 'ASC')
            ->get()->getResultArray();
    }
}
