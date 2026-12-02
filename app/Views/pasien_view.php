<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fahmi-RS | Sistem Pendaftaran Pasien</title>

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
    <!-- Chart.js (grafik kunjungan dashboard) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>

    <!-- Custom Modern Style -->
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

        /* Custom Cards */
        .custom-card {
            background: #ffffff;
            border: 1px solid var(--card-border);
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.02), 0 8px 10px -6px rgba(0, 0, 0, 0.02);
            transition: all 0.3s ease;
        }

        .custom-card:hover {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.04), 0 10px 10px -5px rgba(0, 0, 0, 0.03);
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

        /* Forms */
        .form-label {
            font-weight: 500;
            font-size: 0.9rem;
            color: var(--text-main);
            margin-bottom: 6px;
        }

        .form-control-custom {
            border: 1.5px solid var(--card-border);
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.95rem;
            color: var(--text-main);
            transition: all 0.2s ease;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(13, 148, 136, 0.12);
        }

        .is-invalid {
            border-color: #ef4444 !important;
        }

        .is-invalid:focus {
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.12) !important;
        }

        /* Interactive Search */
        .search-container {
            position: relative;
        }

        .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 1.1rem;
        }

        .search-input {
            padding-left: 42px;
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
            padding: 14px 12px;
            border: none;
        }

        .table-custom td {
            padding: 14px 12px;
            font-size: 0.95rem;
            vertical-align: middle;
            border-top: 1px solid var(--card-border);
            color: var(--text-main);
        }

        .table-custom tr:hover td {
            background-color: rgba(240, 253, 250, 0.4);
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
            transform: translateY(-1px);
        }

        .btn-teal:active {
            transform: translateY(0);
        }

        .btn-action {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border: none;
            transition: all 0.2s ease;
        }

        .btn-action-edit {
            background-color: #fef3c7;
            color: #d97706;
        }

        .btn-action-edit:hover {
            background-color: #fde68a;
            color: #b45309;
            transform: scale(1.05);
        }

        .btn-action-delete {
            background-color: #fee2e2;
            color: #dc2626;
        }

        .btn-action-delete:hover {
            background-color: #fecaca;
            color: #b91c1c;
            transform: scale(1.05);
        }

        .btn-action-riwayat {
            background-color: #f0fdfa;
            color: #0d9488;
            text-decoration: none;
        }

        .btn-action-riwayat:hover {
            background-color: #ccfbf1;
            color: #0f766e;
            transform: scale(1.05);
        }

        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }

        .stat-card .stat-number {
            font-size: 1.6rem;
            font-weight: 700;
            line-height: 1.1;
        }

        .stat-card .stat-label {
            font-size: 0.82rem;
            color: var(--text-muted);
        }

        .badge-rm {
            background-color: #e0f2fe;
            color: #0369a1;
            font-weight: 600;
            font-size: 0.8rem;
            padding: 5px 10px;
            border-radius: 6px;
            white-space: nowrap;
        }

        .badge-nik {
            background-color: #f1f5f9;
            color: #475569;
            font-weight: 500;
            font-size: 0.8rem;
            padding: 5px 10px;
            border-radius: 6px;
            white-space: nowrap;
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

        /* Dynamic Edit Mode Indicator */
        .form-edit-active {
            border: 2px solid #eab308;
            box-shadow: 0 10px 25px -5px rgba(234, 179, 8, 0.05);
        }

        .form-edit-active .card-header-custom {
            background-color: rgba(254, 243, 199, 0.3);
            border-bottom: 1px solid rgba(253, 230, 138, 0.8);
        }

        /* Spinners / Skeletons */
        .loader-overlay {
            display: none;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .shimmer {
            background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
            background-size: 200% 100%;
            animation: loading-shimmer 1.5s infinite;
        }

        @keyframes loading-shimmer {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
        }

        /* Premium Responsive Styles Tweak */
        @media (max-width: 576px) {
            .navbar-brand-custom span {
                font-size: 1.1rem;
            }

            .custom-card {
                border-radius: 12px !important;
            }

            .card-body {
                padding: 16px !important;
            }

            .card-header-custom {
                padding: 16px !important;
            }

            .table-custom th,
            .table-custom td {
                padding: 10px 12px !important;
                font-size: 0.85rem !important;
            }

            .badge-rm,
            .badge-nik {
                font-size: 0.7rem !important;
                padding: 3px 6px !important;
            }

            main {
                margin-top: 20px !important;
                margin-bottom: 20px !important;
            }
        }
    </style>
</head>

<body>

    <!-- Main Navigation Bar -->
    <header class="main-header shadow-sm sticky-top">
        <nav class="navbar navbar-expand-lg container py-2">
            <a href="#" class="navbar-brand-custom text-decoration-none">
                <div class="bg-teal text-white p-2 rounded-3 d-flex align-items-center justify-content-center"
                    style="width: 38px; height: 38px;">
                    <i class="bi bi-hospital"></i>
                </div>
                <span>Fahmi-RS <span class="fw-light text-muted">| Pasien</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                aria-controls="navbarMenu" aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMenu">
                <div class="navbar-nav ms-auto align-items-lg-center gap-2 py-2 py-lg-0">
                    <span
                        class="badge bg-teal-subtle text-teal rounded-pill px-3 py-2 text-uppercase fs-7 fw-semibold border border-teal-subtle"
                        style="background-color: var(--primary-light); color: var(--primary-color);">
                        <i class="bi bi-activity me-1"></i> Dashboard Pasien
                    </span>
                    <a href="<?= base_url('pendaftaran') ?>"
                        class="btn btn-teal shadow-sm d-flex align-items-center gap-1 fw-medium px-3 py-2"
                        style="border-radius: 10px; font-size: 0.85rem; transition: all 0.2s;"
                        title="Buka Halaman Pendaftaran">
                        <i class="bi bi-journal-medical"></i> Pendaftaran
                    </a>
                    <a href="<?= base_url('logout') ?>"
                        class="btn btn-outline-danger shadow-sm d-flex align-items-center gap-1 fw-medium px-3 py-2"
                        style="border-radius: 10px; font-size: 0.85rem; transition: all 0.2s;"
                        title="Keluar dari Sistem">
                        <i class="bi bi-box-arrow-right"></i> Keluar
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content Container -->
    <main class="container my-5 flex-grow-1">
        <!-- Welcome Alert Message for Admin -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="p-4 rounded-4 shadow-sm border-0 d-flex justify-content-between align-items-center"
                    style="background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%); color: white;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px;">
                            <i class="bi bi-emoji-smile fs-1"></i>
                        </div>
                        <div>
                            <h4 class="mb-1 fw-bold">Selamat Datang, Admin!</h4>
                            <p class="mb-0 text-white-50" style="font-size: 0.9rem;">Anda telah masuk ke sistem
                                pencatatan pasien Fahmi-RS.</p>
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

        <!-- Statistik Ringkas -->
        <div class="row g-3 mb-4" id="statistik-strip">
            <div class="col-6 col-lg-3">
                <div class="card custom-card stat-card">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <span class="stat-icon" style="background-color: #f0fdfa; color: var(--primary-color);"><i class="bi bi-people"></i></span>
                        <div>
                            <div class="stat-number" id="stat-total-pasien">–</div>
                            <div class="stat-label">Total Pasien</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card custom-card stat-card">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <span class="stat-icon" style="background-color: #eff6ff; color: #2563eb;"><i class="bi bi-calendar-check"></i></span>
                        <div>
                            <div class="stat-number" id="stat-kunjungan-hari-ini">–</div>
                            <div class="stat-label">Kunjungan Hari Ini</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card custom-card stat-card">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <span class="stat-icon" style="background-color: #fef3c7; color: #d97706;"><i class="bi bi-hourglass-split"></i></span>
                        <div>
                            <div class="stat-number" id="stat-menunggu">–</div>
                            <div class="stat-label">Menunggu Dipanggil</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card custom-card stat-card">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <span class="stat-icon" style="background-color: #d1fae5; color: #059669;"><i class="bi bi-check-circle"></i></span>
                        <div>
                            <div class="stat-number" id="stat-selesai">–</div>
                            <div class="stat-label">Selesai Hari Ini</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grafik Kunjungan 7 Hari Terakhir -->
        <div class="card custom-card mb-4">
            <div class="card-header-custom d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="card-title-custom mb-0">
                    <i class="bi bi-bar-chart text-teal"></i>
                    Kunjungan 7 Hari Terakhir
                </h5>
                <span class="text-muted small" id="stat-poli-tersibuk">Memuat…</span>
            </div>
            <div class="card-body p-4">
                <div style="height: 260px;"><canvas id="grafik-kunjungan"></canvas></div>
                <div id="grafik-fallback" class="text-center text-muted py-4 d-none">Grafik tidak bisa dimuat (Chart.js gagal dimuat dari CDN).</div>
                <div id="rincian-poli" class="d-flex flex-wrap gap-2 mt-3"></div>
            </div>
        </div>

        <div class="row g-4">

            <!-- Left Side: Patient Form Card -->
            <div class="col-lg-4">
                <div class="card custom-card" id="form-card">
                    <div class="card-header-custom">
                        <h5 class="card-title-custom" id="form-card-title">
                            <i class="bi bi-person-plus text-teal" id="form-card-icon"></i>
                            <span>Tambah Pasien Baru</span>
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form id="pasien-form" novalidate>
                            <!-- Hidden ID field for edit tracking -->
                            <input type="hidden" id="pasien-id" name="id">

                            <!-- Nama Pasien -->
                            <div class="mb-3">
                                <label for="nama_pasien" class="form-label">Nama Lengkap Pasien <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-custom" id="nama_pasien"
                                    name="nama_pasien" placeholder="Contoh: Ahmad Budiman" required>
                                <div class="invalid-feedback" id="val-nama_pasien"></div>
                            </div>

                            <!-- Nomor Rekam Medis (No. RM) -->
                            <div class="mb-3">
                                <label for="no_rm" class="form-label">No. Rekam Medis (RM) <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-custom" id="no_rm" name="no_rm"
                                    placeholder="Contoh: RM-00129" required>
                                <div class="invalid-feedback" id="val-no_rm"></div>
                            </div>

                            <!-- NIK -->
                            <div class="mb-3">
                                <label for="nik" class="form-label">Nomor Induk Kependudukan (NIK) <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-custom" id="nik" name="nik"
                                    maxlength="16" placeholder="16 digit NIK KTP" required>
                                <div class="invalid-feedback" id="val-nik"></div>
                            </div>

                            <!-- Tanggal Kunjungan -->
                            <div class="mb-4">
                                <label for="tgl_kunjungan" class="form-label">Tanggal Kunjungan <span
                                        class="text-danger">*</span></label>
                                <input type="date" class="form-control form-control-custom" id="tgl_kunjungan"
                                    name="tgl_kunjungan" value="<?= date('Y-m-d') ?>" required>
                                <div class="invalid-feedback" id="val-tgl_kunjungan"></div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-teal w-100" id="btn-submit">
                                    <i class="bi bi-save me-1"></i> Simpan Data
                                </button>
                                <button type="button" class="btn btn-outline-secondary w-50" id="btn-cancel"
                                    style="border-radius: 10px; display: none;">
                                    Batal
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Top 5 Active Patients Card -->
                <div class="card custom-card mt-4" id="top-visits-card">
                    <div class="card-header-custom">
                        <h5 class="card-title-custom">
                            <i class="bi bi-trophy text-warning"></i>
                            <span>Top 5 Kunjungan Terbanyak</span>
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <!-- Spinner for top loader -->
                        <div class="loader-overlay" id="top-loader" style="display: flex;">
                            <div class="spinner-border text-teal" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        <div id="top-list-container" class="d-none">
                            <ul class="list-group list-group-flush" id="top-visits-list">
                                <!-- Dynamic statistical entries will be inserted here -->
                            </ul>
                        </div>
                        <div class="empty-state d-none" id="top-empty-state" style="padding: 20px 0;">
                            <i class="bi bi-bar-chart empty-state-icon" style="font-size: 2.5rem;"></i>
                            <h6 class="empty-state-title" style="font-size: 1rem;">Belum Ada Kunjungan</h6>
                            <p class="empty-state-desc" style="font-size: 0.8rem;">Silakan tambahkan data kunjungan
                                pasien terlebih dahulu.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Patient Records List -->
            <div class="col-lg-8">
                <div class="card custom-card">
                    <!-- Search Header -->
                    <div
                        class="card-header-custom d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <h5 class="card-title-custom">
                            <i class="bi bi-people text-teal"></i>
                            Daftar Pasien Terdaftar
                        </h5>
                        <div class="search-container col-md-5">
                            <i class="bi bi-search search-icon"></i>
                            <input type="text" class="form-control form-control-custom search-input" id="search-input"
                                placeholder="Cari Nama atau No. RM...">
                        </div>
                    </div>

                    <!-- Card Body containing patient table -->
                    <div class="card-body p-4">
                        <!-- Loading Loader Spinner -->
                        <div class="loader-overlay" id="table-loader">
                            <div class="spinner-border text-teal" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>

                        <!-- Data Table -->
                        <div class="table-responsive table-responsive-custom" id="table-container">
                            <table class="table table-custom w-100">
                                <thead>
                                    <tr>
                                        <th style="width: 5%">No</th>
                                        <th style="width: 25%">Nama Pasien</th>
                                        <th style="width: 15%">No. RM</th>
                                        <th style="width: 20%">NIK</th>
                                        <th style="width: 15%">Tgl Kunjungan</th>
                                        <th style="width: 20%; text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="pasien-list">
                                    <!-- Table row contents will be dynamically inserted here -->
                                </tbody>
                            </table>
                        </div>

                        <!-- Elegant Empty State -->
                        <div class="empty-state d-none" id="empty-state">
                            <i class="bi bi-folder2-open empty-state-icon"></i>
                            <h6 class="empty-state-title">Data Pasien Kosong</h6>
                            <p class="empty-state-desc">Tidak ditemukan data pasien yang cocok atau basis data Anda
                                kosong. Silakan tambah pasien baru!</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-top py-4 text-center mt-auto">
        <div class="container text-muted fs-8">
            &copy; 2026 &amp; Fahmi-RS.
        </div>
    </footer>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AJAX (Fetch API) Logic Operations -->
    <script>
        // API Base URL
        const API_URL = '<?= base_url("api/pasien") ?>';
        const CSRF_TOKEN = '<?= csrf_hash() ?>';
        const TOP_VISITS_URL = '<?= base_url("api/pasien/top-visits") ?>';
        const STATISTIK_URL = '<?= base_url("api/statistik") ?>';
        const RIWAYAT_URL = '<?= base_url("pasien/riwayat") ?>';

        // DOM elements
        const formCard = document.getElementById('form-card');
        const formTitle = document.getElementById('form-card-title');
        const formIcon = document.getElementById('form-card-icon');
        const pasienForm = document.getElementById('pasien-form');
        const pasienIdInput = document.getElementById('pasien-id');
        const searchInput = document.getElementById('search-input');
        const btnSubmit = document.getElementById('btn-submit');
        const btnCancel = document.getElementById('btn-cancel');
        const tableLoader = document.getElementById('table-loader');
        const tableContainer = document.getElementById('table-container');
        const pasienList = document.getElementById('pasien-list');
        const emptyState = document.getElementById('empty-state');

        // Top Visits DOM elements
        const topLoader = document.getElementById('top-loader');
        const topListContainer = document.getElementById('top-list-container');
        const topVisitsList = document.getElementById('top-visits-list');
        const topEmptyState = document.getElementById('top-empty-state');

        // Fallback jika CDN SweetAlert2 gagal dimuat: jangan sampai seluruh
        // script mati dan form jatuh ke submit biasa (password bisa bocor
        // ke URL lewat GET). Notifikasi jadi alert() biasa sampai CDN pulih.
        if (typeof Swal === 'undefined') {
            window.Swal = {
                mixin: () => ({ fire: (o) => { if (o && o.title) alert(o.title); } }),
                fire: (o) => { const t = (typeof o === 'object' && o) ? (o.title || o.text || '') : o; if (t) alert(t); return Promise.resolve({ isConfirmed: true }); },
                stopTimer: () => {},
                resumeTimer: () => {}
            };
        }

        // Toast configuration SweetAlert2
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        // Initialize state
        let isEditMode = false;

        // Fetch patients on load
        document.addEventListener('DOMContentLoaded', () => {
            fetchPatients();
            fetchTopVisits();
            fetchStatistik();
        });

        // Helper: Format Date from YYYY-MM-DD to DD-MM-YYYY
        function formatDate(dateStr) {
            if (!dateStr) return '-';
            const parts = dateStr.split('-');
            if (parts.length === 3) {
                return `${parts[2]}-${parts[1]}-${parts[0]}`;
            }
            return dateStr;
        }

        // Helper: Check and handle API session errors (401 Unauthorized)
        function checkAuthError(response, result) {
            if (response.status === 401 || (result && result.status === 401)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Sesi Berakhir',
                    text: 'Sesi login Anda telah habis atau Anda belum login. Silakan login kembali.',
                    confirmButtonColor: '#0d9488'
                }).then(() => {
                    window.location.href = '<?= base_url("login") ?>';
                });
                return true;
            }
            return false;
        }

        // 1. READ (List and Live Search) Operation
        async function fetchPatients(keyword = '') {
            showLoader();
            try {
                const url = keyword ? `${API_URL}?search=${encodeURIComponent(keyword)}` : API_URL;
                const response = await fetch(url);
                const result = await response.json();

                if (checkAuthError(response, result)) return;

                if (response.ok && result.data) {
                    renderTable(result.data);
                } else {
                    renderTable([]);
                }
            } catch (error) {
                console.error('Error fetching data:', error);
                Toast.fire({
                    icon: 'error',
                    title: 'Gagal terhubung dengan server API.'
                });
                renderTable([]);
            } finally {
                hideLoader();
            }
        }

        // Fetch top 5 patients with the most visits
        async function fetchTopVisits() {
            if (topLoader) topLoader.style.display = 'flex';
            if (topListContainer) topListContainer.classList.add('d-none');
            if (topEmptyState) topEmptyState.classList.add('d-none');

            try {
                const response = await fetch(TOP_VISITS_URL);
                const result = await response.json();

                if (checkAuthError(response, result)) return;

                if (response.ok && result.data && result.data.length > 0) {
                    renderTopVisits(result.data);
                } else {
                    renderTopVisits([]);
                }
            } catch (error) {
                console.error('Error fetching top visits:', error);
                renderTopVisits([]);
            } finally {
                if (topLoader) topLoader.style.display = 'none';
            }
        }

        // Fetch statistik dashboard (kartu ringkasan + grafik 7 hari)
        let grafikKunjungan = null;
        async function fetchStatistik() {
            try {
                const response = await fetch(STATISTIK_URL);
                const result = await response.json();

                if (checkAuthError(response, result)) return;

                if (response.ok && result.data) renderStatistik(result.data);
            } catch (error) {
                console.error('Error fetching statistik:', error);
            }
        }

        function renderStatistik(d) {
            const setText = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };
            setText('stat-total-pasien', d.total_pasien);
            setText('stat-kunjungan-hari-ini', d.kunjungan_hari_ini);
            setText('stat-menunggu', d.menunggu);
            setText('stat-selesai', d.selesai);

            const tersibuk = document.getElementById('stat-poli-tersibuk');
            if (tersibuk) {
                tersibuk.textContent = d.poli_tersibuk
                    ? `Poli tersibuk hari ini: ${d.poli_tersibuk.nama_poliklinik} (${d.poli_tersibuk.total})`
                    : 'Belum ada kunjungan hari ini';
            }

            const rincian = document.getElementById('rincian-poli');
            if (rincian) {
                rincian.innerHTML = (d.per_poli || []).map(p =>
                    `<span class="badge rounded-pill px-3 py-2" style="background-color: #f0fdfa; color: #0d9488; border: 1px solid #ccfbf1; font-size: 0.8rem;">${escapeHtml(p.nama_poliklinik)}: ${p.total}</span>`
                ).join('');
            }

            const canvas = document.getElementById('grafik-kunjungan');
            const fallback = document.getElementById('grafik-fallback');
            if (typeof Chart === 'undefined') {
                if (canvas) canvas.style.display = 'none';
                if (fallback) fallback.classList.remove('d-none');
                return;
            }
            if (!canvas) return;
            if (grafikKunjungan) grafikKunjungan.destroy();
            grafikKunjungan = new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: (d.grafik_7_hari || []).map(h => h.label),
                    datasets: [{
                        label: 'Kunjungan',
                        data: (d.grafik_7_hari || []).map(h => h.total),
                        backgroundColor: '#0d9488',
                        borderRadius: 6,
                        maxBarThickness: 48,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 } },
                        x: { grid: { display: false } },
                    },
                },
            });
        }

        // Render top visits list
        function renderTopVisits(data) {
            topVisitsList.innerHTML = '';

            if (data.length === 0) {
                topListContainer.classList.add('d-none');
                topEmptyState.classList.remove('d-none');
                return;
            }

            topListContainer.classList.remove('d-none');
            topEmptyState.classList.add('d-none');

            // Rank visual color palette (Gold, Silver, Bronze, and Teal accent shades)
            const rankColors = ['#eab308', '#94a3b8', '#ca8a04', '#0d9488', '#0d9488'];

            data.forEach((pasien, index) => {
                const li = document.createElement('li');
                li.className = 'list-group-item d-flex justify-content-between align-items-start border-0 px-0 py-3 ' +
                    (index < data.length - 1 ? 'border-bottom' : '');
                li.style.background = 'transparent';

                li.innerHTML = `
                    <div class="d-flex align-items-center gap-3">
                        <span class="d-flex align-items-center justify-content-center fw-bold rounded-circle text-white shadow-sm" 
                              style="width: 28px; height: 28px; font-size: 0.85rem; background-color: ${rankColors[index] || '#0d9488'}; min-width: 28px;">
                            ${index + 1}
                        </span>
                        <div>
                            <h6 class="mb-0 fw-semibold"><a href="${RIWAYAT_URL}/${pasien.nik}" class="text-decoration-none text-dark">${escapeHtml(pasien.nama_pasien)}</a></h6>
                            <small class="text-muted d-block" style="font-size: 0.8rem;">NIK: ${escapeHtml(pasien.nik)}</small>
                            <small class="text-muted d-block" style="font-size: 0.75rem;"><i class="bi bi-clock-history me-1"></i> Terakhir: ${formatDate(pasien.tgl_kunjungan_terakhir)}</small>
                        </div>
                    </div>
                    <span class="badge bg-teal-subtle text-teal rounded-pill px-3 py-1 fw-bold" style="background-color: var(--primary-light); color: var(--primary-color); font-size: 0.8rem;">
                        ${pasien.total_kunjungan}x
                    </span>
                `;
                topVisitsList.appendChild(li);
            });
        }

        // Live Search Debounce handler
        let searchTimeout;
        searchInput.addEventListener('input', (e) => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                fetchPatients(e.target.value.trim());
            }, 300); // 300ms debounce
        });

        // Render data rows in patient table
        function renderTable(data) {
            pasienList.innerHTML = '';

            if (data.length === 0) {
                tableContainer.classList.add('d-none');
                emptyState.classList.remove('d-none');
                return;
            }

            tableContainer.classList.remove('d-none');
            emptyState.classList.add('d-none');

            data.forEach((pasien, index) => {
                const duplikatBadge = pasien.total_kunjungan > 1
                    ? `<span class="badge bg-warning-subtle text-warning border border-warning-subtle ms-1" style="font-size: 0.72rem; background-color: #fffbeb; color: #d97706; padding: 4px 8px; border-radius: 6px; border: 1px solid #fef3c7 !important; display: inline-flex; align-items: center; gap: 4px; white-space: normal; line-height: 1.3; text-align: left;">
                            <i class="bi bi-repeat"></i> ${pasien.total_kunjungan}x Kunjungan (NIK Duplikat)
                       </span>`
                    : '';

                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${index + 1}</td>
                    <td class="fw-semibold text-teal-hover">${escapeHtml(pasien.nama_pasien)}</td>
                    <td><span class="badge-rm">${escapeHtml(pasien.no_rm)}</span></td>
                    <td>
                        <div class="d-flex align-items-center flex-wrap gap-1">
                            <span class="badge-nik">${escapeHtml(pasien.nik)}</span>
                            ${duplikatBadge}
                        </div>
                    </td>
                    <td>${formatDate(pasien.tgl_kunjungan)}</td>
                    <td>
                        <div class="d-flex justify-content-center gap-1">
                            <button class="btn-action btn-action-edit btn-edit" title="Edit Pasien">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <a class="btn-action btn-action-riwayat" title="Riwayat Pemeriksaan" href="${RIWAYAT_URL}/${pasien.nik}">
                                <i class="bi bi-clock-history"></i>
                            </a>
                            <button class="btn-action btn-action-delete btn-delete" title="Hapus Pasien">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                `;
                // Pasang handler lewat closure (bukan onclick inline) agar
                // nama pasien tidak pernah diinterpolasi ke string JS/HTML.
                row.querySelector('.btn-edit').addEventListener('click', () => setEditMode(pasien.id));
                row.querySelector('.btn-delete').addEventListener('click', () => confirmDelete(pasien.id, pasien.nama_pasien));
                pasienList.appendChild(row);
            });
        }

        // Loader visualization handlers
        function showLoader() {
            tableLoader.style.display = 'flex';
            tableContainer.style.opacity = '0.5';
            emptyState.classList.add('d-none');
        }

        function hideLoader() {
            tableLoader.style.display = 'none';
            tableContainer.style.opacity = '1';
        }

        // XSS defense utility
        function escapeHtml(text) {
            if (text === null || text === undefined) return '';
            return text
                .toString()
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        // Clear validation messages on form inputs
        function clearValidationErrors() {
            const inputs = pasienForm.querySelectorAll('.form-control-custom');
            inputs.forEach(input => {
                input.classList.remove('is-invalid');
            });
            const feedbacks = pasienForm.querySelectorAll('.invalid-feedback');
            feedbacks.forEach(feedback => {
                feedback.innerText = '';
            });
        }

        // Apply validation errors dynamically from Server API response
        function applyValidationErrors(errors) {
            clearValidationErrors();
            for (const field in errors) {
                const inputElement = document.getElementById(field);
                const feedbackElement = document.getElementById(`val-${field}`);
                if (inputElement && feedbackElement) {
                    inputElement.classList.add('is-invalid');
                    feedbackElement.innerText = errors[field];
                }
            }
        }

        // Reset form variables and visual state
        function resetForm() {
            pasienForm.reset();
            pasienIdInput.value = '';
            clearValidationErrors();

            // Set default date back to today
            document.getElementById('tgl_kunjungan').value = new Date().toISOString().substring(0, 10);

            // Exit edit mode aesthetics
            isEditMode = false;
            formCard.classList.remove('form-edit-active');
            formTitle.innerHTML = `
                <i class="bi bi-person-plus text-teal" id="form-card-icon"></i>
                <span>Tambah Pasien Baru</span>
            `;
            btnSubmit.innerHTML = `<i class="bi bi-save me-1"></i> Simpan Data`;
            btnCancel.style.display = 'none';
        }

        // Trigger reset when cancel button is clicked
        btnCancel.addEventListener('click', () => {
            resetForm();
        });

        // 2. CREATE & UPDATE Operation Submitter
        pasienForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            clearValidationErrors();

            const formData = new FormData(pasienForm);
            // Convert Form data to plain JSON
            const dataObj = {};
            formData.forEach((value, key) => {
                dataObj[key] = value.trim();
            });

            // Clean irrelevant fields
            if (!isEditMode) {
                delete dataObj.id;
            }

            const method = isEditMode ? 'PUT' : 'POST';
            const url = isEditMode ? `${API_URL}/${dataObj.id}` : API_URL;

            // Submit visual cue loader
            btnSubmit.disabled = true;
            const originalBtnContent = btnSubmit.innerHTML;
            btnSubmit.innerHTML = `
                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                Memproses...
            `;

            try {
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    body: JSON.stringify(dataObj)
                });

                const result = await response.json();

                if (checkAuthError(response, result)) return;

                if (response.ok || response.status === 201) {
                    Toast.fire({
                        icon: 'success',
                        title: result.message || 'Data pasien berhasil disimpan!'
                    });
                    resetForm();
                    fetchPatients(searchInput.value.trim()); // refresh database rows
                    fetchTopVisits(); // refresh statistics
                } else if (response.status === 400 && result.messages) {
                    // Validation errors encountered
                    applyValidationErrors(result.messages);
                    Toast.fire({
                        icon: 'warning',
                        title: 'Mohon periksa kembali inputan Anda.'
                    });
                } else {
                    Toast.fire({
                        icon: 'error',
                        title: result.message || 'Terjadi kesalahan sistem saat menyimpan.'
                    });
                }
            } catch (error) {
                console.error('Submit error:', error);
                Toast.fire({
                    icon: 'error',
                    title: 'Gagal terhubung dengan server API.'
                });
            } finally {
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = originalBtnContent;
            }
        });

        // 3. EDIT state preparation GET by ID
        async function setEditMode(id) {
            clearValidationErrors();
            try {
                const response = await fetch(`${API_URL}/${id}`);
                const result = await response.json();

                if (checkAuthError(response, result)) return;

                if (response.ok && result.data) {
                    const pasien = result.data;

                    // Fill form details
                    pasienIdInput.value = pasien.id;
                    document.getElementById('nama_pasien').value = pasien.nama_pasien;
                    document.getElementById('no_rm').value = pasien.no_rm;
                    document.getElementById('nik').value = pasien.nik;
                    document.getElementById('tgl_kunjungan').value = pasien.tgl_kunjungan;

                    // Transition visuals into Edit Mode
                    isEditMode = true;
                    formCard.classList.add('form-edit-active');
                    formTitle.innerHTML = `
                        <i class="bi bi-pencil-square text-warning" id="form-card-icon"></i>
                        <span>Edit Pasien #${pasien.id}</span>
                    `;
                    btnSubmit.innerHTML = `<i class="bi bi-check-lg me-1"></i> Perbarui Data`;
                    btnCancel.style.display = 'block';

                    // Smooth scroll to form in small screens
                    formCard.scrollIntoView({ behavior: 'smooth' });
                } else {
                    Toast.fire({
                        icon: 'error',
                        title: result.message || 'Gagal memuat detail data pasien.'
                    });
                }
            } catch (error) {
                console.error('Fetch detail error:', error);
                Toast.fire({
                    icon: 'error',
                    title: 'Gagal menghubungi server API.'
                });
            }
        }

        // 4. DELETE Confirmation and Action handler
        function confirmDelete(id, name) {
            Swal.fire({
                title: 'Hapus data pasien?',
                html: 'Apakah Anda yakin ingin menghapus data pasien bernama <strong>' + escapeHtml(name) + '</strong>?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="bi bi-trash me-1"></i> Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    confirmButton: 'btn btn-danger px-4 py-2 rounded-3',
                    cancelButton: 'btn btn-secondary px-4 py-2 rounded-3 ms-2'
                },
                buttonsStyling: false
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        const response = await fetch(`${API_URL}/${id}`, {
                            method: 'DELETE',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': CSRF_TOKEN
                            }
                        });
                        const resJSON = await response.json();

                        if (checkAuthError(response, resJSON)) return;

                        if (response.ok) {
                            Toast.fire({
                                icon: 'success',
                                title: resJSON.message || 'Data pasien berhasil dihapus.'
                            });
                            // If deleting the patient currently being edited, reset form back to normal
                            if (pasienIdInput.value == id) {
                                resetForm();
                            }
                            fetchPatients(searchInput.value.trim()); // update table
                            fetchTopVisits(); // refresh statistics
                        } else {
                            Toast.fire({
                                icon: 'error',
                                title: resJSON.message || 'Gagal menghapus data.'
                            });
                        }
                    } catch (error) {
                        console.error('Delete error:', error);
                        Toast.fire({
                            icon: 'error',
                            title: 'Gagal terhubung dengan server API.'
                        });
                    }
                }
            });
        }
    </script>
</body>

</html>