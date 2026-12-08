<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Janji temu (booking) — pasien dijadwalkan dulu, lalu check-in di
 * hari-H menjadi pendaftaran dengan nomor antrian.
 */
class BookingModel extends Model
{
    protected $table            = 'booking';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'kode_booking', 'nama_pasien', 'nik', 'no_rm', 'tanggal_booking',
        'kode_poliklinik', 'nama_poliklinik', 'jam', 'tanggal_lahir',
        'alamat', 'jenis_kelamin', 'keluhan', 'no_hp', 'status',
        'pendaftaran_id',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'kode_booking'    => 'required|max_length[30]|is_unique[booking.kode_booking]',
        'nama_pasien'     => 'required|max_length[255]',
        'nik'             => 'required|numeric|exact_length[16]',
        'tanggal_booking' => 'required|valid_date[Y-m-d]',
        'kode_poliklinik' => 'required|max_length[50]',
        'nama_poliklinik' => 'required|max_length[100]',
        'tanggal_lahir'   => 'required|valid_date[Y-m-d]',
        'alamat'          => 'required',
        'jenis_kelamin'   => 'required|in_list[L,P]',
        'status'          => 'permit_empty|in_list[terjadwal,check-in,batal]',
    ];
    protected $validationMessages = [
        'nik' => [
            'exact_length' => 'NIK wajib diisi tepat 16 digit angka.',
        ],
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    /**
     * Kode booking berikutnya untuk satu tanggal: BKG-YYYYMMDD-001,
     * naik per hari (bukan global) supaya mudah dibaca di loket.
     */
    public function generateKode(string $tanggal): string
    {
        $prefix = 'BKG-' . date('Ymd', strtotime($tanggal)) . '-';
        $row = $this->selectMax('kode_booking', 'maks')
            ->like('kode_booking', $prefix, 'after')
            ->first();
        $nomor = 0;
        if (! empty($row['maks']) && preg_match('/-(\d+)$/', $row['maks'], $m)) {
            $nomor = (int) $m[1];
        }

        return $prefix . str_pad((string) ($nomor + 1), 3, '0', STR_PAD_LEFT);
    }

    /**
     * Booking yang masih terjadwal untuk satu tanggal (default: hari
     * ini), urut jam lalu nama — dipakai seksi check-in di halaman
     * pendaftaran.
     */
    public function getTerjadwal(string $tanggal): array
    {
        return $this->where('tanggal_booking', $tanggal)
            ->where('status', 'terjadwal')
            ->orderBy('jam', 'ASC')
            ->orderBy('nama_pasien', 'ASC')
            ->findAll();
    }

    /**
     * Semua booking, terbaru dulu (tanggal booking, lalu jam).
     */
    public function getSemua(): array
    {
        return $this->orderBy('tanggal_booking', 'DESC')
            ->orderBy('jam', 'ASC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }

    /**
     * Batalkan booking — hanya bila masih 'terjadwal'.
     */
    public function batalkan(int $id): array
    {
        $row = $this->find($id);
        if (! $row) {
            return ['ok' => false, 'error' => 'Booking tidak ditemukan.'];
        }
        if (($row['status'] ?? '') !== 'terjadwal') {
            return ['ok' => false, 'error' => 'Booking hanya bisa dibatalkan saat status masih Terjadwal.'];
        }

        $this->update($id, ['status' => 'batal']);

        return ['ok' => true, 'data' => $this->find($id)];
    }
}
