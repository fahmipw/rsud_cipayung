<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Pasien | Fahmi-Klinik</title>

    <!-- Google Fonts - Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary-color: #0d9488;
            --primary-hover: #0f766e;
            --primary-light: #f0fdfa;
            --bg-base: #f8fafc;
            --card-border: #e2e8f0;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-base);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Glassmorphism Header */
        .navbar-brand-custom {
            font-weight: 700;
            color: var(--primary-color);
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .main-header {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        /* Medical Digital Card */
        .medical-card {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            border-radius: 20px;
            color: white;
            padding: 30px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 15px 30px -5px rgba(15, 23, 42, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .medical-card::before {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            border-radius: 50%;
            background: rgba(13, 148, 136, 0.15);
            top: -50px;
            right: -50px;
            filter: blur(40px);
            z-index: 1;
        }

        .medical-card-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 2;
            position: relative;
        }

        .medical-card-body {
            margin-top: 35px;
            z-index: 2;
            position: relative;
        }

        .medical-card-title {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #94a3b8;
            margin-bottom: 2px;
        }

        .medical-card-value {
            font-size: 1.35rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #ffffff;
            margin-bottom: 15px;
        }

        .medical-card-footer {
            margin-top: 25px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            z-index: 2;
            position: relative;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 15px;
        }

        .chip-icon {
            width: 40px;
            height: 30px;
            background: linear-gradient(135deg, #eab308 0%, #ca8a04 100%);
            border-radius: 6px;
            margin-bottom: 15px;
            opacity: 0.85;
        }

        /* Custom Cards */
        .custom-card {
            background: #ffffff;
            border: 1px solid var(--card-border);
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.02);
            transition: all 0.3s ease;
        }

        .custom-card:hover {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.04);
        }

        .card-header-custom {
            background-color: transparent;
            border-bottom: 1px solid var(--card-border);
            padding: 20px 24px;
        }

        .card-title-custom {
            font-weight: 600;
            font-size: 1.25rem;
            color: var(--text-main);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Table Styling */
        .table-responsive-custom {
            border-radius: 12px;
            overflow-x: auto;
            border: 1px solid var(--card-border);
        }

        .table-custom {
            margin: 0;
        }

        .table-custom th {
            background-color: var(--primary-light);
            color: var(--primary-hover);
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 20px;
            border: none;
        }

        .table-custom td {
            padding: 14px 20px;
            font-size: 0.95rem;
            vertical-align: middle;
            border-top: 1px solid var(--card-border);
            color: var(--text-main);
        }

        .table-custom tr:hover td {
            background-color: rgba(240, 253, 250, 0.4);
        }

        .badge-rm {
            background-color: #e0f2fe;
            color: #0369a1;
            font-weight: 600;
            font-size: 0.8rem;
            padding: 5px 10px;
            border-radius: 6px;
        }

        .badge-nik {
            background-color: #f1f5f9;
            color: #475569;
            font-weight: 500;
            font-size: 0.8rem;
            padding: 5px 10px;
            border-radius: 6px;
        }

        /* Buttons & Badges */
        .btn-teal {
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-teal:hover {
            background-color: var(--primary-hover);
            color: white;
        }

        /* Empty State */
        .empty-state {
            padding: 50px 20px;
            text-align: center;
        }

        .empty-state-icon {
            font-size: 4rem;
            color: #cbd5e1;
            margin-bottom: 16px;
        }

        .empty-state-title {
            font-weight: 600;
            color: var(--text-main);
            font-size: 1.15rem;
            margin-bottom: 6px;
        }

        .empty-state-desc {
            color: var(--text-muted);
            font-size: 0.9rem;
            max-width: 320px;
            margin: 0 auto;
        }

        /* Premium Responsive Styles Tweak */
        @media (max-width: 576px) {
            .navbar-brand-custom span {
                font-size: 1.1rem;
            }

            .medical-card {
                padding: 20px !important;
            }

            .medical-card-value {
                font-size: 1.1rem !important;
            }

            .table-custom th,
            .table-custom td {
                padding: 10px 12px !important;
                font-size: 0.85rem !important;
            }
        }
    </style>
</head>

<body>

    <!-- Main Navigation Bar -->
    <header class="main-header shadow-sm">
        <nav class="container py-3">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
                <a href="#" class="navbar-brand-custom text-decoration-none">
                    <div class="bg-teal text-white p-2 rounded-3 d-flex align-items-center justify-content-center"
                        style="width: 38px; height: 38px; background-color: var(--primary-color);">
                        <i class="bi bi-heart-pulse"></i>
                    </div>
                    <span>Fahmi-Klinik <span class="fw-light text-muted">| Portal Pasien</span></span>
                </a>
                <div class="d-flex align-items-center gap-2">
                    <?php if ($pasien): ?>
                        <span
                            class="badge bg-teal-subtle text-teal rounded-pill px-3 py-2 text-uppercase fs-7 fw-semibold border border-teal-subtle"
                            style="background-color: var(--primary-light); color: var(--primary-color);">
                            <i class="bi bi-person-circle me-1"></i> <?= esc($pasien['nama_pasien']) ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content Container -->
    <main class="container my-5 flex-grow-1">
        <!-- Pencarian pasien: NIK 16 digit saja — tanpa akun, tanpa login -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card custom-card">
                    <div class="card-body p-4">
                        <h5 class="card-title-custom mb-1">
                            <i class="bi bi-search text-teal" style="color: var(--primary-color);"></i>
                            Cek Antrean &amp; Riwayat Saya
                        </h5>
                        <p class="text-muted mb-3" style="font-size: 0.9rem;">Masukkan NIK Anda (16 digit angka) untuk melihat nomor antrean, status pendaftaran, dan riwayat kunjungan Anda. Tidak perlu akun atau kata sandi.</p>
                        <form action="<?= base_url('pasien') ?>" method="get" class="d-flex flex-column flex-sm-row gap-2">
                            <input type="text" name="q" class="form-control" placeholder="Contoh: 3171010101900001"
                                value="<?= esc($q) ?>" required inputmode="numeric" maxlength="16" pattern="[0-9]{16}"
                                title="Masukkan NIK 16 digit angka" style="border-radius: 10px;">
                            <button type="submit" class="btn btn-teal px-4 text-nowrap">
                                <i class="bi bi-search me-1"></i> Cek Data Saya
                            </button>
                        </form>
                        <?php if ($nik_tidak_valid): ?>
                            <div class="alert alert-warning mt-3 mb-0" role="alert">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                Masukkan NIK 16 digit angka (contoh: 3171010101900001).
                            </div>
                        <?php endif; ?>
                        <?php if ($tidak_ditemukan): ?>
                            <div class="alert alert-warning mt-3 mb-0" role="alert">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                Data untuk NIK <strong><?= esc($q) ?></strong> tidak ditemukan. Periksa kembali NIK Anda, atau tanyakan ke petugas loket.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($pasien): ?>
        <!-- Welcome Alert Message -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="p-4 rounded-4 shadow-sm border-0 d-flex justify-content-between align-items-center"
                    style="background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%); color: white;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px;">
                            <i class="bi bi-heart-pulse-fill fs-1"></i>
                        </div>
                        <div>
                            <h4 class="mb-1 fw-bold">Selamat Datang, <?= esc($pasien['nama_pasien']) ?>!</h4>
                            <p class="mb-0 text-white-50" style="font-size: 0.9rem;">Pantau nomor antrean, rekam medis,
                                dan riwayat kunjungan Anda di Portal Pasien Fahmi-Klinik.</p>
                        </div>
                    </div>
                    <div class="d-none d-md-block">
                        <span class="badge px-3 py-2 rounded-pill border border-white border-opacity-50"
                            style="font-size: 0.85rem; color: #ffffff; background: transparent;">
                            <i class="bi bi-calendar3 me-1"></i> <?= date('d M Y') ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">

            <!-- Left Side: Digital Medical Card & Account Detail -->
            <div class="col-lg-5">
                <!-- Digital Card -->
                <div class="medical-card mb-4 shadow-lg">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="medical-card-logo">
                            <i class="bi bi-heart-pulse fs-3 text-teal" style="color: var(--primary-color);"></i>
                            <div>
                                <h6 class="mb-0 fw-bold" style="font-size: 0.9rem; letter-spacing: 0.5px;">FAHMI-KLINIK
                                </h6>
                            </div>
                        </div>
                        <i class="bi bi-nfc fs-3 text-white-50"></i>
                    </div>

                    <div class="medical-card-body">
                        <div class="chip-icon"></div>

                        <div class="medical-card-title">Nomor Rekam Medis (RM)</div>
                        <div class="medical-card-value text-monospace"><?= esc($pasien['no_rm']) ?></div>

                        <div class="medical-card-title">Nama Lengkap</div>
                        <div class="medical-card-value" style="font-size: 1.15rem;"><?= esc($pasien['nama_pasien']) ?>
                        </div>
                    </div>

                    <div class="medical-card-footer">
                        <div>
                            <div class="medical-card-title">Nomor NIK</div>
                            <div style="font-size: 0.85rem; font-weight: 500; letter-spacing: 0.5px;">
                                <?= esc($pasien['nik']) ?>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Account & Profile Detail -->
                <div class="card custom-card">
                    <div class="card-header-custom">
                        <h5 class="card-title-custom">
                            <i class="bi bi-person-gear text-teal" style="color: var(--primary-color);"></i>
                            <span>Informasi Pasien</span>
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3 border-bottom pb-2">
                            <small class="text-muted d-block" style="font-size: 0.75rem;">Nama Lengkap</small>
                            <span class="fw-semibold text-dark"><?= esc($pasien['nama_pasien']) ?></span>
                        </div>
                        <div class="mb-3 border-bottom pb-2">
                            <small class="text-muted d-block" style="font-size: 0.75rem;">Nomor Rekam Medis (RM)</small>
                            <span class="fw-semibold text-dark"><?= esc($pasien['no_rm']) ?></span>
                        </div>
                        <div class="mb-3 border-bottom pb-2">
                            <small class="text-muted d-block" style="font-size: 0.75rem;">NIK</small>
                            <span class="fw-semibold text-dark"><?= esc($pasien['nik']) ?></span>
                        </div>
                        <div class="mb-3 border-bottom pb-2">
                            <small class="text-muted d-block" style="font-size: 0.75rem;">Tanggal Lahir</small>
                            <span class="fw-semibold text-dark"><?= !empty($profil['tanggal_lahir']) ? date('d-m-Y', strtotime($profil['tanggal_lahir'])) : '-' ?></span>
                        </div>
                        <div class="mb-3 border-bottom pb-2">
                            <small class="text-muted d-block" style="font-size: 0.75rem;">Jenis Kelamin</small>
                            <span class="fw-semibold text-dark"><?= !empty($profil['jenis_kelamin']) ? esc(ucfirst($profil['jenis_kelamin'])) : '-' ?></span>
                        </div>
                        <div class="mb-3 border-bottom pb-2">
                            <small class="text-muted d-block" style="font-size: 0.75rem;">Alamat</small>
                            <span class="fw-semibold text-dark"><?= !empty($profil['alamat']) ? esc($profil['alamat']) : '-' ?></span>
                        </div>
                        <?php if (!empty($profil['no_hp'])): ?>
                            <div class="mb-3 border-bottom pb-2">
                                <small class="text-muted d-block" style="font-size: 0.75rem;">No. HP</small>
                                <span class="fw-semibold text-dark"><?= esc($profil['no_hp']) ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($profil['alergi'])): ?>
                            <div class="mb-3 border-bottom pb-2">
                                <small class="text-muted d-block" style="font-size: 0.75rem;">Alergi</small>
                                <span class="fw-semibold text-danger"><?= esc($profil['alergi']) ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="mb-3 border-bottom pb-2">
                            <small class="text-muted d-block" style="font-size: 0.75rem;">Kunjungan Terakhir</small>
                            <span class="fw-semibold text-dark">
                                <?= !empty($kunjunganTerakhir ?? null) ? date('d-m-Y', strtotime($kunjunganTerakhir)) : '-' ?>
                            </span>
                        </div>
                        <div>
                            <small class="text-muted d-block" style="font-size: 0.75rem;">Total Rekam Kunjungan</small>
                            <span class="badge bg-teal-subtle text-teal rounded-pill px-3 py-1 fw-bold mt-1"
                                style="background-color: var(--primary-light); color: var(--primary-color);">
                                <?= (int) ($total ?? count($visits)) ?> Kali Kunjungan
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Visit History -->
            <div class="col-lg-7">
                <div class="card custom-card">
                    <div class="card-header-custom d-flex justify-content-between align-items-center">
                        <h5 class="card-title-custom">
                            <i class="bi bi-calendar-check text-teal" style="color: var(--primary-color);"></i>
                            Riwayat Kunjungan Berobat
                        </h5>
                        <span class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill"
                            style="font-size: 0.8rem;">
                            Terurut Terbaru
                        </span>
                    </div>

                    <div class="card-body p-4">
                        <!-- Filter riwayat kunjungan per bulan -->
                        <form action="<?= base_url('pasien') ?>" method="get" class="d-flex flex-column flex-sm-row gap-2 mb-3">
                            <input type="hidden" name="q" value="<?= esc($q) ?>">
                            <input type="month" name="bulan" class="form-control" value="<?= esc($bulan) ?>"
                                style="border-radius: 10px; max-width: 220px;">
                            <button type="submit" class="btn btn-teal px-3 text-nowrap">
                                <i class="bi bi-funnel me-1"></i> Filter
                            </button>
                            <?php if ($bulan !== ''): ?>
                                <a href="<?= base_url('pasien?q=' . urlencode($q)) ?>" class="btn btn-outline-secondary px-3 text-nowrap" style="border-radius: 10px;">Tampilkan Semua</a>
                            <?php endif; ?>
                        </form>
                        <?php if ($bulan !== '' && !empty($visits)): ?>
                            <p class="text-muted small mb-3">Menampilkan <?= (int) ($total ?? count($visits)) ?> kunjungan pada bulan <?= date('F Y', strtotime($bulan . '-01')) ?>.</p>
                        <?php endif; ?>
                        <?php if (empty($visits)): ?>
                            <!-- Empty State -->
                            <div class="empty-state">
                                <i class="bi bi-calendar-x empty-state-icon"></i>
                                <h6 class="empty-state-title">Belum Ada Riwayat Kunjungan</h6>
                                <p class="empty-state-desc"><?php if ($bulan !== ''): ?>Tidak ada kunjungan pada bulan yang dipilih. Coba bulan lain atau tampilkan semua riwayat.<?php else: ?>Sistem tidak mendeteksi riwayat kunjungan berobat atas nama NIK Anda. Silakan melakukan registrasi kunjungan di loket klinik.<?php endif; ?></p>
                            </div>
                        <?php else: ?>
                            <!-- Data Table -->
                            <div class="table-responsive table-responsive-custom">
                                <table class="table table-custom w-100">
                                    <thead>
                                        <tr>
                                            <th style="width: 10%">No</th>
                                            <th style="width: 45%">Tanggal Kunjungan</th>
                                            <th style="width: 25%">Nomor RM</th>
                                            <th style="width: 20%; text-align: center;">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($visits as $index => $visit): ?>
                                            <tr>
                                                <td><?= (($page ?? 1) - 1) * 10 + $index + 1 ?></td>
                                                <td class="fw-semibold text-teal-hover">
                                                    <i class="bi bi-calendar-event me-2 text-muted"></i>
                                                    <?= date('d-m-Y', strtotime($visit['tgl_kunjungan'])) ?>
                                                </td>
                                                <td><span class="badge-rm"><?= esc($visit['no_rm']) ?></span></td>
                                                <td style="text-align: center;">
                                                    <span
                                                        class="badge bg-success-subtle text-success rounded-pill px-3 py-1 fw-medium"
                                                        style="background-color: #ecfdf5; color: #059669; font-size: 0.78rem;">
                                                        Selesai
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <?= $this->include('partials/pager') ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Pendaftaran & Antrian Saya -->
                <div class="card custom-card mt-4">
                    <div class="card-header-custom d-flex justify-content-between align-items-center">
                        <h5 class="card-title-custom">
                            <i class="bi bi-ticket-detailed text-teal" style="color: var(--primary-color);"></i>
                            Pendaftaran &amp; Antrian Saya
                        </h5>
                        <span class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill"
                            style="font-size: 0.8rem;">
                            Terbaru Dulu
                        </span>
                    </div>
                    <div class="card-body p-4">
                        <?php if (empty($pendaftaran)): ?>
                            <div class="empty-state">
                                <i class="bi bi-ticket-detailed empty-state-icon"></i>
                                <h6 class="empty-state-title">Belum Ada Pendaftaran</h6>
                                <p class="empty-state-desc">Anda belum terdaftar di poliklinik mana pun. Silakan datang ke loket pendaftaran Fahmi-Klinik.</p>
                            </div>
                        <?php else: ?>
                            <?php
                            $statusWarna = [
                                'menunggu' => ['bg' => '#fef3c7', 'fg' => '#92400e', 'label' => 'Menunggu'],
                                'dipanggil' => ['bg' => '#dbeafe', 'fg' => '#1e40af', 'label' => 'Dipanggil'],
                                'diperiksa' => ['bg' => '#ede9fe', 'fg' => '#5b21b6', 'label' => 'Diperiksa'],
                                'terlewat' => ['bg' => '#ffe4e6', 'fg' => '#9f1239', 'label' => 'Terlewat'],
                                'selesai'  => ['bg' => '#d1fae5', 'fg' => '#065f46', 'label' => 'Selesai'],
                                'batal'    => ['bg' => '#e2e8f0', 'fg' => '#475569', 'label' => 'Batal'],
                            ];
                            ?>
                            <?php foreach ($pendaftaran as $daftar): ?>
                                <?php $st = $statusWarna[$daftar['status']] ?? $statusWarna['menunggu']; ?>
                                <div class="border rounded-4 p-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-start gap-3">
                                        <div>
                                            <div class="fw-bold" style="font-size: 1.05rem;"><?= esc($daftar['nama_poliklinik']) ?></div>
                                            <div class="text-muted small">
                                                <i class="bi bi-calendar-event me-1"></i><?= date('d-m-Y H:i', strtotime($daftar['tanggal_pendaftaran'])) ?>
                                                <span class="ms-2"><i class="bi bi-hash me-1"></i><?= esc($daftar['no_pendaftaran']) ?></span>
                                            </div>
                                            <?php if (!empty($daftar['catatan_pemeriksaan'])): ?>
                                                <div class="small mt-2 p-2 rounded-3" style="background-color: #f0fdfa;">
                                                    <i class="bi bi-clipboard2-pulse me-1"></i><strong>Catatan pemeriksaan:</strong>
                                                    <?= nl2br(esc($daftar['catatan_pemeriksaan'])) ?>
                                                    <?php if (!empty($daftar['dokter_pemeriksa'])): ?>
                                                        <div class="text-muted mt-1"><i class="bi bi-person-badge me-1"></i>Diperiksa oleh: <?= esc($daftar['dokter_pemeriksa']) ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                            <?php if (!empty($daftar['diagnosis'])): ?>
                                                <div class="small mt-2"><i class="bi bi-clipboard2-pulse me-1"></i><strong>Diagnosa:</strong> <?= esc($daftar['diagnosis']) ?></div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="text-end flex-shrink-0">
                                            <div class="small text-muted">Nomor Antrian</div>
                                            <div class="fw-bold" style="font-size: 1.6rem; color: var(--primary-color); line-height: 1;">
                                                <?= esc($daftar['nomor_tampil'] ?? '—') ?>
                                            </div>
                                            <span class="badge rounded-pill px-3 py-1 fw-medium mt-1"
                                                style="background-color: <?= $st['bg'] ?>; color: <?= $st['fg'] ?>; font-size: 0.78rem;">
                                                <?= $st['label'] ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Riwayat Pemeriksaan Saya -->
                <div class="card custom-card mt-4">
                    <div class="card-header-custom d-flex justify-content-between align-items-center">
                        <h5 class="card-title-custom">
                            <i class="bi bi-clipboard2-pulse text-teal" style="color: var(--primary-color);"></i>
                            Riwayat Pemeriksaan Saya
                        </h5>
                        <span class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill"
                            style="font-size: 0.8rem;">
                            Selesai
                        </span>
                    </div>
                    <div class="card-body p-4">
                        <?php if (empty($riwayat_pemeriksaan)): ?>
                            <div class="empty-state">
                                <i class="bi bi-clipboard2-pulse empty-state-icon"></i>
                                <h6 class="empty-state-title">Belum Ada Pemeriksaan Selesai</h6>
                                <p class="empty-state-desc">Setelah pemeriksaan Anda selesai, diagnosa dan tindakan dari petugas akan tampil di sini.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($riwayat_pemeriksaan as $periksa): ?>
                                <div class="border rounded-4 p-3 mb-3">
                                    <div class="fw-bold" style="font-size: 1.05rem;"><?= esc($periksa['nama_poliklinik']) ?></div>
                                    <div class="text-muted small">
                                        <i class="bi bi-calendar-event me-1"></i><?= date('d-m-Y H:i', strtotime($periksa['tanggal_pendaftaran'])) ?>
                                        <span class="ms-2"><i class="bi bi-hash me-1"></i><?= esc($periksa['no_pendaftaran']) ?></span>
                                    </div>
                                    <div class="small mt-2 p-2 rounded-3" style="background-color: #f0fdfa;">
                                        <i class="bi bi-clipboard2-pulse me-1"></i><strong>Catatan pemeriksaan:</strong>
                                        <?= nl2br(esc($periksa['catatan_pemeriksaan'])) ?>
                                        <?php if (!empty($periksa['dokter_pemeriksa'])): ?>
                                            <div class="text-muted mt-1"><i class="bi bi-person-badge me-1"></i>Diperiksa oleh: <?= esc($periksa['dokter_pemeriksa']) ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (!empty($periksa['diagnosis'])): ?>
                                        <div class="small mt-2"><i class="bi bi-clipboard2-pulse me-1"></i><strong>Diagnosa:</strong> <?= esc($periksa['diagnosis']) ?></div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                            <?php
                            // Pager kedua memakai parameter ?page_pemeriksaan=
                            // (bukan ?page=) supaya tidak mengganggu pager
                            // riwayat kunjungan. $options di include() hanya
                            // untuk cache, jadi parameter ini dikirim lewat
                            // setData() — partial membacanya dari data view.
                            $this->setData(['pageParam' => 'page_pemeriksaan']);
                            ?>
                            <?= $this->include('partials/pager') ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
        <?php endif; ?>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-top py-4 text-center mt-auto">
        <div class="container text-muted fs-8">
            &copy; 2026 Fahmi-Klinik. Semua Hak Dilindungi.
        </div>
    </footer>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>