<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Pasien | Fahmi-RSUD</title>
    <!-- Google Fonts -->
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
            --bg-base: #f8fafc;
            --text-main: #1e293b;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-base);
            color: var(--text-main);
        }

        .main-header {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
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
    </style>
</head>

<body>
    <header class="main-header shadow-sm py-3 sticky-top">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="#" class="text-decoration-none fw-bold fs-5 text-teal d-flex align-items-center gap-2"
                style="color: var(--primary-color);">
                <i class="bi bi-hospital bg-teal text-white p-2 rounded"></i> Fahmi-RS | Pendaftaran
            </a>
            <div class="d-flex gap-2">
                <a href="<?= base_url('pendaftaran') ?>" class="btn btn-outline-secondary border-0 active"><i
                        class="bi bi-person-plus"></i> Pendaftaran</a>
                <a href="<?= base_url('pendaftaran/laporan') ?>" class="btn btn-outline-secondary border-0"><i
                        class="bi bi-bar-chart"></i> Lap. Poli</a>
                <a href="<?= base_url('pendaftaran/laporan-pasien') ?>" class="btn btn-outline-secondary border-0"><i
                        class="bi bi-people"></i> Lap. Pasien</a>
                <a href="<?= base_url('pendaftaran/riwayat') ?>" class="btn btn-outline-secondary border-0"><i
                        class="bi bi-clock-history"></i> Riwayat</a>
            </div>
        </div>
    </header>

    <main class="container my-5">
        <div class="row g-4">
            <!-- Form Section -->
            <div class="col-lg-4">
                <div class="custom-card p-4">
                    <h5 class="fw-bold mb-4"><i class="bi bi-ui-checks text-teal"></i> Form Pendaftaran Baru</h5>
                    <form id="formPendaftaran">
                        <div class="mb-3">
                            <label class="form-label text-muted small">No. Rekam Medis *</label>
                            <input type="text" class="form-control" name="no_rm" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Nama Pasien *</label>
                            <input type="text" class="form-control" name="nama_pasien" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Tanggal Lahir</label>
                            <input type="date" class="form-control" name="tanggal_lahir" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Alamat</label>
                            <textarea class="form-control" name="alamat" rows="2" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Jenis Kelamin</label>
                            <select class="form-select" name="jenis_kelamin">
                                <option value="L">Laki-Laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Poliklinik Tujuan *</label>
                            <select class="form-select" name="kode_poliklinik" id="selectPoli" required>
                                <option value="">- Pilih Poli -</option>
                                <option value="POL-001" data-nama="Poli Mata">Poli Mata</option>
                                <option value="POL-002" data-nama="Poli Penyakit Dalam">Poli Penyakit Dalam</option>
                                <option value="POL-003" data-nama="Poli Anak">Poli Anak</option>
                            </select>
                            <input type="hidden" name="nama_poliklinik" id="namaPoli">
                        </div>
                        <button type="submit" class="btn btn-teal w-100 py-2 fw-semibold shadow-sm">Daftarkan
                            Pasien</button>
                    </form>
                </div>
            </div>

            <!-- List Section -->
            <div class="col-lg-8">
                <div class="custom-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold m-0"><i class="bi bi-list-task text-teal"></i> Daftar Pendaftaran Hari Ini
                        </h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No Pendaftaran</th>
                                    <th>Pasien</th>
                                    <th>Poli</th>
                                    <th>Waktu Daftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="pendaftaranList">
                                <tr>
                                    <td colspan="5" class="text-center py-4">Memuat data...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        const CSRF_TOKEN = '<?= csrf_hash() ?>';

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

        // XSS defense: escape data dari server sebelum dimasukkan ke innerHTML.
        function escapeHtml(text) {
            if (text === null || text === undefined) return '';
            return text.toString()
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        document.getElementById('selectPoli').addEventListener('change', function () {
            let nama = this.options[this.selectedIndex].getAttribute('data-nama');
            document.getElementById('namaPoli').value = nama;
        });

        document.getElementById('formPendaftaran').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData.entries());

            try {
                let res = await fetch('<?= base_url("pendaftaran/store") ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                    body: JSON.stringify(data)
                });
                let result = await res.json();
                if (res.ok) {
                    Swal.fire('Sukses', result.message, 'success');
                    e.target.reset();
                    loadData();
                } else {
                    Swal.fire('Error', JSON.stringify(result.messages), 'error');
                }
            } catch (e) {
                Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
            }
        });

        async function loadData() {
            let res = await fetch('<?= base_url("pendaftaran/getData") ?>');
            let result = await res.json();
            let html = '';
            if (result.data.length === 0) {
                html = '<tr><td colspan="5" class="text-center text-muted py-4">Belum ada pendaftaran.</td></tr>';
            } else {
                result.data.forEach(item => {
                    html += `
                        <tr>
                            <td><span class="badge bg-light text-dark border">${escapeHtml(item.no_pendaftaran)}</span></td>
                            <td>
                                <div class="fw-semibold">${escapeHtml(item.nama_pasien)}</div>
                                <div class="small text-muted">RM: ${escapeHtml(item.no_rm)}</div>
                            </td>
                            <td><span class="badge bg-info bg-opacity-10 text-info border border-info-subtle">${escapeHtml(item.nama_poliklinik)}</span></td>
                            <td>${new Date(item.tanggal_pendaftaran).toLocaleString('id-ID')}</td>
                            <td>
                                <a href="<?= base_url("pendaftaran/detail") ?>/${item.id}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Detail</a>
                            </td>
                        </tr>
                    `;
                });
            }
            document.getElementById('pendaftaranList').innerHTML = html;
        }

        loadData();
    </script>
</body>

</html>
