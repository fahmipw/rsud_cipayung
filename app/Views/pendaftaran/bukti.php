<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pendaftaran <?= esc($pendaftaran['no_pendaftaran'] ?? '') ?> | Fahmi-Klinik</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }

        .bukti {
            max-width: 720px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.06);
            page-break-inside: avoid;
        }

        .kop {
            border-bottom: 2px solid #0d9488;
        }

        .bukti-nomor {
            font-size: 3.4rem;
            font-weight: 800;
            line-height: 1;
            color: #0d9488;
        }

        .bukti-baris {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 5px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.95rem;
        }

        .bukti-baris:last-child {
            border-bottom: none;
        }

        .ttd-nama {
            border-top: 1px solid #334155;
            display: inline-block;
            padding-top: 4px;
            min-width: 170px;
        }

        @media print {
            @page {
                size: A4;
                margin: 12mm;
            }

            body {
                background: #fff !important;
            }

            .no-print {
                display: none !important;
            }

            .bukti {
                box-shadow: none !important;
                border: 1px solid #000 !important;
                border-radius: 0 !important;
                max-width: none !important;
            }

            .bukti-nomor {
                color: #000 !important;
            }

            .badge {
                background: #fff !important;
                color: #000 !important;
                border: 1px solid #000 !important;
            }

            .kop {
                border-bottom-color: #000 !important;
            }
        }
    </style>
</head>

<body>
    <?php
    $statusLabel = ['menunggu' => 'Menunggu', 'dipanggil' => 'Dipanggil', 'diperiksa' => 'Diperiksa', 'terlewat' => 'Terlewat', 'selesai' => 'Selesai', 'batal' => 'Batal'];
    $status = $pendaftaran['status'] ?? 'menunggu';
    ?>
    <main class="container my-4">
        <div class="bukti p-4">
            <!-- Kop -->
            <div class="kop text-center pb-3 mb-3">
                <p class="text-uppercase fw-bold mb-0" style="letter-spacing: 0.25em; color: #0d9488;">Fahmi-Klinik</p>
                <h4 class="fw-bold mb-1">BUKTI PENDAFTARAN</h4>
                <p class="text-muted small mb-0">No. Pendaftaran: <strong><?= esc($pendaftaran['no_pendaftaran']) ?></strong> &nbsp;·&nbsp; <?= date('d M Y H:i', strtotime($pendaftaran['tanggal_pendaftaran'])) ?> WIB</p>
            </div>

            <!-- Nomor antrean -->
            <div class="text-center mb-3">
                <p class="text-muted small text-uppercase mb-1">Nomor Antrean</p>
                <div class="bukti-nomor"><?= esc($pendaftaran['nomor_tampil'] ?? '—') ?></div>
                <div class="mt-2">
                    <span class="badge rounded-pill px-3 py-2" style="background-color: #f0fdfa; color: #0f766e; border: 1px solid #ccfbf1;"><?= $statusLabel[$status] ?? esc($status) ?></span>
                    <?php if (!empty($pendaftaran['prioritas'])): ?>
                        <span class="badge rounded-pill px-3 py-2" style="background-color: #fef3c7; color: #92400e;">Jalur Prioritas</span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Data pasien -->
            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="bukti-baris"><span class="text-muted">Nama Pasien</span><strong><?= esc($pendaftaran['nama_pasien']) ?></strong></div>
                    <div class="bukti-baris"><span class="text-muted">No. RM</span><strong><?= esc($pendaftaran['no_rm']) ?></strong></div>
                    <div class="bukti-baris"><span class="text-muted">NIK</span><span><?= esc($pendaftaran['nik'] ?? '-') ?></span></div>
                    <div class="bukti-baris"><span class="text-muted">Tanggal Lahir</span><span><?= esc($pendaftaran['tanggal_lahir'] ?? '-') ?></span></div>
                    <div class="bukti-baris"><span class="text-muted">Jenis Kelamin</span><span><?= ($pendaftaran['jenis_kelamin'] ?? '') === 'P' ? 'Perempuan' : 'Laki-Laki' ?></span></div>
                </div>
                <div class="col-sm-6">
                    <div class="bukti-baris"><span class="text-muted">Poliklinik</span><strong><?= esc($pendaftaran['nama_poliklinik']) ?></strong></div>
                    <div class="bukti-baris"><span class="text-muted">No. HP</span><span><?= esc($pendaftaran['no_hp'] ?? '-') ?></span></div>
                    <div class="bukti-baris"><span class="text-muted">Alergi</span><span class="<?= !empty($pendaftaran['alergi']) ? 'text-danger fw-semibold' : '' ?>"><?= !empty($pendaftaran['alergi']) ? esc($pendaftaran['alergi']) : 'Tidak ada' ?></span></div>
                    <div class="bukti-baris"><span class="text-muted">Estimasi Tunggu</span><strong><?php if ($estimasi === null): ?>—<?php elseif ($status === 'dipanggil'): ?>Sedang dipanggil<?php elseif ($estimasi['di_depan'] === 0): ?>Tidak ada antrean di depan<?php else: ?>± <?= (int) $estimasi['menit'] ?> menit (<?= (int) $estimasi['di_depan'] ?> antrean di depan)<?php endif; ?></strong></div>
                    <div class="bukti-baris"><span class="text-muted">Alamat</span><span class="text-end"><?= esc($pendaftaran['alamat'] ?? '-') ?></span></div>
                </div>
            </div>

            <!-- Tanda tangan -->
            <div class="row mt-4 pt-2 text-center">
                <div class="col-6">
                    <p class="small text-muted mb-4">Petugas Pendaftaran</p>
                    <p class="mb-0"><span class="ttd-nama">( ............................ )</span></p>
                </div>
                <div class="col-6">
                    <p class="small text-muted mb-4">Pasien</p>
                    <p class="mb-0"><span class="ttd-nama">( <?= esc($pendaftaran['nama_pasien']) ?> )</span></p>
                </div>
            </div>

            <p class="text-muted small text-center mt-4 mb-0">Simpan bukti ini dan tunjukkan saat nomor antrean Anda dipanggil. Perhatikan layar antrean atau panggilan suara petugas.</p>
        </div>

        <div class="text-center mt-4 no-print">
            <button onclick="window.print()" class="btn btn-primary rounded-pill px-4 shadow-sm" style="background-color: #0d9488; border-color: #0d9488;">
                <i class="bi bi-printer me-2"></i> Cetak Bukti
            </button>
            <a href="<?= base_url('pendaftaran') ?>" class="btn btn-outline-secondary rounded-pill px-4 ms-2">Kembali ke Pendaftaran</a>
        </div>
    </main>
</body>

</html>
