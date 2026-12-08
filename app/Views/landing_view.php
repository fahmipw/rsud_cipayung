<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fahmi-Klinik | Sistem Antrean</title>

    <!-- Google Fonts - Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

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

        .btn-teal {
            background-color: var(--primary-color);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-teal:hover,
        .btn-teal:focus {
            background-color: var(--primary-hover);
            color: #fff;
        }

        .hero {
            background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%);
            color: #fff;
            border-radius: 20px;
        }

        .menu-card {
            background: #fff;
            border: 1px solid var(--card-border);
            border-radius: 16px;
            height: 100%;
            transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
        }

        .menu-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px -8px rgba(13, 148, 136, 0.25);
            border-color: var(--primary-color);
        }

        .menu-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background-color: var(--primary-light);
            color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .step-num {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: var(--primary-color);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <header class="main-header shadow-sm">
        <nav class="container py-3">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
                <a href="<?= base_url('/') ?>" class="navbar-brand-custom text-decoration-none">
                    <div class="bg-teal text-white p-2 rounded-3 d-flex align-items-center justify-content-center"
                        style="width: 38px; height: 38px; background-color: var(--primary-color);">
                        <i class="bi bi-heart-pulse"></i>
                    </div>
                    <span>Fahmi-Klinik <span class="fw-light text-muted">| Sistem Antrean</span></span>
                </a>
                <div class="d-flex align-items-center gap-2">
                    <a href="<?= base_url('layar-antrian') ?>"
                        class="btn btn-outline-secondary shadow-sm d-flex align-items-center gap-1 fw-medium px-3 py-2"
                        style="border-radius: 10px; font-size: 0.85rem;">
                        <i class="bi bi-display me-1"></i> Layar Antrian
                    </a>
                    <?php if (session()->get('isLoggedIn')): ?>
                        <a href="<?= base_url('dashboard') ?>" class="btn btn-teal shadow-sm px-3 py-2"
                            style="font-size: 0.85rem;">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard Admin
                        </a>
                    <?php else: ?>
                        <a href="<?= base_url('login') ?>" class="btn btn-teal shadow-sm px-3 py-2"
                            style="font-size: 0.85rem;">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Admin
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-5 flex-grow-1">

        <!-- Hero -->
        <div class="hero p-4 p-md-5 mb-4 shadow-sm">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="fw-bold mb-2" style="letter-spacing: -0.5px;">Sistem Antrean Fahmi-Klinik</h1>
                    <p class="mb-0 text-white-50" style="font-size: 1.05rem;">
                        Daftar di loket, terima nomor antrean, lalu pantau giliran Anda —
                        tanpa perlu akun dan tanpa login.
                    </p>
                </div>
                <div class="col-lg-4 d-none d-lg-flex justify-content-end">
                    <i class="bi bi-clipboard2-pulse" style="font-size: 5rem; opacity: 0.35;"></i>
                </div>
            </div>
        </div>

        <!-- Cek Pendaftaran -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card menu-card">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3 mb-1">
                            <div class="menu-icon"><i class="bi bi-search"></i></div>
                            <h5 class="fw-bold mb-0">Cek Pendaftaran &amp; Antrean Saya</h5>
                        </div>
                        <p class="text-muted mb-3" style="font-size: 0.9rem;">
                            Masukkan NIK (16 digit) atau Nomor Rekam Medis (mis. RM-00001) untuk melihat
                            nomor antrean, status pendaftaran, dan riwayat kunjungan Anda.
                        </p>
                        <form action="<?= base_url('pasien') ?>" method="get" class="d-flex flex-column flex-sm-row gap-2">
                            <input type="text" name="q" class="form-control" placeholder="Contoh: 3171010101900001 atau RM-00001"
                                required style="border-radius: 10px;">
                            <button type="submit" class="btn btn-teal px-4 text-nowrap">
                                <i class="bi bi-search me-1"></i> Cek Pendaftaran
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <a href="<?= base_url('pasien') ?>" class="text-decoration-none text-dark">
                    <div class="card menu-card">
                        <div class="card-body p-4">
                            <div class="menu-icon mb-3"><i class="bi bi-ticket-detailed"></i></div>
                            <h6 class="fw-bold mb-1">Cek Pendaftaran</h6>
                            <p class="text-muted mb-0" style="font-size: 0.9rem;">
                                Lihat nomor antrean, status, dan riwayat kunjungan pakai NIK / No. RM.
                            </p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="<?= base_url('layar-antrian') ?>" class="text-decoration-none text-dark">
                    <div class="card menu-card">
                        <div class="card-body p-4">
                            <div class="menu-icon mb-3"><i class="bi bi-display"></i></div>
                            <h6 class="fw-bold mb-1">Layar Antrian</h6>
                            <p class="text-muted mb-0" style="font-size: 0.9rem;">
                                Tampilan TV ruang tunggu: nomor yang sedang dipanggil per poliklinik.
                            </p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="<?= base_url('login') ?>" class="text-decoration-none text-dark">
                    <div class="card menu-card">
                        <div class="card-body p-4">
                            <div class="menu-icon mb-3"><i class="bi bi-shield-lock"></i></div>
                            <h6 class="fw-bold mb-1">Masuk Admin</h6>
                            <p class="text-muted mb-0" style="font-size: 0.9rem;">
                                Untuk petugas loket: kelola pasien, pendaftaran, dan antrian.
                            </p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Cara pakai -->
        <div class="row">
            <div class="col-12">
                <div class="card menu-card">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3"><i class="bi bi-list-ol me-1" style="color: var(--primary-color);"></i> Cara Menggunakannya</h6>
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex align-items-start gap-3">
                                <div class="step-num">1</div>
                                <div>
                                    <div class="fw-semibold">Daftar di loket pendaftaran</div>
                                    <div class="text-muted" style="font-size: 0.9rem;">Petugas mendaftarkan Anda ke poliklinik tujuan. Bawa KTP / kartu identitas untuk NIK.</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-start gap-3">
                                <div class="step-num">2</div>
                                <div>
                                    <div class="fw-semibold">Terima nomor antrean</div>
                                    <div class="text-muted" style="font-size: 0.9rem;">Nomor antrean Anda urut per poliklinik dan tercetak di bukti pendaftaran.</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-start gap-3">
                                <div class="step-num">3</div>
                                <div>
                                    <div class="fw-semibold">Pantau giliran Anda</div>
                                    <div class="text-muted" style="font-size: 0.9rem;">Lihat layar antrian di ruang tunggu, atau cek sendiri lewat form di atas — kapan pun, tanpa login.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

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
