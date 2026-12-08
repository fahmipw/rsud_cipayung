<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kios Mandiri | Fahmi-Klinik</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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
            min-height: 100vh;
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

        .custom-card {
            background: #ffffff;
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
        }

        /* Tombol poli besar, ramah sentuhan tablet di depan loket */
        .poli-btn {
            border: 2px solid #e2e8f0;
            border-radius: 20px;
            background: #ffffff;
            padding: 28px 20px;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.15s, box-shadow 0.15s, transform 0.15s;
            height: 100%;
        }

        .poli-btn:hover {
            border-color: var(--primary-color);
            box-shadow: 0 12px 28px -8px rgba(13, 148, 136, 0.3);
            transform: translateY(-2px);
        }

        .poli-btn.terpilih {
            border-color: var(--primary-color);
            background: #f0fdfa;
            box-shadow: 0 12px 28px -8px rgba(13, 148, 136, 0.35);
        }

        .poli-huruf {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background-color: var(--primary-color);
            color: #fff;
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .form-control, .form-select {
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 1.05rem;
        }

        .cari-pasien-item {
            cursor: pointer;
            padding: 10px 12px;
            border-bottom: 1px solid #f1f5f9;
        }

        .cari-pasien-item:hover {
            background-color: #f0fdfa;
        }

        .cari-pasien-item:last-child {
            border-bottom: none;
        }
    </style>
</head>

<body>
    <header class="bg-white border-bottom shadow-sm sticky-top">
        <div class="container py-3 d-flex align-items-center gap-2">
            <span class="d-flex align-items-center justify-content-center text-white rounded-3" style="width: 40px; height: 40px; background-color: var(--primary-color);">
                <i class="bi bi-heart-pulse fs-5"></i>
            </span>
            <div>
                <div class="fw-bold fs-5 lh-1">FAHMI-KLINIK</div>
                <small class="text-muted" style="letter-spacing: 0.2em;">KIOS MANDIRI</small>
            </div>
            <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary rounded-pill px-3 ms-auto">
                <i class="bi bi-house"></i> Beranda
            </a>
        </div>
    </header>

    <main class="container my-4 my-md-5">
        <!-- Langkah 1: pilih poliklinik -->
        <div id="langkahPoli">
            <div class="text-center mb-4">
                <h2 class="fw-bold">Pilih Poliklinik Tujuan</h2>
                <p class="text-muted">Sentuh salah satu poli di bawah ini untuk mengambil nomor antrean.</p>
            </div>
            <?php if (empty($polis)): ?>
                <div class="alert alert-warning text-center">Belum ada poliklinik aktif. Silakan hubungi petugas loket.</div>
            <?php else: ?>
                <div class="row g-3 g-md-4">
                    <?php foreach ($polis as $p): ?>
                        <div class="col-6 col-md-4">
                            <div class="poli-btn" data-kode="<?= esc($p['kode']) ?>" data-nama="<?= esc($p['nama']) ?>" role="button" tabindex="0">
                                <div class="poli-huruf"><?= esc($huruf[$p['kode']] ?? '•') ?></div>
                                <div class="fw-bold fs-5"><?= esc($p['nama']) ?></div>
                                <div class="text-muted small mt-1">
                                    <?= ($menunggu[$p['kode']] ?? 0) > 0 ? ($menunggu[$p['kode']] . ' pasien menunggu') : 'Belum ada yang menunggu' ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Langkah 2: isi data pasien -->
        <div id="langkahForm" style="display:none;">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="custom-card p-4 p-md-5">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <h4 class="fw-bold mb-0"><i class="bi bi-person-plus" style="color: var(--primary-color);"></i> Data Pasien</h4>
                            <button type="button" class="btn btn-outline-secondary rounded-pill btn-sm" id="btnGantiPoli">Ganti Poli</button>
                        </div>
                        <p class="text-muted">Poliklinik tujuan: <strong id="poliTerpilihNama"></strong></p>

                        <!-- Cari pasien terdaftar supaya data tidak diketik ulang -->
                        <div class="mb-3">
                            <label class="form-label text-muted small">Cari Pasien Terdaftar</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="cariPasien" placeholder="Nama / No. RM / NIK" autocomplete="off">
                                <button type="button" class="btn btn-outline-secondary" id="btnPasienBaru">Pasien Baru</button>
                            </div>
                            <div id="hasilCariPasien" class="border rounded-3 mt-1 bg-white shadow-sm" style="display:none; max-height: 220px; overflow-y: auto;"></div>
                            <div id="pasienTerpilih" class="alert alert-success py-2 px-3 mt-2 mb-0" style="display:none;">
                                <i class="bi bi-check-circle me-1"></i><span id="pasienTerpilihNama"></span>
                                <button type="button" class="btn btn-link btn-sm p-0 ms-2" id="btnBatalPilih">Ganti pasien</button>
                            </div>
                        </div>

                        <form id="formKios">
                            <input type="hidden" name="nik" id="inputNik">
                            <input type="hidden" name="kode_poliklinik" id="inputKodePoli">
                            <div class="mb-3">
                                <label class="form-label text-muted small">No. Rekam Medis</label>
                                <input type="text" class="form-control" name="no_rm" id="inputNoRm" placeholder="Kosong = dibuat otomatis (RM-XXXXX)">
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small">Nama Pasien *</label>
                                <input type="text" class="form-control" name="nama_pasien" id="inputNama" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small">NIK (16 digit) *</label>
                                <input type="text" class="form-control" id="inputNikTampil" maxlength="16" inputmode="numeric" placeholder="3171xxxxxxxxxxxx" required>
                                <div class="form-text">NIK dipakai untuk menghubungkan pendaftaran dengan data pasien dan portal pasien.</div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted small">Tanggal Lahir *</label>
                                    <input type="date" class="form-control" name="tanggal_lahir" id="inputTglLahir" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted small">Jenis Kelamin</label>
                                    <select class="form-select" name="jenis_kelamin" id="inputJk">
                                        <option value="L">Laki-Laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small">Alamat *</label>
                                <textarea class="form-control" name="alamat" id="inputAlamat" rows="2" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small">No. HP</label>
                                <input type="text" class="form-control" name="no_hp" id="inputHp" placeholder="Contoh: 0812-3456-7890">
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small">Alergi</label>
                                <input type="text" class="form-control" name="alergi" id="inputAlergi" placeholder="Contoh: Alergi penisilin (kosongkan bila tidak ada)">
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small">Keluhan</label>
                                <textarea class="form-control" name="keluhan" id="inputKeluhan" rows="2" placeholder="Contoh: Demam sejak kemarin"></textarea>
                            </div>
                            <div class="mb-4">
                                <div class="form-check border rounded-3 p-3" style="background-color: #fffbeb; border-color: #fde68a !important;">
                                    <input class="form-check-input" type="checkbox" name="prioritas" value="1" id="inputPrioritas">
                                    <label class="form-check-label fw-semibold" for="inputPrioritas">Jalur Prioritas</label>
                                    <div class="form-text">Centang untuk lansia (≥60 thn), ibu hamil, atau disabilitas. Pasien prioritas dipanggil lebih dulu dari pasien reguler.</div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-teal w-100 py-3 fw-bold fs-5 shadow-sm">Ambil Nomor Antrean</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="text-center text-muted small py-4">
        Halaman ini tidak perlu login &mdash; kios mandiri Fahmi-Klinik.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const CSRF_TOKEN = '<?= csrf_hash() ?>';
        if (typeof Swal === 'undefined') {
            window.Swal = {
                fire: (o) => { const t = (typeof o === 'object' && o) ? (o.title || o.text || '') : o; if (t) alert(t); return Promise.resolve({ isConfirmed: true }); }
            };
        }

        function escapeHtml(text) {
            if (text === null || text === undefined) return '';
            return text.toString()
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        // ---- Langkah 1: pilih poli ----
        const langkahPoli = document.getElementById('langkahPoli');
        const langkahForm = document.getElementById('langkahForm');
        document.querySelectorAll('.poli-btn').forEach(function (btn) {
            const pilih = function () {
                document.querySelectorAll('.poli-btn').forEach(function (b) { b.classList.remove('terpilih'); });
                btn.classList.add('terpilih');
                document.getElementById('inputKodePoli').value = btn.dataset.kode;
                document.getElementById('poliTerpilihNama').textContent = btn.dataset.nama;
                langkahPoli.style.display = 'none';
                langkahForm.style.display = 'block';
                window.scrollTo({ top: 0, behavior: 'smooth' });
            };
            btn.addEventListener('click', pilih);
            btn.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); pilih(); } });
        });
        document.getElementById('btnGantiPoli').addEventListener('click', function () {
            langkahForm.style.display = 'none';
            langkahPoli.style.display = 'block';
        });

        // ---- Cari pasien & isi otomatis form ----
        let cariTimer = null;
        const inputCari = document.getElementById('cariPasien');
        const hasilCari = document.getElementById('hasilCariPasien');

        inputCari.addEventListener('input', () => {
            clearTimeout(cariTimer);
            const q = inputCari.value.trim();
            if (q.length < 2) { hasilCari.style.display = 'none'; return; }
            cariTimer = setTimeout(async () => {
                let res = await fetch('<?= base_url("kios/cari-pasien") ?>?q=' + encodeURIComponent(q));
                let result = await res.json();
                if (!result.data || result.data.length === 0) {
                    hasilCari.innerHTML = '<div class="p-3 text-muted small">Pasien tidak ditemukan. Klik "Pasien Baru" untuk mendaftar sebagai pasien baru.</div>';
                } else {
                    hasilCari.innerHTML = result.data.map(p => {
                        const tgl = p.tanggal_lahir ? ' · Lahir ' + escapeHtml(p.tanggal_lahir) : '';
                        return '<div class="cari-pasien-item" data-pasien=\'' + JSON.stringify(p).replace(/'/g, "&#39;") + '\'>'
                            + '<div class="fw-semibold">' + escapeHtml(p.nama_pasien) + '</div>'
                            + '<div class="small text-muted">RM: ' + escapeHtml(p.no_rm) + ' · NIK: ' + escapeHtml(p.nik) + tgl + '</div>'
                            + '</div>';
                    }).join('');
                    hasilCari.querySelectorAll('.cari-pasien-item').forEach(el => {
                        el.addEventListener('click', () => pilihPasien(JSON.parse(el.getAttribute('data-pasien'))));
                    });
                }
                hasilCari.style.display = 'block';
            }, 300);
        });

        function pilihPasien(p) {
            document.getElementById('inputNik').value = p.nik;
            document.getElementById('inputNikTampil').value = p.nik;
            document.getElementById('inputNoRm').value = p.no_rm;
            document.getElementById('inputNama').value = p.nama_pasien;
            if (p.tanggal_lahir) document.getElementById('inputTglLahir').value = p.tanggal_lahir;
            if (p.alamat) document.getElementById('inputAlamat').value = p.alamat;
            if (p.jenis_kelamin) document.getElementById('inputJk').value = p.jenis_kelamin;
            document.getElementById('inputNikTampil').readOnly = true;
            document.getElementById('inputNoRm').readOnly = true;
            document.getElementById('inputNama').readOnly = true;
            document.getElementById('pasienTerpilihNama').textContent = p.nama_pasien + ' (RM: ' + p.no_rm + ')';
            document.getElementById('pasienTerpilih').style.display = 'block';
            hasilCari.style.display = 'none';
            inputCari.value = '';
        }

        function resetPilihanPasien() {
            ['inputNik', 'inputNikTampil', 'inputNoRm', 'inputNama', 'inputTglLahir', 'inputAlamat'].forEach(id => {
                document.getElementById(id).value = '';
            });
            document.getElementById('inputJk').value = 'L';
            ['inputNikTampil', 'inputNoRm', 'inputNama'].forEach(id => {
                document.getElementById(id).readOnly = false;
            });
            document.getElementById('pasienTerpilih').style.display = 'none';
            hasilCari.style.display = 'none';
            inputCari.value = '';
        }

        document.getElementById('btnPasienBaru').addEventListener('click', resetPilihanPasien);
        document.getElementById('btnBatalPilih').addEventListener('click', resetPilihanPasien);

        document.getElementById('inputNikTampil').addEventListener('input', function () {
            document.getElementById('inputNik').value = this.value.replace(/\D/g, '');
        });

        // ---- Submit: ambil nomor antrean ----
        document.getElementById('formKios').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData.entries());
            if (!/^\d{16}$/.test(data.nik || '')) {
                Swal.fire('Error', 'NIK wajib diisi tepat 16 digit angka.', 'error');
                return;
            }
            try {
                let res = await fetch('<?= base_url("kios/store") ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                    body: JSON.stringify(data)
                });
                let result = await res.json();
                if (res.ok) {
                    window.location.href = '<?= base_url("kios/sukses") ?>/' + result.data.id;
                } else {
                    Swal.fire('Error', result.message || JSON.stringify(result.messages), 'error');
                }
            } catch (e) {
                Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
            }
        });
    </script>
</body>

</html>
