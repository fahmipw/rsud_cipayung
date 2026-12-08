<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Master data poliklinik — satu sumber kebenaran untuk daftar poli.
 * Form pendaftaran, filter, ringkasan antrian, dan laporan semuanya
 * membaca dari tabel ini, supaya nama poli tidak lagi ditulis manual
 * di banyak tempat dengan ejaan yang berbeda-beda.
 */
class PoliklinikModel extends Model
{
    protected $table            = 'poliklinik';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['kode', 'nama', 'huruf', 'durasi_rata_rata', 'aktif'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'kode'             => 'required|max_length[50]|is_unique[poliklinik.kode]',
        'nama'             => 'required|max_length[100]',
        'huruf'            => 'permit_empty|exact_length[1]|alpha',
        'durasi_rata_rata' => 'permit_empty|integer|greater_than[0]|less_than_equal_to[120]',
        'aktif'            => 'permit_empty|in_list[0,1]',
    ];
    protected $validationMessages = [
        'kode' => [
            'required'  => 'Kode poliklinik wajib diisi.',
            'is_unique' => 'Kode poliklinik sudah dipakai.',
        ],
        'nama' => [
            'required' => 'Nama poliklinik wajib diisi.',
        ],
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    /**
     * Daftar poliklinik aktif, urut berdasarkan kode.
     * Dipakai form pendaftaran, filter, dan ringkasan antrian.
     */
    public function getAktif(): array
    {
        return $this->where('aktif', 1)->orderBy('kode', 'ASC')->findAll();
    }

    /**
     * Ubah durasi rata-rata per pasien (menit) satu poliklinik.
     * Durasi dipakai estimasi waktu tunggu di tiket antrean.
     */
    public function ubahDurasi(int $id, int $menit): ?array
    {
        $row = $this->find($id);
        if (! $row) {
            return null;
        }
        $menit = max(1, min(120, $menit));
        $this->update($id, ['durasi_rata_rata' => $menit]);

        return $this->find($id);
    }
    /**
     * Peta kode poli -> huruf antrean (hanya yang sudah punya huruf).
     * Dipakai format nomor antrean "A-001" di semua tempat.
     */
    public function getHurufMap(): array
    {
        $rows = $this->select('kode, huruf')->findAll();
        $peta = [];
        foreach ($rows as $r) {
            if (! empty($r['huruf'])) {
                $peta[$r['kode']] = strtoupper($r['huruf']);
            }
        }

        return $peta;
    }

    /**
     * Huruf pertama yang masih bebas (A..Z), atau null kalau sudah
     * habis. Dipakai saat poli baru ditambahkan tanpa huruf.
     */
    public function hurufBebasBerikutnya(): ?string
    {
        $dipakai = array_values($this->getHurufMap());
        foreach (range('A', 'Z') as $huruf) {
            if (! in_array($huruf, $dipakai, true)) {
                return $huruf;
            }
        }

        return null;
    }

    /**
     * Ubah huruf satu poliklinik. Huruf harus 1 huruf A-Z dan unik
     * antar poli (poli lain tidak boleh memakai huruf yang sama).
     */
    public function ubahHuruf(int $id, string $huruf): array
    {
        $huruf = strtoupper(trim($huruf));
        if (! preg_match('/^[A-Z]$/', $huruf)) {
            return ['ok' => false, 'error' => 'Huruf harus 1 huruf A-Z.'];
        }
        $row = $this->find($id);
        if (! $row) {
            return ['ok' => false, 'error' => 'Poliklinik tidak ditemukan.'];
        }
        $lain = $this->where('huruf', $huruf)->where('id !=', $id)->first();
        if ($lain) {
            return ['ok' => false, 'error' => "Huruf {$huruf} sudah dipakai {$lain['nama']}."];
        }

        $this->update($id, ['huruf' => $huruf]);

        return ['ok' => true, 'data' => $this->find($id)];
    }

    public function toggleAktif(int $id): ?array
    {
        $row = $this->find($id);
        if (! $row) {
            return null;
        }

        $this->update($id, ['aktif' => $row['aktif'] ? 0 : 1]);

        return $this->find($id);
    }
}
