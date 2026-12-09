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

<body class="admin-layout">
    <?= $this->include('partials/admin_sidebar') ?>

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
                        <div class="mb-3">
                            <label class="form-label text-muted small">Huruf Antrean</label>
                            <input type="text" class="form-control" name="huruf" maxlength="1" placeholder="Kosong = otomatis (A, B, C, ...)" style="text-transform: uppercase;">
                            <div class="form-text">1 huruf A-Z, unik antar poli. Nomor antrean tampil sebagai huruf + nomor, contoh: A-001.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Durasi Rata-Rata (menit/pasien)</label>
                            <input type="number" class="form-control" name="durasi_rata_rata" min="1" max="120" value="15" required>
                            <div class="form-text">Dipakai untuk estimasi waktu tunggu di tiket antrean.</div>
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
                                    <th>Huruf</th>
                                    <th>Durasi</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($polis)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">Belum ada poliklinik.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($polis as $poli): ?>
                                        <tr>
                                            <td><span class="badge bg-light text-dark border"><?= esc($poli['kode']) ?></span></td>
                                            <td class="fw-semibold"><?= esc($poli['nama']) ?></td>
                                            <td>
                                                <form action="<?= base_url('poliklinik/huruf') ?>/<?= $poli['id'] ?>" method="post" class="d-flex align-items-center gap-1">
                                                    <?= csrf_field() ?>
                                                    <input type="text" class="form-control form-control-sm text-center fw-bold" style="width: 48px; text-transform: uppercase;" name="huruf" maxlength="1" value="<?= esc($poli['huruf'] ?? '') ?>" title="Huruf antrean (1 huruf A-Z)">
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill px-2" title="Simpan huruf">Simpan</button>
                                                </form>
                                            </td>
                                            <td>
                                                <form action="<?= base_url('poliklinik/durasi') ?>/<?= $poli['id'] ?>" method="post" class="d-flex align-items-center gap-1">
                                                    <?= csrf_field() ?>
                                                    <input type="number" class="form-control form-control-sm" style="width: 70px;" name="durasi_rata_rata" min="1" max="120" value="<?= esc($poli['durasi_rata_rata'] ?? 15) ?>" title="Durasi rata-rata per pasien (menit)">
                                                    <span class="text-muted small">mnt</span>
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill px-2" title="Simpan durasi">Simpan</button>
                                                </form>
                                            </td>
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
                    <?= $this->include('partials/pager') ?>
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
