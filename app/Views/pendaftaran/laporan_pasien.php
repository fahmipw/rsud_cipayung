<?php
// Warna badge per poliklinik: tiap poli beda warna, stabil per kode.
// POL-001 -> teal, POL-002 -> biru, POL-003 -> kuning, dst (berulang tiap 6).
// (Versi PHP dari poliWarna() di pendaftaran/index.php & pasien_view.php)
function poliWarna($kode) {
    $palet = [
        ['#f0fdfa', '#0f766e', '#ccfbf1'],
        ['#eff6ff', '#1d4ed8', '#dbeafe'],
        ['#fffbeb', '#b45309', '#fde68a'],
        ['#f5f3ff', '#6d28d9', '#ddd6fe'],
        ['#fff1f2', '#be123c', '#fecdd3'],
        ['#f1f5f9', '#334155', '#e2e8f0'],
    ];
    if (preg_match('/(\d+)$/', (string) $kode, $m)) {
        $i = (intval($m[1]) - 1) % count($palet);
    } else {
        $h = 0;
        foreach (str_split((string) $kode) as $c) $h += ord($c);
        $i = $h % count($palet);
    }
    return $palet[$i];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Pasien | Fahmi-Klinik</title>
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
    </style>
</head>
<body>
    <header class="main-header shadow-sm sticky-top">
        <nav class="navbar navbar-expand-lg container py-2">
            <a href="<?= base_url('pendaftaran') ?>" class="navbar-brand text-decoration-none fw-bold fs-5 text-teal d-flex align-items-center gap-2" style="color: var(--primary-color);">
                <i class="bi bi-heart-pulse bg-teal text-white p-2 rounded"></i> Fahmi-Klinik | Laporan
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                aria-controls="navbarMenu" aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMenu">
                <div class="navbar-nav ms-auto gap-1 py-2 py-lg-0">
                    <a href="<?= base_url('pendaftaran') ?>" class="btn btn-outline-secondary border-0 text-start"><i class="bi bi-person-plus"></i> Pendaftaran</a>
                    <a href="<?= base_url('pendaftaran/laporan') ?>" class="btn btn-outline-secondary border-0 text-start"><i class="bi bi-bar-chart"></i> Lap. Poli</a>
                    <a href="<?= base_url('pendaftaran/laporan-pasien') ?>" class="btn btn-outline-secondary border-0 active text-start"><i class="bi bi-people"></i> Lap. Pasien</a>
                    <a href="<?= base_url('pendaftaran/riwayat') ?>" class="btn btn-outline-secondary border-0 text-start"><i class="bi bi-clock-history"></i> Riwayat</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-5">
        <div class="custom-card p-4">
            <h5 class="fw-bold mb-4"><i class="bi bi-graph-up-arrow text-teal"></i> Laporan Demografi & Data Pasien</h5>
            
            <!-- Filter Form -->
            <div class="bg-light p-3 rounded-3 mb-4 border">
                <form action="" method="get" class="d-flex flex-wrap gap-3 align-items-end">
                    <div>
                        <label class="form-label text-muted small mb-1">Dari Tanggal</label>
                        <input type="date" name="start_date" class="form-control" value="<?= esc($start_date) ?>" required>
                    </div>
                    <div>
                        <label class="form-label text-muted small mb-1">Sampai Tanggal</label>
                        <input type="date" name="end_date" class="form-control" value="<?= esc($end_date) ?>" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn text-white px-4" style="background-color: var(--primary-color);"><i class="bi bi-filter"></i> Filter</button>
                        <?php if($start_date || $end_date): ?>
                        <a href="<?= base_url('pendaftaran/laporan-pasien') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-counterclockwise"></i> Reset</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <div class="row g-4 mt-2">
                <!-- Total Pasien Unik -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%); color: white;">
                        <div class="card-body p-4 text-center">
                            <i class="bi bi-people display-4 mb-3"></i>
                            <h6 class="text-uppercase text-white-50 letter-spacing-1">Total Pasien Unik</h6>
                            <h1 class="display-3 fw-bold mb-0 text-white"><?= esc($statistik['total_unik']) ?></h1>
                            <p class="mb-0 text-white-50">Berdasarkan Nomor RM</p>
                        </div>
                    </div>
                </div>

                <!-- Distribusi Gender -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                        <div class="card-body p-4">
                            <h6 class="fw-bold text-muted mb-4 text-center">Distribusi Jenis Kelamin</h6>
                            <ul class="list-group list-group-flush">
                                <?php 
                                    $has_gender = false;
                                    foreach($statistik['gender'] as $g): 
                                        if(!empty($g['jenis_kelamin'])):
                                            $has_gender = true;
                                            $icon = $g['jenis_kelamin'] == 'L' ? 'bi-gender-male text-primary' : 'bi-gender-female text-danger';
                                            $label = $g['jenis_kelamin'] == 'L' ? 'Laki-Laki' : 'Perempuan';
                                ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 mb-2">
                                    <span><i class="bi <?= $icon ?> fs-5 me-2"></i> <?= $label ?></span>
                                    <span class="badge bg-light text-dark rounded-pill fs-6 border"><?= esc($g['total']) ?> Orang</span>
                                </li>
                                <?php endif; endforeach; ?>
                                
                                <?php if(!$has_gender): ?>
                                    <div class="text-center text-muted py-3">Belum ada data gender</div>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Data Tabel Pasien -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <h6 class="fw-bold m-0"><i class="bi bi-table text-teal"></i> Detail Data Pendaftaran</h6>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="badge bg-light text-dark border">
                                Periode: <?= $start_date ? date('d/m/Y', strtotime($start_date)) : 'Semua Waktu' ?> - <?= $end_date ? date('d/m/Y', strtotime($end_date)) : 'Semua Waktu' ?>
                            </span>
                            <a href="<?= base_url('pendaftaran/laporan-pasien/export') ?>?<?= http_build_query(array_filter(['start_date' => $start_date, 'end_date' => $end_date])) ?>" class="btn btn-sm text-white" style="background-color: var(--primary-color);"><i class="bi bi-file-earmark-spreadsheet"></i> Export CSV</a>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle border">
                            <thead class="table-light">
                                <tr>
                                    <th>No Pendaftaran</th>
                                    <th>RM</th>
                                    <th>Nama Pasien</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Poli Tujuan</th>
                                    <th>Waktu Daftar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($statistik['data_tabel'])): ?>
                                <tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada data pendaftaran pada periode ini.</td></tr>
                                <?php else: ?>
                                    <?php foreach($statistik['data_tabel'] as $row): ?>
                                    <tr>
                                        <td><span class="badge bg-light text-dark border fw-normal"><?= esc($row['no_pendaftaran']) ?></span></td>
                                        <td class="fw-semibold text-muted" style="font-size: 0.9rem;"><?= esc($row['no_rm']) ?></td>
                                        <td class="fw-bold text-dark"><?= esc($row['nama_pasien']) ?></td>
                                        <td><?= $row['jenis_kelamin'] == 'L' ? 'Laki-Laki' : 'Perempuan' ?></td>
                                        <td><?php $w = poliWarna($row['kode_poliklinik']); ?><span class="badge" style="background-color: <?= $w[0] ?>; color: <?= $w[1] ?>; border: 1px solid <?= $w[2] ?>;"><?= esc($row['nama_poliklinik']) ?></span></td>
                                        <td><?= date('d M Y, H:i', strtotime($row['tanggal_pendaftaran'])) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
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
