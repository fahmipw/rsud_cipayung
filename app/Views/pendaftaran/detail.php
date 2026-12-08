<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftaran | Fahmi-Klinik</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0d9488;
            --bg-base: #f8fafc;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-base);
        }

        .main-header {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
        }

        .custom-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
        }

        .print-only {
            display: none;
        }

        /* Cetak: bukti pendaftaran dicetak sebagai struk ringkas di bagian
           atas halaman, bukan 1 halaman penuh. Elemen layar (header,
           tombol, form edit) disembunyikan; banner poli & badge status
           dipaksa hitam-putih karena browser tidak mencetak background
           (teks putih di atas latar berwarna jadi tidak terbaca). */
        @media print {
            @page {
                size: A4;
                margin: 12mm;
            }

            body {
                background: #fff !important;
            }

            .no-print {
                display: none !important;
            }

            .print-only {
                display: block !important;
            }

            main.container {
                margin: 0 !important;
                padding: 0 !important;
                max-width: none !important;
            }

            main .row {
                margin: 0 !important;
            }

            main .col-lg-8 {
                flex: 0 0 100% !important;
                max-width: 560px !important;
                margin: 0 auto !important;
                padding: 0 !important;
            }

            .custom-card {
                box-shadow: none !important;
                border: 1px solid #000 !important;
                border-radius: 8px !important;
                padding: 14px 18px !important;
            }

            .custom-card .text-center.mb-5 {
                margin-bottom: 10px !important;
                padding-bottom: 8px !important;
            }

            .custom-card h3 {
                font-size: 16pt !important;
                margin-top: 0 !important;
            }

            .custom-card .display-3 {
                font-size: 40pt !important;
                line-height: 1 !important;
                color: #000 !important;
            }

            .custom-card .badge {
                background: #fff !important;
                color: #000 !important;
                border: 1px solid #000 !important;
            }

            .custom-card .bg-light {
                background: #fff !important;
                border: 1px solid #999 !important;
                padding: 10px 12px !important;
                margin-bottom: 10px !important;
            }

            .custom-card .bg-light .fs-5 {
                font-size: 11pt !important;
            }

            .poli-banner {
                background: #fff !important;
                color: #000 !important;
                border: 1px solid #000 !important;
                padding: 10px !important;
            }

            .poli-banner h6,
            .poli-banner h2 {
                color: #000 !important;
            }

            .poli-banner h2 {
                font-size: 16pt !important;
            }

            .custom-card .border.rounded-4.p-4.mt-4 {
                padding: 10px 12px !important;
                margin-top: 10px !important;
            }

            .text-muted {
                color: #555 !important;
            }

            .text-primary {
                color: #000 !important;
            }
        }
    </style>
</head>

