<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep <?= esc($pendaftaran['nama_pasien'] ?? '') ?> | Fahmi-Klinik</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }

        .resep {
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

        .resep-baris {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 5px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.95rem;
        }

        .resep-baris:last-child {
            border-bottom: none;
        }

        .tanda-r {
            font-size: 2.2rem;
            font-weight: 800;
            font-style: italic;
            color: #0d9488;
            line-height: 1;
        }

        .resep-item {
            padding: 4px 0;
            border-bottom: 1px dashed #e2e8f0;
            font-size: 1rem;
        }

        .resep-item:last-child {
            border-bottom: none;
        }

        .ttd-nama {
            border-top: 1px solid #334155;
            display: inline-block;
            padding-top: 4px;
            min-width: 200px;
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

            .resep {
                box-shadow: none !important;
                border: 1px solid #000 !important;
                border-radius: 0 !important;
                max-width: none !important;
            }

            .tanda-r {
                color: #000 !important;
            }

            .kop {
                border-bottom-color: #000 !important;
            }
        }
    </style>
</head>

<body>
    <?php
    $tanggalPeriksa = $pemeriksaan['created_at'] ?? ($pendaftaran['tanggal_pendaftaran'] ?? null);
    $resepBaris = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($pemeriksaan['soap_p'] ?? '')))));
    ?>
    <main class="container my-4">
        <div class="resep p-4">
            <!-- Kop -->
            <div class="kop text-center pb-3 mb-3">
                <p class="text-uppercase fw-bold mb-0" style="letter-spacing: 0.25em; color: #0d9488;">Fahmi-Klinik</p>
                <h4 class="fw-bold mb-1">RESEP DOKTER</h4>
                <p class="text-muted small mb-0">No. Pendaftaran: <strong><?= esc($pemeriksaan['no_pendaftaran'] ?? '') ?></strong> &nbsp;·&nbsp; <?= $tanggalPeriksa ? date('d M Y H:i', strtotime($tanggalPeriksa)) : '-' ?> WIB</p>
            </div>

            <!-- Data pasien + dokter -->
            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <div class="resep-baris"><span class="text-muted">Nama Pasien</span><strong><?= esc($pendaftaran['nama_pasien'] ?? '-') ?></strong></div>
                    <div class="resep-baris"><span class="text-muted">No. RM</span><strong><?= esc($pendaftaran['no_rm'] ?? '-') ?></strong></div>
                    <div class="resep-baris"><span class="text-muted">Umur</span><span><?= $umur !== null ? (int) $umur . ' tahun' : '-' ?></span></div>
                    <div class="resep-baris"><span class="text-muted">Alamat</span><span class="text-end"><?= esc($pendaftaran['alamat'] ?? '-') ?></span></div>
                </div>
                <div class="col-sm-6">
                    <div class="resep-baris"><span class="text-muted">Dokter</span><strong><?= esc($pemeriksaan['nama_dokter'] ?? '-') ?></strong></div>
                    <div class="resep-baris"><span class="text-muted">Poliklinik</span><span><?= esc($pendaftaran['nama_poliklinik'] ?? '-') ?></span></div>
                    <div class="resep-baris"><span class="text-muted">Ruangan</span><span><?= !empty($dokter['ruangan']) ? esc($dokter['ruangan']) : '-' ?></span></div>
                    <div class="resep-baris"><span class="text-muted">Diagnosis</span><strong><?= esc($pemeriksaan['soap_a'] ?? '-') ?></strong></div>
                </div>
            </div>

            <!-- Isi resep -->
            <div class="d-flex gap-3">
                <div class="tanda-r">R/</div>
                <div class="flex-grow-1">
                    <?php if (empty($resepBaris)): ?>
                        <p class="text-muted mb-0 py-2">Tidak ada resep pada kunjungan ini.</p>
                    <?php else: ?>
                        <ol class="mb-0 ps-3">
                            <?php foreach ($resepBaris as $baris): ?>
                                <li class="resep-item"><?= esc($baris) ?></li>
                            <?php endforeach; ?>
                        </ol>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tanda tangan -->
            <div class="row mt-4 pt-2">
                <div class="col-6"></div>
                <div class="col-6 text-center">
                    <p class="small text-muted mb-4">Dokter Pemeriksa</p>
                    <p class="mb-0"><span class="ttd-nama">( <?= esc($pemeriksaan['nama_dokter'] ?? '') ?> )</span></p>
                </div>
            </div>

            <p class="text-muted small text-center mt-4 mb-0">Resep ini hanya berlaku untuk pasien di atas. Tanyakan kepada petugas atau dokter bila ada yang kurang jelas.</p>
        </div>

        <div class="text-center mt-4 no-print">
            <button onclick="window.print()" class="btn btn-primary rounded-pill px-4 shadow-sm" style="background-color: #0d9488; border-color: #0d9488;">
                <i class="bi bi-printer me-2"></i> Cetak Resep
            </button>
            <a href="<?= esc($kembaliUrl ?? base_url('pendaftaran')) ?>" class="btn btn-outline-secondary rounded-pill px-4 ms-2"><?= esc($kembaliLabel ?? 'Kembali') ?></a>
        </div>
    </main>
</body>

</html>
