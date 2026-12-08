<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Antrean <?= $pendaftaran['nomor_antrian'] ? str_pad($pendaftaran['nomor_antrian'], 3, '0', STR_PAD_LEFT) : '' ?> | Fahmi-Klinik</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f8fafc;
        }

        .tiket {
            max-width: 400px;
            margin: 0 auto;
            background: #ffffff;
            border: 2px dashed #94a3b8;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08);
        }

        .tiket-nomor {
            font-size: 4.5rem;
            font-weight: 800;
            line-height: 1;
            color: #0d9488;
        }

        .tiket-baris {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 6px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.95rem;
        }

        .tiket-baris:last-child {
            border-bottom: none;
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

            .tiket {
                box-shadow: none !important;
                border: 2px dashed #000 !important;
                border-radius: 0 !important;
            }

            .tiket-nomor {
                color: #000 !important;
            }

            .badge {
                background: #fff !important;
                color: #000 !important;
                border: 1px solid #000 !important;
            }
        }
    </style>
</head>

<body>
    <main class="container my-5">
        <div class="tiket p-4 text-center">
            <p class="text-uppercase fw-bold mb-0" style="letter-spacing: 0.2em; color: #0d9488;">Fahmi-Klinik</p>
            <p class="text-muted small mb-3">Tiket Nomor Antrean</p>

            <p class="text-muted small text-uppercase mb-1">Nomor Antrean Anda</p>
            <div class="tiket-nomor"><?= $pendaftaran['nomor_antrian'] ? str_pad($pendaftaran['nomor_antrian'], 3, '0', STR_PAD_LEFT) : '—' ?></div>

            <?php if (!empty($pendaftaran['prioritas'])): ?>
                <span class="badge rounded-pill px-3 py-2 mt-2" style="background-color: #fef3c7; color: #92400e;">Jalur Prioritas</span>
            <?php endif; ?>

            <div class="text-start mt-4">
                <div class="tiket-baris">
                    <span class="text-muted">Nama Pasien</span>
                    <strong><?= esc($pendaftaran['nama_pasien']) ?></strong>
                </div>
                <div class="tiket-baris">
                    <span class="text-muted">No. RM</span>
                    <strong><?= esc($pendaftaran['no_rm']) ?></strong>
                </div>
                <div class="tiket-baris">
                    <span class="text-muted">Poliklinik</span>
                    <strong><?= esc($pendaftaran['nama_poliklinik']) ?></strong>
                </div>
                <div class="tiket-baris">
                    <span class="text-muted">Waktu Daftar</span>
                    <span><?= date('d M Y H:i', strtotime($pendaftaran['tanggal_pendaftaran'])) ?></span>
                </div>
                <div class="tiket-baris">
                    <span class="text-muted">Estimasi Menunggu</span>
                    <strong>
                        <?php if ($estimasi === null): ?>
                            —
                        <?php elseif (($pendaftaran['status'] ?? '') === 'dipanggil'): ?>
                            Sedang dipanggil
                        <?php elseif ($estimasi['di_depan'] === 0): ?>
                            Tidak ada antrean di depan
                        <?php else: ?>
                            ± <?= (int) $estimasi['menit'] ?> menit (<?= (int) $estimasi['di_depan'] ?> antrean di depan)
                        <?php endif; ?>
                    </strong>
                </div>
            </div>

            <p class="text-muted small mt-4 mb-0">Simpan tiket ini dan tunjukkan saat nomor antrian Anda dipanggil. Perhatikan layar antrean atau panggilan suara petugas.</p>
        </div>

        <div class="text-center mt-4 no-print">
            <button onclick="window.print()" class="btn btn-primary rounded-pill px-4 shadow-sm" style="background-color: #0d9488; border-color: #0d9488;">
                <i class="bi bi-printer me-2"></i> Cetak Tiket
            </button>
            <a href="<?= base_url('pendaftaran') ?>" class="btn btn-outline-secondary rounded-pill px-4 ms-2">Kembali ke Pendaftaran</a>
        </div>
    </main>
</body>

</html>
