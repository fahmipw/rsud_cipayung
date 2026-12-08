<?php
// Sidebar menu admin (kiri) — dipakai semua halaman admin.
// Menu aktif ditentukan dari alamat halaman saat ini.
$uri = uri_string();
$menuAktif = function (string $awalan) use ($uri): bool {
    return $uri === $awalan || str_starts_with($uri, $awalan . '/');
};
$aktifDashboard   = $uri === 'dashboard';
$aktifPendaftaran = $menuAktif('pendaftaran') && ! $menuAktif('pendaftaran/riwayat') && ! $menuAktif('pendaftaran/laporan');
$aktifRiwayat     = $menuAktif('pendaftaran/riwayat') || $menuAktif('pasien/riwayat');
$aktifLapPoli     = $uri === 'pendaftaran/laporan';
$aktifLapPasien   = $uri === 'pendaftaran/laporan-pasien';
$aktifPoliklinik  = $menuAktif('poliklinik');
$aktifDokter     = $menuAktif('dokter');
$aktifRuangDokter = $menuAktif('ruang-dokter');
$aktifBooking    = $menuAktif('booking');
$aktifTutupHari  = $menuAktif('tutup-hari');
$aktifGantiPassword = $uri === 'ganti-password';
?>
<style>
    /* Sidebar admin (kiri) */
    .admin-sidebar {
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        width: 260px;
        background: #ffffff;
        border-right: 1px solid var(--card-border, #e2e8f0);
        z-index: 1040;
        display: flex;
        flex-direction: column;
        transform: translateX(-100%);
        transition: transform 0.25s ease;
    }

    body.sidebar-open .admin-sidebar {
        transform: none;
    }

    .sidebar-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.5);
        z-index: 1035;
        display: none;
    }

    body.sidebar-open .sidebar-overlay {
        display: block;
    }

    .sidebar-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 18px 20px;
        border-bottom: 1px solid var(--card-border, #e2e8f0);
        font-weight: 700;
        font-size: 1.05rem;
        color: var(--primary-color, #0d9488);
        text-decoration: none;
    }

    .sidebar-nav {
        flex-grow: 1;
        overflow-y: auto;
        padding: 14px 12px;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .sidebar-label {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--text-muted, #64748b);
        padding: 10px 12px 4px;
    }

    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 10px;
        color: var(--text-main, #1e293b);
        text-decoration: none;
        font-weight: 500;
        font-size: 0.92rem;
        transition: background-color 0.15s, color 0.15s;
    }

    .sidebar-link:hover {
        background-color: var(--primary-light, #f0fdfa);
        color: var(--primary-hover, #0f766e);
    }

    .sidebar-link.active {
        background-color: var(--primary-light, #f0fdfa);
        color: var(--primary-hover, #0f766e);
        font-weight: 700;
    }

    .sidebar-link i {
        font-size: 1.05rem;
        width: 20px;
        text-align: center;
    }

    .sidebar-footer {
        padding: 14px 16px;
        border-top: 1px solid var(--card-border, #e2e8f0);
    }

    .admin-topbar {
        position: sticky;
        top: 0;
        z-index: 1030;
        background: #ffffff;
        border-bottom: 1px solid var(--card-border, #e2e8f0);
    }

    /* Ikon hamburger: variabel Bootstrap ini hanya terdefinisi di dalam
       .navbar, jadi didefinisikan sendiri di sini supaya ikonnya tampil. */
    #btnSidebarToggle .navbar-toggler-icon {
        --bs-navbar-toggler-icon-bg: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%2833, 37, 41, 0.75%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }

    @media (min-width: 992px) {
        .admin-sidebar {
            transform: none;
        }

        .sidebar-overlay {
            display: none !important;
        }

        body.admin-layout>main,
        body.admin-layout>footer {
            margin-left: 260px;
            width: calc(100% - 260px);
            max-width: none;
        }
    }
</style>

<!-- Topbar mobile (hanya tampil di layar kecil) -->
<div class="admin-topbar d-lg-none">
    <div class="d-flex align-items-center gap-2 px-3 py-2">
        <button type="button" class="btn btn-outline-secondary border-0 d-flex align-items-center" id="btnSidebarToggle"
            aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <a href="<?= base_url('dashboard') ?>" class="text-decoration-none fw-bold"
            style="color: var(--primary-color, #0d9488);">
            <i class="bi bi-heart-pulse me-1"></i> Fahmi-Klinik
        </a>
    </div>
</div>

<!-- Sidebar -->
<aside class="admin-sidebar" id="adminSidebar">
    <a href="<?= base_url('dashboard') ?>" class="sidebar-brand">
        <span class="text-white p-2 rounded-3 d-flex align-items-center justify-content-center"
            style="width: 36px; height: 36px; background-color: var(--primary-color, #0d9488);">
            <i class="bi bi-heart-pulse"></i>
        </span>
        Fahmi-Klinik
    </a>

    <nav class="sidebar-nav">
        <div class="sidebar-label">Menu Utama</div>
        <a href="<?= base_url('dashboard') ?>"
            class="sidebar-link<?= $aktifDashboard ? ' active' : '' ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="<?= base_url('pendaftaran') ?>"
            class="sidebar-link<?= $aktifPendaftaran ? ' active' : '' ?>">
            <i class="bi bi-person-plus"></i> Pendaftaran
        </a>
        <a href="<?= base_url('booking') ?>"
            class="sidebar-link<?= $aktifBooking ? ' active' : '' ?>">
            <i class="bi bi-calendar-check"></i> Booking
        </a>
        <a href="<?= base_url('pendaftaran/riwayat') ?>"
            class="sidebar-link<?= $aktifRiwayat ? ' active' : '' ?>">
            <i class="bi bi-clock-history"></i> Riwayat
        </a>
        <a href="<?= base_url('pendaftaran/laporan') ?>"
            class="sidebar-link<?= $aktifLapPoli ? ' active' : '' ?>">
            <i class="bi bi-bar-chart"></i> Lap. Poli
        </a>
        <a href="<?= base_url('pendaftaran/laporan-pasien') ?>"
            class="sidebar-link<?= $aktifLapPasien ? ' active' : '' ?>">
            <i class="bi bi-people"></i> Lap. Pasien
        </a>
        <a href="<?= base_url('poliklinik') ?>"
            class="sidebar-link<?= $aktifPoliklinik ? ' active' : '' ?>">
            <i class="bi bi-building"></i> Poliklinik
        </a>
        <a href="<?= base_url('dokter') ?>"
            class="sidebar-link<?= $aktifDokter ? ' active' : '' ?>">
            <i class="bi bi-person-badge"></i> Dokter
        </a>
        <a href="<?= base_url('ruang-dokter') ?>"
            class="sidebar-link<?= $aktifRuangDokter ? ' active' : '' ?>">
            <i class="bi bi-stethoscope"></i> Ruang Dokter
        </a>
        <a href="<?= base_url('tutup-hari') ?>"
            class="sidebar-link<?= $aktifTutupHari ? ' active' : '' ?>">
            <i class="bi bi-power"></i> Tutup Hari
        </a>

        <div class="sidebar-label">Ruang Tunggu</div>
        <a href="<?= base_url('layar-antrian') ?>" target="_blank" rel="noopener" class="sidebar-link">
            <i class="bi bi-display"></i> Layar Antrian
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center gap-2 mb-2">
            <span class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                style="width: 34px; height: 34px; background-color: var(--primary-color, #0d9488); font-size: 0.85rem;">
                <?= esc(strtoupper(substr(session()->get('username') ?? 'A', 0, 1))) ?>
            </span>
            <div class="overflow-hidden">
                <div class="fw-semibold text-truncate" style="font-size: 0.9rem;">
                    <?= esc(session()->get('username') ?? 'Admin') ?>
                </div>
                <small class="text-muted">Admin</small>
            </div>
        </div>
        <a href="<?= base_url('ganti-password') ?>"
            class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-1 mb-2<?= $aktifGantiPassword ? ' active' : '' ?>"
            style="border-radius: 10px; font-size: 0.85rem;">
            <i class="bi bi-key"></i> Ganti Password
        </a>
        <a href="<?= base_url('logout') ?>" class="btn btn-outline-danger w-100 d-flex align-items-center justify-content-center gap-1"
            style="border-radius: 10px; font-size: 0.85rem;">
            <i class="bi bi-box-arrow-right"></i> Keluar
        </a>
    </div>
</aside>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<script>
    (function () {
        var btn = document.getElementById('btnSidebarToggle');
        var overlay = document.getElementById('sidebarOverlay');
        if (btn) {
            btn.addEventListener('click', function () {
                document.body.classList.toggle('sidebar-open');
            });
        }
        if (overlay) {
            overlay.addEventListener('click', function () {
                document.body.classList.remove('sidebar-open');
            });
        }
    })();
</script>
