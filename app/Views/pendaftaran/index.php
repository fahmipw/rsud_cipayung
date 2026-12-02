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

        .antrian-number {
            font-size: 1.6rem;
            font-weight: 700;
            line-height: 1;
            color: var(--primary-color);
        }

        .badge-status-menunggu {
            background-color: #fef3c7;
            color: #92400e;
        }

        .badge-status-dipanggil {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .badge-status-selesai {
            background-color: #d1fae5;
            color: #065f46;
        }

        .badge-status-batal {
            background-color: #e2e8f0;
            color: #475569;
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
                <!-- Ringkasan antrian hari ini -->
                <div id="ringkasanAntrian" class="row g-3 mb-4"></div>
                <div class="custom-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold m-0"><i class="bi bi-list-task text-teal"></i> Daftar Pendaftaran Hari Ini
                        </h5>
                    </div>
                    <!-- Filter -->
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <input type="date" class="form-control" id="filterTanggal">
                        </div>
                        <div class="col-md-4">
                            <select class="form-select" id="filterPoli">
                                <option value="">Semua Poliklinik</option>
                                <option value="POL-001">Poli Mata</option>
                                <option value="POL-002">Poli Penyakit Dalam</option>
                                <option value="POL-003">Poli Anak</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <select class="form-select" id="filterStatus">
                                <option value="">Semua Status</option>
                                <option value="menunggu">Menunggu</option>
                                <option value="dipanggil">Dipanggil</option>
                                <option value="selesai">Selesai</option>
                                <option value="batal">Batal</option>
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Antrian</th>
                                    <th>No Pendaftaran</th>
                                    <th>Pasien</th>
                                    <th>Poli</th>
                                    <th>Status</th>
                                    <th>Waktu Daftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="pendaftaranList">
                                <tr>
                                    <td colspan="7" class="text-center py-4">Memuat data...</td>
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
                    const nomor = String(result.data.nomor_antrian).padStart(3, '0');
                    const detailUrl = '<?= base_url("pendaftaran/detail") ?>/' + result.data.id;
                    Swal.fire({
                        title: 'Pendaftaran Berhasil',
                        html: 'Nomor antrian <b style="font-size:1.8rem">' + nomor + '</b><br>' + escapeHtml(result.data.nama_poliklinik),
                        icon: 'success',
                        showCancelButton: true,
                        confirmButtonText: 'Cetak Bukti',
                        cancelButtonText: 'Tutup'
                    }).then((r) => {
                        if (r.isConfirmed) window.open(detailUrl, '_blank');
                    });
                    e.target.reset();
                    loadData();
                    loadRingkasan();
                } else {
                    Swal.fire('Error', JSON.stringify(result.messages), 'error');
                }
            } catch (e) {
                Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
            }
        });

        // Label dan warna badge untuk tiap status pendaftaran.
        const STATUS_LABEL = { menunggu: 'Menunggu', dipanggil: 'Dipanggil', selesai: 'Selesai', batal: 'Batal' };
        function statusBadge(status) {
            const label = STATUS_LABEL[status] || status;
            return '<span class="badge badge-status-' + escapeHtml(status) + ' rounded-pill px-3 py-2">' + escapeHtml(label) + '</span>';
        }

        function nomorAntrian(item) {
            return item.nomor_antrian ? String(item.nomor_antrian).padStart(3, '0') : '—';
        }

        function tombolAksi(item) {
            let html = '<a href="<?= base_url("pendaftaran/detail") ?>/' + item.id + '" class="btn btn-sm btn-outline-primary rounded-pill px-3">Detail</a> ';
            if (item.status === 'menunggu') {
                html += '<button class="btn btn-sm btn-teal rounded-pill px-3" onclick="ubahStatus(' + item.id + ', \'dipanggil\')">Panggil</button> ';
                html += '<button class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="ubahStatus(' + item.id + ', \'batal\')">Batal</button>';
            } else if (item.status === 'dipanggil') {
                html += '<button class="btn btn-sm btn-success rounded-pill px-3" onclick="ubahStatus(' + item.id + ', \'selesai\')">Selesai</button> ';
                html += '<button class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="ubahStatus(' + item.id + ', \'batal\')">Batal</button>';
            }
            return html;
        }

        async function ubahStatus(id, status) {
            try {
                let res = await fetch('<?= base_url("pendaftaran/status") ?>/' + id, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                    body: JSON.stringify({ status: status })
                });
                let result = await res.json();
                if (!res.ok) {
                    Swal.fire('Error', result.message || JSON.stringify(result.messages), 'error');
                    return;
                }
                loadData();
                loadRingkasan();
            } catch (e) {
                Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
            }
        }

        async function panggilBerikutnya(kodePoli) {
            const tanggal = document.getElementById('filterTanggal').value;
            try {
                let res = await fetch('<?= base_url("pendaftaran/panggil-berikutnya") ?>/' + kodePoli + '?tanggal=' + tanggal, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': CSRF_TOKEN }
                });
                let result = await res.json();
                Swal.fire(res.ok ? 'Memanggil' : 'Info', result.message, res.ok ? 'success' : 'info');
                if (res.ok) {
                    loadData();
                    loadRingkasan();
                }
            } catch (e) {
                Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
            }
        }

        // Ringkasan antrian per poliklinik: sedang dipanggil, menunggu, selesai.
        async function loadRingkasan() {
            const tanggal = document.getElementById('filterTanggal').value;
            let res = await fetch('<?= base_url("pendaftaran/antrian") ?>?tanggal=' + tanggal);
            let result = await res.json();
            let html = '';
            if (result.data.length === 0) {
                html = '<div class="col-12"><div class="custom-card p-3 text-center text-muted">Belum ada pendaftaran untuk tanggal ini.</div></div>';
            } else {
                result.data.forEach(poli => {
                    const sedang = poli.sedang_dipanggil ? String(poli.sedang_dipanggil).padStart(3, '0') : '—';
                    html += `
                        <div class="col-md-4">
                            <div class="custom-card p-3 h-100">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="small text-muted">${escapeHtml(poli.nama_poliklinik)}</div>
                                        <div class="small text-muted">Sedang dipanggil</div>
                                        <div class="antrian-number">${sedang}</div>
                                    </div>
                                    <button class="btn btn-sm btn-teal rounded-pill" onclick="panggilBerikutnya('${escapeHtml(poli.kode_poliklinik)}')">Panggil Berikutnya</button>
                                </div>
                                <div class="small mt-2">
                                    <span class="badge badge-status-menunggu rounded-pill">Menunggu: ${poli.menunggu}</span>
                                    <span class="badge badge-status-selesai rounded-pill">Selesai: ${poli.selesai}</span>
                                    <span class="badge bg-light text-dark border rounded-pill">Berikutnya: ${String(poli.nomor_berikutnya).padStart(3, '0')}</span>
                                </div>
                            </div>
                        </div>
                    `;
                });
            }
            document.getElementById('ringkasanAntrian').innerHTML = html;
        }

        async function loadData() {
            const tanggal = document.getElementById('filterTanggal').value;
            const kodePoli = document.getElementById('filterPoli').value;
            const status = document.getElementById('filterStatus').value;
            const params = new URLSearchParams({ tanggal: tanggal });
            if (kodePoli) params.set('kode_poliklinik', kodePoli);
            if (status) params.set('status', status);
            let res = await fetch('<?= base_url("pendaftaran/getData") ?>?' + params.toString());
            let result = await res.json();
            let html = '';
            if (result.data.length === 0) {
                html = '<tr><td colspan="7" class="text-center text-muted py-4">Belum ada pendaftaran.</td></tr>';
            } else {
                result.data.forEach(item => {
                    html += `
                        <tr>
                            <td><span class="antrian-number">${nomorAntrian(item)}</span></td>
                            <td><span class="badge bg-light text-dark border">${escapeHtml(item.no_pendaftaran)}</span></td>
                            <td>
                                <div class="fw-semibold">${escapeHtml(item.nama_pasien)}</div>
                                <div class="small text-muted">RM: ${escapeHtml(item.no_rm)}</div>
                            </td>
                            <td><span class="badge bg-info bg-opacity-10 text-info border border-info-subtle">${escapeHtml(item.nama_poliklinik)}</span></td>
                            <td>${statusBadge(item.status || 'menunggu')}</td>
                            <td>${new Date(item.tanggal_pendaftaran).toLocaleString('id-ID')}</td>
                            <td><div class="d-flex gap-1 flex-wrap">${tombolAksi(item)}</div></td>
                        </tr>
                    `;
                });
            }
            document.getElementById('pendaftaranList').innerHTML = html;
        }

        document.getElementById('filterTanggal').valueAsDate = new Date();
        ['filterTanggal', 'filterPoli', 'filterStatus'].forEach(id => {
            document.getElementById(id).addEventListener('change', () => { loadData(); loadRingkasan(); });
        });

        loadData();
        loadRingkasan();
    </script>
</body>

</html>
