<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Saya | Fahmi-Klinik</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0d9488;
            --primary-hover: #0f766e;
            --bg-base: #f8fafc;
            --text-main: #1e293b;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-base);
            color: var(--text-main);
        }

        .custom-card {
            background: #ffffff;
            border-radius: 16px;
            border: none;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
        }

        .text-teal {
            color: var(--primary-color);
        }
    </style>
</head>

<body>
    <?= $this->include('partials/dokter_nav') ?>

    <main class="container my-5">
        <div class="custom-card p-4">
            <h5 class="fw-bold mb-1"><i class="bi bi-clock-history text-teal"></i> Riwayat Saya</h5>
            <p class="text-muted small mb-4">Pemeriksaan yang Anda lakukan (<?= esc($dokter['nama_dokter']) ?>), terbaru dulu.</p>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>

            <?php if (empty($rows)): ?>
                <p class="text-muted text-center py-4 mb-0">Belum ada pemeriksaan yang Anda lakukan.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Nama Pasien</th>
                                <th>No. RM</th>
                                <th>Poliklinik</th>
                                <th>Diagnosis</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $r): ?>
                                <tr>
                                    <td class="text-nowrap"><?= $r['tanggal_pendaftaran'] ? date('d M Y, H:i', strtotime($r['tanggal_pendaftaran'])) : '-' ?> WIB</td>
                                    <td class="fw-semibold"><?= esc($r['nama_pasien'] ?? '-') ?></td>
                                    <td><?= esc($r['no_rm'] ?? '-') ?></td>
                                    <td><?= esc($r['nama_poliklinik'] ?? '-') ?></td>
                                    <td><?= esc($r['soap_a'] ?? '-') ?></td>
                                    <td>
                                        <?php if (!empty($r['soap_p'])): ?>
                                            <a href="<?= base_url('dokter/ruang/resep/' . (int) $r['id']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                                <i class="bi bi-printer"></i> Resep
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
            <?= $this->include('partials/pager') ?>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
