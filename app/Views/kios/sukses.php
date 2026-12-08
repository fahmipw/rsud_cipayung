<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nomor Antrean <?= esc($pendaftaran['nomor_tampil'] ?? '') ?> | Fahmi-Klinik</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0d9488;
            --bg-base: #f8fafc;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-base);
            min-height: 100vh;
        }

        .nomor-besar {
            font-size: clamp(6rem, 22vw, 11rem);
            font-weight: 800;
            line-height: 1;
            color: var(--primary-color);
        }

        .kartu {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.06);
        }

        @media print {
            body {
                background: #fff !important;
            }

            .no-print {
                display: none !important;
            }

            .kartu {
                box-shadow: none !important;
                border: 2px dashed #000 !important;
            }

            .nomor-besar {
                color: #000 !important;
            }
        }
    </style>
</head>

<body>
    <main class="container my-4 my-md-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="kartu p-4 p-md-5 text-center">
                    <p class="text-uppercase fw-bold mb-0" style="letter-spacing: 0.2em; color: var(--primary-color);">Fahmi-Klinik</p>
                    <p class="text-muted small mb-1">Nomor Antrean Anda</p>
                    <div class="nomor-besar"><?= esc($pendaftaran['nomor_tampil'] ?? '—') ?></div>

                    <?php if (!empty($pendaftaran['prioritas'])): ?>
                        <span class="badge rounded-pill px-3 py-2 mt-2" style="background-color: #fef3c7; color: #92400e;">Jalur Prioritas</span>
                    <?php endif; ?>

                    <h4 class="fw-bold mt-3 mb-0"><?= esc($pendaftaran['nama_pasien']) ?></h4>
                    <p class="text-muted mb-4"><?= esc($pendaftaran['nama_poliklinik']) ?> · No. RM: <?= esc($pendaftaran['no_rm']) ?></p>

                    <div class="text-start border rounded-4 p-3 mb-4" style="background-color: #f8fafc;">
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-muted">Estimasi Menunggu</span>
                            <strong>
                                <?php if ($estimasi === null): ?>
                                    —
                                <?php elseif ($estimasi['di_depan'] === 0): ?>
                                    Tidak ada antrean di depan
                                <?php else: ?>
                                    ± <?= (int) $estimasi['menit'] ?> menit (<?= (int) $estimasi['di_depan'] ?> antrean di depan)
                                <?php endif; ?>
                            </strong>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-muted">Waktu Daftar</span>
                            <span><?= date('d M Y H:i', strtotime($pendaftaran['tanggal_pendaftaran'])) ?> WIB</span>
                        </div>
                    </div>

                    <p class="text-muted small">Simpan nomor ini dan perhatikan layar antrean atau panggilan suara petugas. Cek status antrean Anda kapan pun lewat NIK di halaman utama.</p>

                    <div class="d-flex flex-column flex-sm-row justify-content-center gap-2 mt-4 no-print">
                        <button onclick="window.print()" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold" style="background-color: var(--primary-color); border-color: var(--primary-color);">
                            <i class="bi bi-printer me-1"></i> Cetak Nomor
                        </button>
                        <a href="<?= base_url('kios') ?>" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold">
                            <i class="bi bi-ticket-perforated me-1"></i> Ambil Nomor Lain
                        </a>
                        <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold">
                            <i class="bi bi-house me-1"></i> Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>

</html>
