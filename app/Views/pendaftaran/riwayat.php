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
    <title>Riwayat Kunjungan | Fahmi-Klinik</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --primary-color: #0d9488; --bg-base: #f8fafc; }
        body { font-family: 'Outfit', sans-serif; background-color: var(--bg-base); }
        .main-header { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); }
        .custom-card { background: #ffffff; border-radius: 16px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
    <header class="main-header shadow-sm py-3 sticky-top">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="<?= base_url('pendaftaran') ?>" class="text-decoration-none fw-bold fs-5 text-teal d-flex align-items-center gap-2" style="color: var(--primary-color);">
                <i class="bi bi-heart-pulse bg-teal text-white p-2 rounded"></i> Fahmi-Klinik | Riwayat Kunjungan
            </a>
            <div class="d-flex gap-2">
                <a href="<?= base_url('pendaftaran') ?>" class="btn btn-outline-secondary border-0"><i class="bi bi-person-plus"></i> Pendaftaran</a>
                <a href="<?= base_url('pendaftaran/laporan') ?>" class="btn btn-outline-secondary border-0"><i class="bi bi-bar-chart"></i> Lap. Poli</a>
                <a href="<?= base_url('pendaftaran/laporan-pasien') ?>" class="btn btn-outline-secondary border-0"><i class="bi bi-people"></i> Lap. Pasien</a>
                <a href="<?= base_url('pendaftaran/riwayat') ?>" class="btn btn-outline-secondary border-0 active"><i class="bi bi-clock-history"></i> Riwayat</a>
            </div>
        </div>
    </header>

    <main class="container my-5">
        <div class="custom-card p-4">
            <div class="row align-items-center mb-4 border-bottom pb-3">
                <div class="col-md-6">
                    <h5 class="fw-bold m-0"><i class="bi bi-clock-history text-teal"></i> Riwayat Kunjungan Pasien</h5>
                </div>
                <div class="col-md-6">
                    <form action="<?= base_url('pendaftaran/riwayat') ?>" method="GET" class="d-flex gap-2">
                        <input type="text" name="keyword" class="form-control rounded-pill" placeholder="Cari No RM atau Nama Pasien..." value="<?= esc($keyword) ?>">
                        <button type="submit" class="btn btn-teal rounded-pill px-4" style="background-color: var(--primary-color); color: white;">Cari</button>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border">
                    <thead class="table-light">
                        <tr>
                            <th class="py-3">No</th>
                            <th class="py-3">Tanggal Kunjungan</th>
                            <th class="py-3">No RM</th>
                            <th class="py-3">Nama Pasien</th>
                            <th class="py-3">Poliklinik</th>
                            <th class="py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($riwayat)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-folder-x display-4 d-block mb-3"></i>
                                    Data riwayat kunjungan tidak ditemukan.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($riwayat as $index => $row): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td class="fw-semibold text-teal"><i class="bi bi-calendar-check me-2"></i><?= date('d M Y, H:i', strtotime($row['tanggal_pendaftaran'])) ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= esc($row['no_rm']) ?></span></td>
                                    <td class="fw-bold"><?= esc($row['nama_pasien']) ?></td>
                                    <td><?php $w = poliWarna($row['kode_poliklinik']); ?><span class="badge" style="background-color: <?= $w[0] ?>; color: <?= $w[1] ?>; border: 1px solid <?= $w[2] ?>;"><?= esc($row['nama_poliklinik']) ?></span></td>
                                    <td class="text-center">
                                        <a href="<?= base_url('pendaftaran/detail/'.$row['id']) ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">Bukti Daftar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