<body class="admin-layout">
    <?= $this->include('partials/admin_sidebar') ?>

    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="custom-card p-5">
                    <div class="text-center mb-5 border-bottom pb-4">
                        <i class="bi bi-file-medical text-teal display-1 no-print" style="color: var(--primary-color);"></i>
                        <h3 class="fw-bold mt-3 mb-1">Bukti Pendaftaran Pasien</h3>
                        <p class="text-muted">Fahmi - Klinik</p>
                    </div>

                    <div class="row mb-4">
                        <div class="col-sm-6 mb-3">
                            <small class="text-muted text-uppercase fw-semibold">No Pendaftaran</small>
                            <h5 class="fw-bold"><?= esc($pendaftaran['no_pendaftaran']) ?></h5>
                        </div>
                        <div class="col-sm-6 mb-3 text-sm-end">
                            <small class="text-muted text-uppercase fw-semibold">Waktu Pendaftaran</small>
                            <h5 class="fw-bold"><?= date('d M Y H:i', strtotime($pendaftaran['tanggal_pendaftaran'])) ?>
                            </h5>
                        </div>
                    </div>

                    <div class="text-center mb-4">
                        <small class="text-muted text-uppercase fw-semibold">Nomor Antrian</small>
                        <div class="display-3 fw-bold" style="color: var(--primary-color);"><?= esc($pendaftaran['nomor_tampil'] ?? '—') ?></div>
                        <?php
                        $statusLabel = ['menunggu' => 'Menunggu', 'dipanggil' => 'Dipanggil', 'diperiksa' => 'Diperiksa', 'terlewat' => 'Terlewat', 'selesai' => 'Selesai', 'batal' => 'Batal'];
                        $statusClass = ['menunggu' => 'bg-warning text-dark', 'dipanggil' => 'bg-primary', 'diperiksa' => 'bg-info text-dark', 'terlewat' => 'bg-danger', 'selesai' => 'bg-success', 'batal' => 'bg-secondary'];
                        $status = $pendaftaran['status'] ?? 'menunggu';
                        ?>
                        <span class="badge <?= $statusClass[$status] ?? 'bg-secondary' ?> rounded-pill px-3 py-2"><?= $statusLabel[$status] ?? esc($status) ?></span>
                    </div>

                    <div class="bg-light rounded-4 p-4 mb-4 border">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <small class="text-muted">Nama Pasien</small>
                                <div class="fw-bold fs-5"><?= esc($pendaftaran['nama_pasien']) ?></div>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">No. Rekam Medis (RM)</small>
                                <div class="fw-bold fs-5 text-primary"><?= esc($pendaftaran['no_rm']) ?></div>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">NIK</small>
                                <div class="fw-semibold"><?= esc($pendaftaran['nik'] ?? '-') ?></div>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">Jenis Kelamin</small>
                                <div class="fw-semibold">
                                    <?= $pendaftaran['jenis_kelamin'] == 'L' ? 'Laki-Laki' : 'Perempuan' ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">Tanggal Lahir</small>
                                <div class="fw-semibold"><?= esc($pendaftaran['tanggal_lahir'] ?? '-') ?></div>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">No. HP</small>
                                <div class="fw-semibold"><?= esc($pendaftaran['no_hp'] ?? '-') ?></div>
                            </div>
                            <?php if (!empty($pendaftaran['keluhan'])): ?>
                                <div class="col-12">
                                    <small class="text-muted">Keluhan</small>
                                    <div class="fw-semibold"><?= nl2br(esc($pendaftaran['keluhan'])) ?></div>
                                </div>
                            <?php endif; ?>
                            <div class="col-md-6">
                                <small class="text-muted">Alergi</small>
                                <div class="fw-semibold <?= !empty($pendaftaran['alergi']) ? 'text-danger' : '' ?>"><?= !empty($pendaftaran['alergi']) ? esc($pendaftaran['alergi']) : 'Tidak ada' ?></div>
                            </div>
                            <div class="col-12">
                                <small class="text-muted">Alamat</small>
                                <div class="fw-semibold"><?= nl2br(esc($pendaftaran['alamat'] ?? '-')) ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="border rounded-4 p-4 text-center poli-banner"
                        style="background: linear-gradient(135deg, #0f766e 0%, #0d9488 100%); color: white;">
                        <h6 class="text-white-50 text-uppercase letter-spacing-1 mb-1">Tujuan Pemeriksaan</h6>
                        <h2 class="fw-bold mb-0"><?= esc($pendaftaran['nama_poliklinik']) ?></h2>
                    </div>

                    <!-- Rekam medis SOAP: terisi dari Ruang Dokter saat Selesai Periksa -->
                    <?php if (!empty($pemeriksaan)): ?>
                        <div class="border rounded-4 p-4 mt-4 text-start">
                            <h6 class="fw-bold mb-3"><i class="bi bi-clipboard2-pulse"></i> Rekam Medis (SOAP)</h6>
                            <p class="mb-2"><i class="bi bi-person-badge me-1"></i>Diperiksa oleh: <strong><?= esc($pemeriksaan['nama_dokter']) ?></strong>
                                <span class="text-muted small ms-2"><?= date('d M Y H:i', strtotime($pemeriksaan['created_at'])) ?></span>
                            </p>
                            <div class="row g-3 small">
                                <div class="col-md-6">
                                    <div class="fw-bold">S — Subjektif (Keluhan)</div>
                                    <div><?= nl2br(esc($pemeriksaan['soap_s'] ?? '-')) ?></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="fw-bold">O — Objektif (Tanda Vital &amp; Fisik)</div>
                                    <div><?= nl2br(esc($pemeriksaan['soap_o'] ?? '-')) ?></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="fw-bold">A — Asesmen / Diagnosis</div>
                                    <div class="fw-semibold"><?= esc($pemeriksaan['soap_a']) ?></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="fw-bold">P — Plan &amp; Resep</div>
                                    <div><?= nl2br(esc($pemeriksaan['soap_p'] ?? '-')) ?></div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Catatan pemeriksaan: terisi saat status menjadi Selesai -->
                    <div class="border rounded-4 p-4 mt-4 text-start">
                        <h6 class="fw-bold mb-3"><i class="bi bi-clipboard2-pulse"></i> Catatan Pemeriksaan</h6>
                        <?php if (!empty($pendaftaran['dokter_pemeriksa'])): ?>
                            <p class="mb-2"><i class="bi bi-person-badge me-1"></i>Diperiksa oleh: <strong><?= esc($pendaftaran['dokter_pemeriksa']) ?></strong></p>
                        <?php endif; ?>
                        <?php if (!empty($pendaftaran['catatan_pemeriksaan'])): ?>
                            <p class="mb-3"><?= nl2br(esc($pendaftaran['catatan_pemeriksaan'])) ?></p>
                        <?php else: ?>
                            <p class="text-muted mb-3">Belum ada catatan pemeriksaan.</p>
                        <?php endif; ?>
                        <?php if (($pendaftaran['status'] ?? '') === 'selesai'): ?>
                            <div class="catatan-edit no-print">
                                <label class="form-label small mb-1" for="inputDokter">Dokter pemeriksa <span class="text-danger">*</span></label>
                                <input type="text" class="form-control mb-2" id="inputDokter" maxlength="100" placeholder="Contoh: dr. Sari Wijaya" value="<?= esc($pendaftaran['dokter_pemeriksa'] ?? '') ?>">
                                <textarea class="form-control mb-2" id="inputCatatan" rows="3" placeholder="Diagnosa / tindakan / obat"><?= esc($pendaftaran['catatan_pemeriksaan'] ?? '') ?></textarea>
                                <button type="button" class="btn btn-teal btn-sm rounded-pill px-3" id="btnSimpanCatatan" style="background-color: var(--primary-color); color: white;">Simpan Catatan</button>
                                <span id="catatanMsg" class="small text-muted ms-2"></span>
                            </div>
                        <?php else: ?>
                            <p class="text-muted small mb-0 no-print">Catatan bisa diisi setelah status pendaftaran menjadi Selesai.</p>
                        <?php endif; ?>
                    </div>

                    <div class="text-center mt-5 no-print">
                        <?php if (in_array($pendaftaran['status'] ?? '', ['menunggu', 'dipanggil', 'terlewat'], true)): ?>
                            <a href="<?= base_url('pendaftaran/tiket') ?>/<?= $pendaftaran['id'] ?>" target="_blank" class="btn btn-primary rounded-pill px-4 shadow-sm me-2" style="background-color: var(--primary-color); border-color: var(--primary-color);">
                                <i class="bi bi-printer me-2"></i> Cetak Tiket Antrean
                            </a>
                        <?php endif; ?>
                        <a href="<?= base_url('pendaftaran/bukti') ?>/<?= $pendaftaran['id'] ?>" target="_blank" class="btn btn-primary rounded-pill px-4 shadow-sm me-2" style="background-color: var(--primary-color); border-color: var(--primary-color);">
                            <i class="bi bi-file-earmark-text me-2"></i> Bukti Pendaftaran
                        </a>
                        <button onclick="window.print()" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm">
                            <i class="bi bi-printer me-2"></i> Cetak Halaman Ini
                        </button>
                    </div>

                    <!-- Hanya tampil saat mencetak -->
                    <div class="print-only text-center mt-3 small">
                        <p class="mb-0">Simpan bukti ini dan tunjukkan saat nomor antrian dipanggil.</p>
                        <p class="text-muted mb-0">Dicetak: <?= date('d M Y H:i') ?></p>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script>
        const CSRF_TOKEN = '<?= csrf_hash() ?>';
        const btnCatatan = document.getElementById('btnSimpanCatatan');
        if (btnCatatan) {
            btnCatatan.addEventListener('click', async () => {
                const msg = document.getElementById('catatanMsg');
                msg.textContent = 'Menyimpan...';
                try {
                    let res = await fetch('<?= base_url("pendaftaran/catatan") ?>/<?= $pendaftaran['id'] ?>', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                        body: JSON.stringify({
                            catatan_pemeriksaan: document.getElementById('inputCatatan').value,
                            dokter_pemeriksa: document.getElementById('inputDokter').value
                        })
                    });
                    let result = await res.json();
                    if (!res.ok) {
                        msg.textContent = result.message || 'Gagal menyimpan catatan.';
                        return;
                    }
                    location.reload();
                } catch (e) {
                    msg.textContent = 'Terjadi kesalahan sistem.';
                }
            });
        }
    </script>
</body>

</html>