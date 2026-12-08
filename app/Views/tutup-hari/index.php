<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tutup Hari | Fahmi-Klinik</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

        .btn-teal {
            background-color: var(--primary-color);
            color: white;
            border-radius: 10px;
        }

        .btn-teal:hover {
            background-color: var(--primary-hover);
            color: white;
        }

        .text-teal {
            color: var(--primary-color);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1;
        }
    </style>
</head>

<body class="admin-layout">
    <?= $this->include('partials/admin_sidebar') ?>

    <main class="container my-5">
        <!-- Header + tombol tutup -->
        <div class="custom-card p-4 mb-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h5 class="fw-bold mb-1"><i class="bi bi-power text-teal"></i> Penutupan Operasional Harian</h5>
                    <p class="text-muted small mb-0">Semua antrean hari ini yang masih menggantung (menunggu, dipanggil, diperiksa, terlewat) akan dibatalkan, lalu ringkasannya disimpan ke arsip harian. Satu hari hanya bisa ditutup sekali.</p>
                </div>
                <?php if ($sudahDitutup): ?>
                    <button type="button" class="btn btn-outline-secondary rounded-3 px-4 py-2 fw-semibold" disabled>
                        <i class="bi bi-check-circle"></i> Hari Ini Sudah Ditutup
                    </button>
                <?php else: ?>
                    <button type="button" class="btn btn-danger rounded-3 px-4 py-2 fw-semibold text-nowrap" id="btnTutupHari">
                        <i class="bi bi-power"></i> Tutup Hari
                    </button>
                <?php endif; ?>
            </div>
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success mt-3 mb-0"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger mt-3 mb-0"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>
        </div>

        <!-- Ringkasan hari ini -->
        <div class="row g-3 mb-4">
            <?php
            $kartu = [
                ['label' => 'Total Pendaftaran Hari Ini', 'angka' => $jumlah['total'], 'ikon' => 'bi-people', 'warna' => '#f0fdfa', 'teks' => '#0f766e'],
                ['label' => 'Menunggu', 'angka' => $jumlah['menunggu'], 'ikon' => 'bi-hourglass-split', 'warna' => '#fef3c7', 'teks' => '#92400e'],
                ['label' => 'Dipanggil', 'angka' => $jumlah['dipanggil'], 'ikon' => 'bi-megaphone', 'warna' => '#dbeafe', 'teks' => '#1e40af'],
                ['label' => 'Diperiksa', 'angka' => $jumlah['diperiksa'], 'ikon' => 'bi-stethoscope', 'warna' => '#ede9fe', 'teks' => '#5b21b6'],
                ['label' => 'Terlewat', 'angka' => $jumlah['terlewat'], 'ikon' => 'bi-exclamation-triangle', 'warna' => '#ffe4e6', 'teks' => '#9f1239'],
                ['label' => 'Selesai', 'angka' => $jumlah['selesai'], 'ikon' => 'bi-check-circle', 'warna' => '#d1fae5', 'teks' => '#065f46'],
                ['label' => 'Batal', 'angka' => $jumlah['batal'], 'ikon' => 'bi-x-circle', 'warna' => '#e2e8f0', 'teks' => '#475569'],
            ];
            ?>
            <?php foreach ($kartu as $k): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="custom-card p-3 h-100">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background-color: <?= $k['warna'] ?>; color: <?= $k['teks'] ?>;">
                                <i class="bi <?= $k['ikon'] ?>"></i>
                            </span>
                            <div>
                                <div class="stat-number" style="color: <?= $k['teks'] ?>;"><?= $k['angka'] ?></div>
                                <div class="text-muted small"><?= $k['label'] ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="custom-card p-3 h-100 d-flex align-items-center">
                    <div>
                        <div class="text-muted small">Tanggal</div>
                        <div class="fw-bold"><?= date('d F Y', strtotime($tanggal)) ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Arsip penutupan sebelumnya -->
        <div class="custom-card p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-archive text-teal"></i> Riwayat Penutupan Operasional</h5>
            <?php if (empty($arsip)): ?>
                <p class="text-muted mb-0">Belum ada arsip penutupan harian.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Total Pendaftaran</th>
                                <th>Selesai</th>
                                <th>Dibatalkan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($arsip as $a): ?>
                                <tr>
                                    <td class="fw-semibold"><?= date('d F Y', strtotime($a['tanggal'])) ?></td>
                                    <td><?= $a['total_pendaftaran'] ?> pasien</td>
                                    <td><?= $a['selesai'] ?></td>
                                    <td><?= $a['dibatalkan'] ?></td>
                                    <td><span class="badge rounded-pill px-3 py-2" style="background-color: #d1fae5; color: #065f46;">Tersimpan</span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Form tutup (disubmit setelah konfirmasi SweetAlert) -->
        <form id="formTutupHari" action="<?= base_url('tutup-hari') ?>" method="post" class="d-none">
            <?= csrf_field() ?>
        </form>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        if (typeof Swal === 'undefined') {
            window.Swal = { fire: (o) => { const t = (typeof o === 'object' && o) ? (o.title || o.text || '') : o; if (t) alert(t); return Promise.resolve({ isConfirmed: true }); } };
        }

        var btnTutup = document.getElementById('btnTutupHari');
        if (btnTutup) {
            btnTutup.addEventListener('click', function () {
                Swal.fire({
                    title: 'Tutup operasional hari ini?',
                    html: 'Semua antrean yang masih menggantung akan <strong>dibatalkan</strong> dan ringkasan hari ini disimpan ke arsip. Tindakan ini tidak bisa dibatalkan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Tutup Hari',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc2626'
                }).then((r) => {
                    if (r.isConfirmed) {
                        document.getElementById('formTutupHari').submit();
                    }
                });
            });
        }
    </script>
</body>

</html>
