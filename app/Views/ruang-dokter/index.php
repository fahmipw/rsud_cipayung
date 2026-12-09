<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Dokter | Fahmi-Klinik</title>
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

        .antrian-number {
            font-size: 1.6rem;
            font-weight: 700;
            line-height: 1;
            color: var(--primary-color);
        }

        .banner-pasien {
            background: linear-gradient(135deg, #0f766e 0%, #0d9488 100%);
            color: white;
            border-radius: 16px 16px 0 0;
        }
    </style>
</head>

<body class="<?= ($modeDokter ?? false) ? '' : 'admin-layout' ?>">
    <?php if ($modeDokter ?? false): ?>
        <?= $this->include('partials/dokter_nav') ?>
    <?php else: ?>
        <?= $this->include('partials/admin_sidebar') ?>
    <?php endif; ?>

    <?php
    // Mode dokter: semua aksi ke /dokter/ruang, tanpa dropdown ganti dokter.
    $modeDokter = $modeDokter ?? false;
    $aksiRuang  = $modeDokter ? 'dokter/ruang' : 'ruang-dokter';
    $urlResep   = $modeDokter ? 'dokter/ruang/resep' : 'pemeriksaan/resep';
    ?>
    <main class="container my-5">
        <!-- Header: pilih dokter bertugas -->
        <div class="custom-card p-4 mb-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <span class="rounded-3 d-flex align-items-center justify-content-center text-white"
                        style="width: 48px; height: 48px; background-color: var(--primary-color); font-size: 1.4rem;">
                        <i class="bi bi-stethoscope"></i>
                    </span>
                    <div>
                        <?php if ($dokter): ?>
                            <h5 class="fw-bold mb-0"><?= esc($dokter['nama_dokter']) ?></h5>
                            <div class="text-muted small">
                                <?= esc($dokter['spesialisasi']) ?>
                                <?php if ($poli): ?>
                                    · <?= esc($poli['nama']) ?>
                                    <?php if (!empty($dokter['ruangan'])): ?> · <?= esc($dokter['ruangan']) ?><?php endif; ?>
                                <?php endif; ?>
                                <?php if ($jadwalHariIni): ?>
                                    <br><span class="text-success fw-semibold"><i class="bi bi-clock"></i> Jadwal hari ini (<?= esc($hariIni) ?>): <?= substr($jadwalHariIni['jam_mulai'], 0, 5) ?>–<?= substr($jadwalHariIni['jam_selesai'], 0, 5) ?> WIB</span>
                                <?php else: ?>
                                    <br><span class="text-warning fw-semibold"><i class="bi bi-exclamation-circle"></i> Tidak praktik hari ini (<?= esc($hariIni) ?>)</span>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <h5 class="fw-bold mb-0">Ruang Dokter</h5>
                            <div class="text-muted small">Belum ada dokter aktif.</div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if (! $modeDokter): ?>
                <form method="get" action="<?= base_url('ruang-dokter') ?>" class="d-flex align-items-center gap-2">
                    <label class="form-label small fw-semibold mb-0 text-nowrap" for="selectDokter">Ganti Dokter:</label>
                    <select class="form-select" id="selectDokter" name="dokter_id" onchange="this.form.submit()" style="min-width: 220px;">
                        <?php foreach ($dokters as $d): ?>
                            <option value="<?= $d['id'] ?>" <?= $dokter && $d['id'] == $dokter['id'] ? 'selected' : '' ?>><?= esc($d['nama_dokter']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
                <?php endif; ?>
            </div>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <?php if ($dokter && empty($dokter['kode_poliklinik'])): ?>
            <div class="custom-card p-5 text-center">
                <i class="bi bi-exclamation-triangle display-4 text-warning d-block mb-3"></i>
                <h5 class="fw-bold">Dokter belum ditautkan ke poliklinik</h5>
                <?php if ($modeDokter): ?>
                    <p class="text-muted">Minta admin menautkan Anda ke poliklinik dan ruangan di menu <strong>Dokter</strong> supaya antrean polinya tampil di sini.</p>
                <?php else: ?>
                    <p class="text-muted">Tautkan <?= esc($dokter['nama_dokter']) ?> ke poliklinik dan ruangan di menu <strong>Dokter</strong> supaya antrean polinya tampil di sini.</p>
                    <a href="<?= base_url('dokter') ?>" class="btn btn-teal px-4">Buka Menu Dokter</a>
                <?php endif; ?>
            </div>
        <?php elseif ($dokter): ?>
            <div class="row g-4">
                <!-- Kolom kiri: antrean menunggu + selesai hari ini -->
                <div class="col-lg-4">
                    <div class="custom-card p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0"><i class="bi bi-people text-teal"></i> Antrean Menunggu (<?= count($menunggu) ?>)</h6>
                            <?php if (!empty($menunggu) && empty($aktif)): ?>
                                <form action="<?= base_url($aksiRuang . '/panggil-berikutnya') ?>" method="post" class="d-inline">
                                    <?= csrf_field() ?>
                                    <?php if (! $modeDokter): ?><input type="hidden" name="dokter_id" value="<?= $dokter['id'] ?>"><?php endif; ?>
                                    <button type="submit" class="btn btn-sm btn-teal rounded-pill px-3 text-nowrap">
                                        <i class="bi bi-megaphone"></i> Panggil Berikutnya
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                        <?php if (empty($menunggu)): ?>
                            <div class="text-center text-muted small py-4 border rounded-3" style="border-style: dashed !important;">Belum ada pasien menunggu di antrean Anda.</div>
                        <?php else: ?>
                            <?php foreach ($menunggu as $i => $item): ?>
                                <div class="border rounded-3 p-3 mb-2 d-flex justify-content-between align-items-center gap-2" style="<?= $i === 0 ? 'border-color: #99f6e4 !important; background-color: #f0fdfa;' : '' ?>">
                                    <div>
                                        <div>
                                            <span class="fw-bold" style="color: var(--primary-color);"><?= esc($item['nomor_tampil'] ?? '—') ?></span>
                                            <?php if (!empty($item['prioritas'])): ?>
                                                <span class="badge rounded-pill ms-1" style="background-color: #fef3c7; color: #92400e;">Prioritas</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="fw-semibold"><?= esc($item['nama_pasien']) ?></div>
                                        <div class="small text-muted">RM: <?= esc($item['no_rm']) ?></div>
                                        <?php if (!empty($item['keluhan'])): ?>
                                            <div class="small text-muted">Keluhan: <?= esc($item['keluhan']) ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (empty($aktif)): ?>
                                        <form action="<?= base_url($aksiRuang . '/mulai-periksa') ?>/<?= $item['id'] ?>" method="post" class="d-inline flex-shrink-0">
                                            <?= csrf_field() ?>
                                            <?php if (! $modeDokter): ?><input type="hidden" name="dokter_id" value="<?= $dokter['id'] ?>"><?php endif; ?>
                                            <button type="submit" class="btn btn-sm btn-dark rounded-pill px-3">Periksa</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <div class="custom-card p-4">
                        <h6 class="fw-bold mb-3"><i class="bi bi-check-circle text-teal"></i> Selesai Diperiksa Hari Ini (<?= $total ?? count($selesaiHari) ?>)</h6>
                        <?php if (empty($selesaiHari)): ?>
                            <p class="text-muted small mb-0">Belum ada pasien selesai hari ini.</p>
                        <?php else: ?>
                            <?php foreach ($selesaiHari as $s): ?>
                                <div class="border rounded-3 p-3 mb-2 small" style="background-color: #f8fafc;">
                                    <div class="d-flex justify-content-between fw-bold">
                                        <span><?= esc($s['nomor_tampil'] ?? '—') ?> — <?= esc($s['nama_pasien']) ?></span>
                                        <span class="text-success"><?= date('H:i', strtotime($s['updated_at'])) ?> WIB</span>
                                    </div>
                                    <div class="text-muted mt-1">Diagnosa: <strong class="text-dark"><?= esc($s['diagnosis'] ?? '-') ?></strong></div>
                                    <?php if (!empty($s['pemeriksaan']['soap_p'])): ?>
                                        <div class="mt-2">
                                            <a href="<?= base_url($urlResep . '/' . (int) $s['pemeriksaan']['id']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                                <i class="bi bi-printer"></i> Resep
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <?= $this->include('partials/pager') ?>
                    </div>
                </div>

                <!-- Kolom kanan: pasien aktif + form SOAP -->
                <div class="col-lg-8">
                    <?php if (empty($aktif)): ?>
                        <div class="custom-card p-5 text-center d-flex flex-column align-items-center justify-content-center" style="min-height: 420px;">
                            <span class="rounded-3 d-flex align-items-center justify-content-center mb-3"
                                style="width: 64px; height: 64px; background-color: #f1f5f9; color: #94a3b8; font-size: 1.8rem;">
                                <i class="bi bi-clipboard-check"></i>
                            </span>
                            <h5 class="fw-bold">Ruang Periksa Siap</h5>
                            <p class="text-muted" style="max-width: 420px;">Belum ada pasien yang sedang diperiksa saat ini. Klik tombol <strong>Panggil Berikutnya</strong> untuk memulai sesi konsultasi.</p>
                            <?php if (!empty($menunggu)): ?>
                                <form action="<?= base_url($aksiRuang . '/panggil-berikutnya') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <?php if (! $modeDokter): ?><input type="hidden" name="dokter_id" value="<?= $dokter['id'] ?>"><?php endif; ?>
                                    <button type="submit" class="btn btn-teal px-4 py-2 fw-semibold">
                                        <i class="bi bi-megaphone"></i> Panggil Pasien Berikutnya (<?= esc($menunggu[0]['nomor_tampil'] ?? '—') ?>)
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="custom-card overflow-hidden">
                            <!-- Banner pasien aktif -->
                            <div class="banner-pasien p-4">
                                <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
                                    <div>
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <span class="badge bg-white fw-bold px-3 py-2" style="color: var(--primary-color); font-size: 1rem;"><?= esc($aktif['nomor_tampil'] ?? '—') ?></span>
                                            <span class="badge rounded-pill px-3 py-2" style="background-color: rgba(255,255,255,0.2);"><?= $aktif['status'] === 'diperiksa' ? 'Diperiksa' : 'Dipanggil' ?></span>
                                        </div>
                                        <h4 class="fw-bold mb-0"><?= esc($aktif['nama_pasien']) ?> <span class="fw-normal fs-6 opacity-75">(<?= esc($aktif['no_rm']) ?>)</span></h4>
                                    </div>
                                    <div class="d-flex align-items-start gap-2">
                                        <button type="button" class="btn btn-sm btn-light rounded-pill px-3" onclick="panggilUlang('<?= esc($aktif['kode_poliklinik']) ?>')">
                                            <i class="bi bi-volume-up"></i> Panggil Ulang
                                        </button>
                                        <?php if ($aktif['status'] === 'dipanggil'): ?>
                                            <form action="<?= base_url($aksiRuang . '/mulai-periksa') ?>/<?= $aktif['id'] ?>" method="post" class="d-inline">
                                                <?= csrf_field() ?>
                                                <?php if (! $modeDokter): ?><input type="hidden" name="dokter_id" value="<?= $dokter['id'] ?>"><?php endif; ?>
                                                <button type="submit" class="btn btn-sm btn-warning rounded-pill px-3 fw-bold">Mulai Periksa</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Ringkasan pasien -->
                            <div class="p-4 border-bottom" style="background-color: #f8fafc;">
                                <div class="row g-3 small">
                                    <div class="col-md-6">
                                        <div class="bg-white border rounded-3 p-3 h-100">
                                            <div class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">No. HP</div>
                                            <div class="fw-semibold"><?= esc($aktif['no_hp'] ?? '-') ?></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="bg-white border rounded-3 p-3 h-100">
                                            <div class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Alergi</div>
                                            <div class="fw-semibold <?= !empty($aktif['alergi']) ? 'text-danger' : '' ?>"><?= !empty($aktif['alergi']) ? esc($aktif['alergi']) : 'Tidak ada' ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Riwayat kunjungan sebelumnya -->
                            <?php $riwayatSebelumnya = $riwayatSebelumnya ?? []; $riwayatSebelumnyaTotal = $riwayatSebelumnyaTotal ?? 0; ?>
                            <div class="px-4 pt-3">
                                <button type="button" class="btn btn-sm btn-link text-decoration-none text-teal fw-bold p-0" data-bs-toggle="collapse" data-bs-target="#riwayatSebelumnya" aria-expanded="true">
                                    <i class="bi bi-clock-history"></i> Riwayat Kunjungan Sebelumnya (<?= (int) $riwayatSebelumnyaTotal ?>)
                                    <i class="bi bi-chevron-down small"></i>
                                </button>
                                <div class="collapse show mt-2" id="riwayatSebelumnya">
                                    <?php if (empty($riwayatSebelumnya)): ?>
                                        <p class="text-muted small mb-2">Belum ada kunjungan sebelumnya.</p>
                                    <?php else: ?>
                                        <?php foreach ($riwayatSebelumnya as $rw): ?>
                                            <div class="border rounded-3 p-2 px-3 mb-2 small" style="background-color: #f8fafc;">
                                                <div class="d-flex flex-wrap justify-content-between gap-2">
                                                    <span class="fw-bold"><?= $rw['tanggal_pendaftaran'] ? date('d M Y', strtotime($rw['tanggal_pendaftaran'])) : '-' ?> · <?= esc($rw['nama_poliklinik'] ?? '-') ?></span>
                                                    <span class="text-muted"><?= esc($rw['dokter_pemeriksa'] ?? '-') ?></span>
                                                </div>
                                                <div class="mt-1">Diagnosis: <strong><?= esc($rw['diagnosis'] ?? '-') ?></strong></div>
                                                <?php if (!empty($rw['pemeriksaan']['soap_s']) || !empty($rw['pemeriksaan']['soap_p'])): ?>
                                                    <details class="mt-1">
                                                        <summary class="text-teal" style="cursor: pointer;">Lihat keluhan &amp; resep</summary>
                                                        <?php if (!empty($rw['pemeriksaan']['soap_s'])): ?>
                                                            <div class="text-muted mt-1">Keluhan: <?= esc($rw['pemeriksaan']['soap_s']) ?></div>
                                                        <?php endif; ?>
                                                        <?php if (!empty($rw['pemeriksaan']['soap_p'])): ?>
                                                            <div class="text-muted mt-1">Resep: <?= esc($rw['pemeriksaan']['soap_p']) ?></div>
                                                        <?php endif; ?>
                                                    </details>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                        <?php if ($riwayatSebelumnyaTotal > count($riwayatSebelumnya)): ?>
                                            <p class="text-muted small mb-2">dan <?= (int) ($riwayatSebelumnyaTotal - count($riwayatSebelumnya)) ?> kunjungan sebelumnya.</p>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Form SOAP -->
                            <form action="<?= base_url($aksiRuang . '/selesai-periksa') ?>/<?= $aktif['id'] ?>" method="post" class="p-4">
                                <?= csrf_field() ?>
                                <?php if (! $modeDokter): ?><input type="hidden" name="dokter_id" value="<?= $dokter['id'] ?>"><?php endif; ?>
                                <h6 class="fw-bold mb-3"><i class="bi bi-clipboard2-pulse text-teal"></i> Catatan Medis (SOAP) &amp; Resep</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">S — Subjektif (Keluhan) *</label>
                                        <textarea class="form-control" name="soap_s" rows="2" required placeholder="Keluhan detail pasien..."></textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">O — Objektif (Tanda Vital &amp; Fisik)</label>
                                        <textarea class="form-control" name="soap_o" rows="2" placeholder="TD: 120/80 mmHg, Nadi: 80x/mnt, Suhu: 36.7°C..."></textarea>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label text-muted small">A — Asesmen / Diagnosis *</label>
                                        <input type="text" class="form-control" name="soap_a" required placeholder="Contoh: Common Cold / Dyspepsia Fungsional">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label text-muted small">P — Plan, Tindakan &amp; Resep Obat</label>
                                        <textarea class="form-control" name="soap_p" rows="3" placeholder="Tuliskan resep obat, dosis, dan edukasi pasien..."></textarea>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 mt-4">
                                    <button type="submit" class="btn btn-success px-4 py-2 fw-semibold rounded-3">
                                        <i class="bi bi-check-circle"></i> Simpan Rekam Medis &amp; Selesaikan Konsultasi
                                    </button>
                                </div>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const CSRF_TOKEN = '<?= csrf_hash() ?>';
        if (typeof Swal === 'undefined') {
            window.Swal = { fire: (o) => { const t = (typeof o === 'object' && o) ? (o.title || o.text || '') : o; if (t) alert(t); return Promise.resolve({ isConfirmed: true }); } };
        }

        // Panggil ulang nomor yang sedang aktif (pakai endpoint loket).
        async function panggilUlang(kodePoli) {
            try {
                let res = await fetch('<?= base_url(($modeDokter ?? false) ? "dokter/ruang/panggil-ulang" : "pendaftaran/panggil-ulang") ?>/' + kodePoli, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': CSRF_TOKEN }
                });
                let result = await res.json();
                Swal.fire(res.ok ? 'Memanggil Ulang' : 'Info', result.message, res.ok ? 'success' : 'info');
            } catch (e) {
                Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
            }
        }
    </script>
</body>

</html>
