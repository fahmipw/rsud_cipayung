<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password | Fahmi-Klinik</title>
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
    </style>
</head>

<body class="admin-layout">
    <?= $this->include('partials/admin_sidebar') ?>

    <main class="container my-5">
        <div class="custom-card p-4 mx-auto" style="max-width: 520px;">
            <h5 class="fw-bold mb-1"><i class="bi bi-key text-teal"></i> Ganti Password</h5>
            <p class="text-muted small mb-4">Akun <?= esc($admin['username']) ?> — password baru minimal 6 karakter.</p>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>

            <form action="<?= base_url('ganti-password') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label text-muted small">Password Lama *</label>
                    <input type="password" class="form-control" name="password_lama" required autocomplete="current-password">
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted small">Password Baru *</label>
                    <input type="password" class="form-control" name="password_baru" required minlength="6" autocomplete="new-password">
                </div>
                <div class="mb-4">
                    <label class="form-label text-muted small">Konfirmasi Password Baru *</label>
                    <input type="password" class="form-control" name="password_konfirmasi" required minlength="6" autocomplete="new-password">
                </div>
                <button type="submit" class="btn btn-teal px-4 py-2 fw-semibold">Simpan Password Baru</button>
                <a href="<?= base_url('dashboard') ?>" class="btn btn-secondary px-4 py-2 ms-2">Batal</a>
            </form>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
