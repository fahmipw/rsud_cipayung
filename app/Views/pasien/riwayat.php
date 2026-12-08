<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat <?= esc($pasien['nama_pasien']) ?> | Fahmi-Klinik</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0d9488;
            --primary-hover: #0f766e;
            --bg-base: #f8fafc;
        }
        body { font-family: 'Outfit', sans-serif; background-color: var(--bg-base); }
        .main-header { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); }
        .custom-card { background: #ffffff; border-radius: 16px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05); }
        .avatar-initial {
            width: 64px; height: 64px; border-radius: 50%;
            background: linear-gradient(135deg, #0d9488, #0f766e);
            color: #fff; display: flex; align-items: center; justify-content: center;
            font-size: 1.6rem; font-weight: 700; flex-shrink: 0;
        }
        .timeline { position: relative; padding-left: 28px; }
        .timeline::before {
            content: ''; position: absolute; left: 9px; top: 6px; bottom: 6px;
            width: 2px; background: #e2e8f0;
        }
        .timeline-item { position: relative; padding-bottom: 1.5rem; }
        .timeline-item:last-child { padding-bottom: 0; }
        .timeline-dot {
            position: absolute; left: -28px; top: 2px;
            width: 20px; height: 20px; border-radius: 50%;
            background: var(--primary-color); border: 3px solid #fff;
            box-shadow: 0 0 0 2px #ccfbf1;
        }
        .timeline-dot.muted { background: #94a3b8; box-shadow: 0 0 0 2px #e2e8f0; }
    </style>
</head>
<body>
    <header class="main-header shadow-sm sticky-top">
        <nav class="navbar navbar-expand-lg container py-2">
            <a href="<?= base_url('dashboard') ?>" class="navbar-brand text-decoration-none fw-bold fs-5 d-flex align-items-center gap-2" style="color: var(--primary-color);">
                <i class="bi bi-heart-pulse bg-teal text-white p-2 rounded"></i> Fahmi-Klinik | Riwayat Pasien
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                aria-controls="navbarMenu" aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMenu">
                <div class="navbar-nav ms-auto gap-1 py-2 py-lg-0">
                    <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary border-0 text-start"><i class="bi bi-people"></i> Daftar Pasien</a>
                    <a href="<?= base_url('pendaftaran') ?>" class="btn btn-outline-secondary border-0 text-start"><i class="bi bi-person-plus"></i> Pendaftaran</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-5">
        <?php
        $statusWarna = [
            'menunggu' => ['bg' => '#fef3c7', 'fg' => '#92400e', 'label' => 'Menunggu'],
            'dipanggil' => ['bg' => '#dbeafe', 'fg' => '#1e40af', 'label' => 'Dipanggil'],
            'selesai'  => ['bg' => '#d1fae5', 'fg' => '#065f46', 'label' => 'Selesai'],
            'batal'    => ['bg' => '#e2e8f0', 'fg' => '#475569', 'label' => 'Batal'],
        ];
        $inisial = mb_strtoupper(mb_substr($pasien['nama_pasien'], 0, 1));
        ?>

        <!-- Kartu identitas pasien -->
        <div class="custom-card p-4 mb-4">
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <div class="avatar-initial"><?= esc($inisial) ?></div>
                <div class="flex-grow-1">
                    <h4 class="fw-bold mb-1"><?= esc($pasien['nama_pasien']) ?></h4>
                    <div class="text-muted small">
                        <span class="me-3"><i class="bi bi-card-text me-1"></i>RM: <strong><?= esc($pasien['no_rm']) ?></strong></span>
                        <span><i class="bi bi-person-vcard me-1"></i>NIK: <strong><?= esc($pasien['nik']) ?></strong></span>
                    </div>
                </div>
                <div class="d-flex gap-3 text-center">
                    <div>
                        <div class="fw-bold fs-4" style="color: var(--primary-color);"><?= esc($total_kunjungan) ?></div>
                        <div class="text-muted small">Kunjungan</div>
                    </div>
                    <div>
                        <div class="fw-bold fs-4" style="color: var(--primary-color);"><?= esc($total_pemeriksaan) ?></div>
                        <div class="text-muted small">Pemeriksaan</div>
                    </div>
                    <div>
                        <div class="fw-bold fs-6 pt-1"><?= date('d M Y', strtotime($kunjungan_terakhir)) ?></div>
                        <div class="text-muted small">Terakhir Kunjung</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Timeline riwayat -->
        <div class="custom-card p-4">
            <h5 class="fw-bold mb-4"><i class="bi bi-clock-history" style="color: var(--primary-color);"></i> Riwayat Kunjungan &amp; Pemeriksaan</h5>

            <?php if (empty($timeline)): ?>
                <div class="text-center text-muted py-5">Belum ada riwayat kunjungan untuk pasien ini.</div>
            <?php else: ?>
                <div class="timeline">
                    <?php foreach ($timeline as $item): ?>
                        <?php $st = $item['status'] ? ($statusWarna[$item['status']] ?? $statusWarna['menunggu']) : null; ?>
                        <div class="timeline-item">
                            <span class="timeline-dot <?= $item['status'] ? '' : 'muted' ?>"></span>
                            <div class="border rounded-4 p-3">
                                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                                    <div>
                                        <div class="fw-bold" style="font-size: 1.05rem;">
                                            <?= $item['nama_poliklinik'] ? esc($item['nama_poliklinik']) : 'Kunjungan (tanpa pendaftaran)' ?>
                                            <?php if ($item['nomor_antrian']): ?>
                                                <span class="text-muted fw-normal small ms-1">· Antrian <?= str_pad($item['nomor_antrian'], 3, '0', STR_PAD_LEFT) ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="text-muted small">
                                            <i class="bi bi-calendar-event me-1"></i><?= date('d M Y, H:i', strtotime($item['tanggal'])) ?>
                                            <?php if ($item['no_pendaftaran']): ?>
                                                <span class="ms-2 text-nowrap"><i class="bi bi-hash me-1"></i><?= esc($item['no_pendaftaran']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <?php if (!empty($item['catatan_pemeriksaan'])): ?>
                                            <div class="small mt-2 p-2 rounded-3" style="background-color: #f0fdfa;">
                                                <i class="bi bi-clipboard2-pulse me-1"></i><strong>Catatan pemeriksaan:</strong>
                                                <?= nl2br(esc($item['catatan_pemeriksaan'])) ?>
                                                <?php if (!empty($item['dokter_pemeriksa'])): ?>
                                                    <div class="text-muted mt-1"><i class="bi bi-person-badge me-1"></i>Diperiksa oleh: <?= esc($item['dokter_pemeriksa']) ?></div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="d-flex flex-column align-items-end gap-2">
                                        <?php if ($st): ?>
                                            <span class="badge rounded-pill px-3 py-1 fw-medium"
                                                style="background-color: <?= $st['bg'] ?>; color: <?= $st['fg'] ?>; font-size: 0.78rem;">
                                                <?= $st['label'] ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge rounded-pill px-3 py-1 fw-medium bg-light text-secondary border"
                                                style="font-size: 0.78rem;">Kunjungan</span>
                                        <?php endif; ?>
                                        <?php if ($item['pendaftaran_id']): ?>
                                            <a href="<?= base_url('pendaftaran/detail/' . $item['pendaftaran_id']) ?>" class="btn btn-sm btn-outline-secondary">
                                                <i class="bi bi-eye"></i> Detail
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Fallback bila CDN Bootstrap gagal dimuat: menu tetap terlihat
        // (tombol hamburger tidak akan berfungsi tanpa JS Bootstrap).
        if (typeof bootstrap === 'undefined') {
            var menu = document.getElementById('navbarMenu');
            if (menu) { menu.classList.add('show'); }
            var toggler = document.querySelector('.navbar-toggler');
            if (toggler) { toggler.style.display = 'none'; }
        }
    </script>
</body>
</html>
