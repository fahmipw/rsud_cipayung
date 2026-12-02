<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Poliklinik | Fahmi-Klinik</title>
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

        .main-header {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        .custom-card {
            background: #ffffff;
            border-radius: 16px;
            border: none;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
        }

        .btn-teal {
            background-color: var(--primary-color);
            color: white;
            border-radius: 10px;
        }

        .btn-teal:hover {
            background-color: var(--primary-hover);
            color: white;
        }
    </style>
</head>

<body>
    <header class="main-header shadow-sm sticky-top">
        <nav class="navbar navbar-expand-lg container py-2">
            <a href="<?= base_url('pendaftaran') ?>"
                class="navbar-brand text-decoration-none fw-bold fs-5 text-teal d-flex align-items-center gap-2"
                style="color: var(--primary-color);">
                <i class="bi bi-heart-pulse bg-teal text-white p-2 rounded"></i> Fahmi-Klinik | Poliklinik
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                aria-controls="navbarMenu" aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMenu">
                <div class="navbar-nav ms-auto gap-1 py-2 py-lg-0">
                    <a href="<?= base_url('pendaftaran') ?>" class="btn btn-outline-secondary border-0 text-start"><i
                            class="bi bi-person-plus"></i> Pendaftaran</a>
                    <a href="<?= base_url('pendaftaran/laporan') ?>" class="btn btn-outline-secondary border-0 text-start"><i
                            class="bi bi-bar-chart"></i> Lap. Poli</a>
                    <a href="<?= base_url('pendaftaran/laporan-pasien') ?>" class="btn btn-outline-secondary border-0 text-start"><i
                            class="bi bi-people"></i> Lap. Pasien</a>
                    <a href="<?= base_url('pendaftaran/riwayat') ?>" class="btn btn-outline-secondary border-0 text-start"><i
                            class="bi bi-clock-history"></i> Riwayat</a>
                    <a href="<?= base_url('poliklinik') ?>" class="btn btn-outline-secondary border-0 active text-start"><i
                            class="bi bi-building"></i> Poliklinik</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-5">
        <div class="row g-4">
            <!-- Form tambah poli -->
            <div class="col-lg-4">
                <div class="custom-card p-4">
                    <h5 class="fw-bold mb-2"><i class="bi bi-plus-circle text-teal"></i> Tambah Poliklinik</h5>
                    <p class="text-muted small">Poli yang ditambahkan langsung muncul di form pendaftaran, filter, dan ringkasan antrian. Tidak perlu ubah kode lagi.</p>
                    <form action="<?= base_url('poliklinik/store') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Kode Poli *</label>
                            <input type="text" class="form-control" name="kode" placeholder="Contoh: POL-004" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Nama Poliklinik *</label>
                            <input type="text" class="form-control" name="nama" placeholder="Contoh: Poli Kulit" required>
                        </div>
                        <button type="submit" class="btn btn-teal w-100 py-2 fw-semibold shadow-sm">Tambah
                            Poliklinik</button>
                    </form>
                </div>
            </div>

            <!-- Daftar poli -->
            <div class="col-lg-8">
                <div class="custom-card p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-building text-teal"></i> Daftar Poliklinik</h5>
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
                    <?php endif; ?>
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
                    <?php endif; ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Poliklinik</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($polis)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">Belum ada poliklinik.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($polis as $poli): ?>
                                        <tr>
                                            <td><span class="badge bg-light text-dark border"><?= esc($poli['kode']) ?></span></td>
                                            <td class="fw-semibold"><?= esc($poli['nama']) ?></td>
                                            <td>
                                                <?php if ($poli['aktif']): ?>
                                                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2" style="background-color: #d1fae5; color: #065f46;">Aktif</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2" style="background-color: #e2e8f0; color: #475569;">Nonaktif</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <form action="<?= base_url('poliklinik/toggle') ?>/<?= $poli['id'] ?>" method="post" class="d-inline">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                                        <?= $poli['aktif'] ? 'Nonaktifkan' : 'Aktifkan' ?>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <p class="text-muted small mb-0">Poli yang dinonaktifkan tidak muncul di form pendaftaran, tapi data pendaftaran lamanya tetap tersimpan.</p>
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
