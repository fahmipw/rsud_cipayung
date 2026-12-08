<?php
// Navigasi minimal dokter — dipakai halaman-halaman dokter saja.
// Bukan sidebar admin: dokter tidak boleh melihat menu admin.
$uri = uri_string();
$menuAktif = function (string $awalan) use ($uri): bool {
    return $uri === $awalan || str_starts_with($uri, $awalan . '/');
};
$aktifRuang   = $uri === 'dokter/ruang';
$aktifRiwayat = $menuAktif('dokter/riwayat');
$aktifGanti   = $menuAktif('dokter/ganti-password');
$namaDokter   = session()->get('dokterNama') ?? 'Dokter';
?>
<style>
    .dokter-topbar {
        position: sticky;
        top: 0;
        z-index: 1030;
        background: #ffffff;
        border-bottom: 1px solid var(--card-border, #e2e8f0);
    }

    .dokter-topbar .nav-link {
        color: var(--text-main, #1e293b);
        font-weight: 500;
        font-size: 0.92rem;
        border-radius: 10px;
        padding: 8px 12px;
    }

    .dokter-topbar .nav-link:hover {
        background-color: var(--primary-light, #f0fdfa);
        color: var(--primary-hover, #0f766e);
    }

    .dokter-topbar .nav-link.active {
        background-color: var(--primary-light, #f0fdfa);
        color: var(--primary-hover, #0f766e);
        font-weight: 700;
    }
</style>

<header class="dokter-topbar">
    <div class="container d-flex flex-wrap align-items-center gap-2 py-2">
        <a href="<?= base_url('dokter/ruang') ?>" class="d-flex align-items-center gap-2 text-decoration-none fw-bold me-2"
            style="color: var(--primary-color, #0d9488);">
            <span class="text-white p-2 rounded-3 d-flex align-items-center justify-content-center"
                style="width: 36px; height: 36px; background-color: var(--primary-color, #0d9488);">
                <i class="bi bi-heart-pulse"></i>
            </span>
            Fahmi-Klinik
        </a>
        <nav class="d-flex flex-wrap align-items-center gap-1 me-auto">
            <a href="<?= base_url('dokter/ruang') ?>" class="nav-link<?= $aktifRuang ? ' active' : '' ?>">
                <i class="bi bi-stethoscope"></i> Ruang Dokter
            </a>
            <a href="<?= base_url('dokter/riwayat') ?>" class="nav-link<?= $aktifRiwayat ? ' active' : '' ?>">
                <i class="bi bi-clock-history"></i> Riwayat Saya
            </a>
            <a href="<?= base_url('dokter/ganti-password') ?>" class="nav-link<?= $aktifGanti ? ' active' : '' ?>">
                <i class="bi bi-key"></i> Ganti Password
            </a>
        </nav>
        <div class="d-flex align-items-center gap-2">
            <span class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                style="width: 34px; height: 34px; background-color: var(--primary-color, #0d9488); font-size: 0.85rem;">
                <?= esc(strtoupper(substr($namaDokter, 0, 1))) ?>
            </span>
            <span class="fw-semibold text-truncate" style="font-size: 0.9rem; max-width: 180px;"><?= esc($namaDokter) ?></span>
            <a href="<?= base_url('logout-dokter') ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                <i class="bi bi-box-arrow-right"></i> Keluar
            </a>
        </div>
    </div>
</header>
