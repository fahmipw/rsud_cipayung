<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Pasien | Fahmi-Klinik</title>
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

        .badge-status-diperiksa {
            background-color: #ede9fe;
            color: #5b21b6;
        }

        .badge-status-terlewat {
            background-color: #ffe4e6;
            color: #9f1239;
        }

        .badge-status-selesai {
            background-color: #d1fae5;
            color: #065f46;
        }

        .badge-status-batal {
            background-color: #e2e8f0;
            color: #475569;
        }

        /* Status di tabel pendaftaran: dot warna + teks, tanpa pill badge.
           Warna dot mengikuti warna teks badge lama supaya maknanya
           tetap kebawa; teksnya sendiri netral gelap. */
        .status-dot {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #1e293b;
            font-weight: 500;
            white-space: nowrap;
        }

        .status-dot::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
            flex: none;
            background-color: #64748b;
        }

        .status-dot-menunggu::before { background-color: #92400e; }
        .status-dot-dipanggil::before { background-color: #1e40af; }
        .status-dot-diperiksa::before { background-color: #5b21b6; }
        .status-dot-terlewat::before { background-color: #9f1239; }
        .status-dot-selesai::before { background-color: #065f46; }
        .status-dot-batal::before { background-color: #475569; }

        /* Penanda prioritas di tabel: bintang kecil + teks, tanpa pill. */
        .prioritas-tanda {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            color: #1e293b;
            font-size: 0.85rem;
            white-space: nowrap;
        }

        .prioritas-tanda i {
            color: #b45309;
            font-size: 0.8rem;
        }

        /* Hasil pencarian pasien */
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

        /* Pager JS (gaya sama seperti partials/pager.php): nomor aktif teal. */
        .pagination .page-link { color: #0d9488; border-color: #ccfbf1; cursor: pointer; }
        .pagination .page-link:hover { color: #0f766e; background-color: #f0fdfa; }
        .pagination .page-item.active .page-link { background-color: #0d9488; border-color: #0d9488; color: #fff; }
        .pagination .page-item.disabled .page-link { color: #94a3b8; cursor: default; }
    </style>
</head>

<body class="admin-layout">
    <?= $this->include('partials/admin_sidebar') ?>

    <main class="container my-5">
        <div class="row g-4">
            <!-- Form Section -->
            <div class="col-lg-4">
                <div class="custom-card p-4">
                    <h5 class="fw-bold mb-4"><i class="bi bi-ui-checks text-teal"></i> Form Pendaftaran Baru</h5>
                    <!-- Cari pasien yang sudah terdaftar supaya data tidak diketik ulang -->
                    <div class="mb-3">
                        <label class="form-label text-muted small">Cari Pasien Terdaftar</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="cariPasien" placeholder="Nama / No. RM / NIK" autocomplete="off">
                            <button type="button" class="btn btn-outline-secondary" id="btnPasienBaru" title="Daftarkan pasien baru yang belum ada datanya">Pasien Baru</button>
                        </div>
                        <div id="hasilCariPasien" class="border rounded-3 mt-1 bg-white shadow-sm" style="display:none; max-height: 220px; overflow-y: auto;"></div>
                        <div id="pasienTerpilih" class="alert alert-success py-2 px-3 mt-2 mb-0" style="display:none;">
                            <i class="bi bi-check-circle me-1"></i><span id="pasienTerpilihNama"></span>
                            <button type="button" class="btn btn-link btn-sm p-0 ms-2" id="btnBatalPilih">Ganti pasien</button>
                        </div>
                    </div>
                    <form id="formPendaftaran">
                        <input type="hidden" name="nik" id="inputNik">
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
                        <div class="mb-3">
                            <label class="form-label text-muted small">Tanggal Lahir</label>
                            <input type="date" class="form-control" name="tanggal_lahir" id="inputTglLahir" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Alamat</label>
                            <textarea class="form-control" name="alamat" id="inputAlamat" rows="2" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Jenis Kelamin</label>
                            <select class="form-select" name="jenis_kelamin" id="inputJk">
                                <option value="L">Laki-Laki</option>
                                <option value="P">Perempuan</option>
                            </select>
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
                            <label class="form-label text-muted small">Poliklinik Tujuan *</label>
                            <select class="form-select" name="kode_poliklinik" id="selectPoli" required>
                                <option value="">- Pilih Poli -</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Tanggal Pendaftaran *</label>
                            <input type="date" class="form-control" name="tanggal_pendaftaran" id="inputTanggal" required>
                            <div class="form-text">Nomor antrian dihitung per poliklinik per tanggal ini.</div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check border rounded-3 p-3" style="background-color: #fffbeb; border-color: #fde68a !important;">
                                <input class="form-check-input" type="checkbox" name="prioritas" value="1" id="inputPrioritas">
                                <label class="form-check-label fw-semibold" for="inputPrioritas">Jalur Prioritas</label>
                                <div class="form-text">Centang untuk lansia (≥60 thn), ibu hamil, atau disabilitas. Pasien prioritas dipanggil lebih dulu dari pasien reguler.</div>
                            </div>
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

                <!-- Check-in janji temu hari ini -->
                <div id="bookingHariIni" class="custom-card p-4 mb-4" style="display:none;">
                    <h5 class="fw-bold mb-3"><i class="bi bi-calendar-check text-teal"></i> Check-In Janji Temu Hari Ini</h5>
                    <div id="bookingHariIniList"></div>
                    <div id="pagerBooking"></div>
                </div>
                <div class="custom-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <h5 class="fw-bold m-0"><i class="bi bi-list-task text-teal"></i> Daftar Pendaftaran Hari Ini
                        </h5>
                        <div class="d-flex align-items-center gap-2">
                            <span class="small text-muted" id="indikatorRefresh">Diperbarui otomatis &bull; Terakhir: <span id="terakhirUpdate">-</span></span>
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill" id="btnJedaRefresh" title="Jeda / lanjutkan pembaruan otomatis">Jeda</button>
                        </div>
                    </div>
                    <!-- Filter -->
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <input type="date" class="form-control" id="filterTanggal">
                        </div>
                        <div class="col-md-4">
                            <select class="form-select" id="filterPoli">
                                <option value="">Semua Poliklinik</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <select class="form-select" id="filterStatus">
                                <option value="">Semua Status</option>
                                <option value="menunggu">Menunggu</option>
                                <option value="dipanggil">Dipanggil</option>
                                <option value="diperiksa">Diperiksa</option>
                                <option value="terlewat">Terlewat</option>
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
                    <div id="pagerPendaftaran"></div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Edit Pendaftaran (hanya saat status Menunggu) -->
    <div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Ubah Pendaftaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <form id="formEdit">
                        <input type="hidden" id="editId">
                        <div class="mb-3">
                            <label class="form-label text-muted small">Nama Pasien *</label>
                            <input type="text" class="form-control" id="editNama" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="editTglLahir" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Alamat</label>
                            <textarea class="form-control" id="editAlamat" rows="2" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Jenis Kelamin</label>
                            <select class="form-select" id="editJk">
                                <option value="L">Laki-Laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">No. HP</label>
                            <input type="text" class="form-control" id="editHp">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Alergi</label>
                            <input type="text" class="form-control" id="editAlergi">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Poliklinik Tujuan *</label>
                            <select class="form-select" id="editPoli" required></select>
                            <div class="form-text">Pindah poli / tanggal akan menghitung ulang nomor antrian.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Tanggal Pendaftaran *</label>
                            <input type="date" class="form-control" id="editTanggal" required>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="editPrioritas" value="1">
                                <label class="form-check-label" for="editPrioritas">Jalur Prioritas (lansia, ibu hamil, disabilitas)</label>
                            </div>
                        </div>
                    </form>
                    <div class="alert alert-info py-2 px-3 mb-0 small">No. RM dan NIK tidak bisa diubah di sini. Kalau pasiennya salah, batalkan pendaftaran ini lalu daftarkan ulang.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-teal rounded-pill px-4" id="btnSimpanEdit">Simpan Perubahan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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

        // Daftar poliklinik dari master data (bukan ditulis manual di form).
        let DAFTAR_POLI = [];
        async function loadPoli() {
            let res = await fetch('<?= base_url("pendaftaran/poliklinik") ?>');
            let result = await res.json();
            DAFTAR_POLI = result.data || [];
            const opsi = DAFTAR_POLI.map(p => '<option value="' + escapeHtml(p.kode) + '">' + escapeHtml(p.nama) + '</option>').join('');
            document.getElementById('selectPoli').innerHTML = '<option value="">- Pilih Poli -</option>' + opsi;
            document.getElementById('filterPoli').innerHTML = '<option value="">Semua Poliklinik</option>' + opsi;
            document.getElementById('editPoli').innerHTML = opsi;
        }

        // ---- Cari pasien & isi otomatis form ----
        let cariTimer = null;
        const inputCari = document.getElementById('cariPasien');
        const hasilCari = document.getElementById('hasilCariPasien');

        inputCari.addEventListener('input', () => {
            clearTimeout(cariTimer);
            const q = inputCari.value.trim();
            if (q.length < 2) { hasilCari.style.display = 'none'; return; }
            cariTimer = setTimeout(async () => {
                let res = await fetch('<?= base_url("pendaftaran/cari-pasien") ?>?q=' + encodeURIComponent(q));
                let result = await res.json();
                if (!result.data || result.data.length === 0) {
                    hasilCari.innerHTML = '<div class="p-3 text-muted small">Pasien tidak ditemukan. Klik "Pasien Baru" untuk mendaftarkan pasien baru.</div>';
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
            // Identitas pasien yang sudah terdaftar dikunci supaya tidak salah ketik.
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

        // NIK tampil -> NIK tersembunyi (yang dikirim ke server).
        document.getElementById('inputNikTampil').addEventListener('input', function () {
            document.getElementById('inputNik').value = this.value.replace(/\D/g, '');
        });

        document.getElementById('inputTanggal').valueAsDate = new Date();

        document.getElementById('formPendaftaran').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData.entries());
            if (!/^\d{16}$/.test(data.nik || '')) {
                Swal.fire('Error', 'NIK wajib diisi tepat 16 digit angka.', 'error');
                return;
            }

            try {
                let res = await fetch('<?= base_url("pendaftaran/store") ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                    body: JSON.stringify(data)
                });
                let result = await res.json();
                if (res.ok) {
                    const nomor = result.data.nomor_tampil || '—';
                    const tiketUrl = '<?= base_url("pendaftaran/tiket") ?>/' + result.data.id;
                    Swal.fire({
                        title: 'Pendaftaran Berhasil',
                        html: 'Nomor antrian <b style="font-size:1.8rem">' + nomor + '</b><br>' + escapeHtml(result.data.nama_poliklinik) + '<br><span class="small text-muted">No. RM: ' + escapeHtml(result.data.no_rm) + '</span>',
                        icon: 'success',
                        showCancelButton: true,
                        confirmButtonText: 'Cetak Tiket',
                        cancelButtonText: 'Tutup'
                    }).then((r) => {
                        if (r.isConfirmed) window.open(tiketUrl, '_blank');
                    });
                    e.target.reset();
                    document.getElementById('inputTanggal').valueAsDate = new Date();
                    resetPilihanPasien();
                    loadData();
                    loadRingkasan();
                } else {
                    Swal.fire('Error', JSON.stringify(result.messages), 'error');
                }
            } catch (e) {
                Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
            }
        });

        // Label untuk tiap status pendaftaran.
        const STATUS_LABEL = { menunggu: 'Menunggu', dipanggil: 'Dipanggil', diperiksa: 'Diperiksa', terlewat: 'Terlewat', selesai: 'Selesai', batal: 'Batal' };

        // Status di tabel: dot warna + teks, tanpa pill badge.
        function statusBadge(status) {
            const label = STATUS_LABEL[status] || status;
            return '<span class="status-dot status-dot-' + escapeHtml(status) + '">' + escapeHtml(label) + '</span>';
        }

        // Waktu Daftar: d/m/yyyy, HH:MM:SS dengan titik dua.
        // toLocaleString('id-ID') memisah jam dengan titik (09.26.00),
        // jadi diformat manual supaya jamnya pakai titik dua (09:26:00).
        function formatWaktu(nilai) {
            const d = new Date(nilai);
            if (isNaN(d.getTime())) return nilai || '—';
            const dua = (n) => String(n).padStart(2, '0');
            return d.getDate() + '/' + (d.getMonth() + 1) + '/' + d.getFullYear() + ', '
                + dua(d.getHours()) + ':' + dua(d.getMinutes()) + ':' + dua(d.getSeconds());
        }

        function nomorAntrian(item) {
            return item.nomor_tampil || '—';
        }

        function tombolAksi(item) {
            let html = '<a href="<?= base_url("pendaftaran/detail") ?>/' + item.id + '" class="btn btn-sm btn-outline-primary rounded-pill px-3">Detail</a> ';
            const tiketBtn = '<button class="btn btn-sm btn-outline-dark rounded-pill px-3" title="Cetak tiket antrean" onclick="cetakTiket(' + item.id + ')"><i class="bi bi-printer"></i> Tiket</button> ';
            const buktiBtn = '<a href="<?= base_url("pendaftaran/bukti") ?>/' + item.id + '" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill px-3" title="Bukti pendaftaran 1 lembar A4"><i class="bi bi-file-earmark-text"></i> Bukti</a> ';
            if (item.status === 'menunggu') {
                html += '<button class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="bukaEdit(' + item.id + ')">Edit</button> ';
                html += '<button class="btn btn-sm btn-teal rounded-pill px-3" onclick="ubahStatus(' + item.id + ', \'dipanggil\')">Panggil</button> ';
                html += '<button class="btn btn-sm btn-outline-warning rounded-pill px-3" onclick="ubahStatus(' + item.id + ', \'terlewat\')">Terlewat</button> ';
                html += '<button class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="ubahStatus(' + item.id + ', \'batal\')">Batal</button> ';
                html += tiketBtn;
                html += buktiBtn;
            } else if (item.status === 'dipanggil') {
                html += '<button class="btn btn-sm btn-success rounded-pill px-3" onclick="ubahStatus(' + item.id + ', \'selesai\')">Selesai</button> ';
                html += '<button class="btn btn-sm btn-outline-warning rounded-pill px-3" onclick="ubahStatus(' + item.id + ', \'terlewat\')">Terlewat</button> ';
                html += '<button class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="ubahStatus(' + item.id + ', \'batal\')">Batal</button> ';
                html += tiketBtn;
                html += buktiBtn;
            } else if (item.status === 'diperiksa') {
                html += '<button class="btn btn-sm btn-success rounded-pill px-3" onclick="ubahStatus(' + item.id + ', \'selesai\')">Selesai</button> ';
                html += '<button class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="ubahStatus(' + item.id + ', \'batal\')">Batal</button> ';
                html += tiketBtn;
                html += buktiBtn;
            } else if (item.status === 'terlewat') {
                html += '<button class="btn btn-sm btn-teal rounded-pill px-3" onclick="panggilTerlewat(' + item.id + ')">Panggil Lagi</button> ';
                html += '<button class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="ubahStatus(' + item.id + ', \'batal\')">Batal</button> ';
                html += tiketBtn;
                html += buktiBtn;
            } else {
                // Selesai / batal: tiket tidak lagi relevan, bukti pendaftaran tetap bisa dicetak.
                html += buktiBtn;
            }
            return html;
        }

        function cetakTiket(id) {
            window.open('<?= base_url("pendaftaran/tiket") ?>/' + id, '_blank');
        }

        async function panggilTerlewat(id) {
            try {
                let res = await fetch('<?= base_url("pendaftaran/panggil-terlewat") ?>/' + id, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': CSRF_TOKEN }
                });
                let result = await res.json();
                Swal.fire(res.ok ? 'Memanggil Lagi' : 'Info', result.message, res.ok ? 'success' : 'info');
                if (res.ok) {
                    loadData();
                    loadRingkasan();
                }
            } catch (e) {
                Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
            }
        }

        async function ubahStatus(id, status) {
            let body = { status: status };
            // Saat selesai, tanyakan nama dokter pemeriksa (wajib — catatan
            // itu sumbernya dari dokter, bukan dari petugas loket) dan
            // catatan pemeriksaan (boleh kosong).
            if (status === 'selesai' && typeof Swal !== 'undefined' && Swal.fire) {
                const r = await Swal.fire({
                    title: 'Selesai & Catatan Pemeriksaan',
                    html:
                        '<label class="form-label text-start d-block mb-1" for="swal-dokter">Dokter pemeriksa <span class="text-danger">*</span></label>' +
                        '<input id="swal-dokter" class="swal2-input" placeholder="Contoh: dr. Sari Wijaya / drg. Budi Santoso">' +
                        '<label class="form-label text-start d-block mb-1 mt-2" for="swal-catatan">Diagnosa / tindakan / obat</label>' +
                        '<textarea id="swal-catatan" class="swal2-textarea" placeholder="Contoh: Diagnosa ISPA ringan. Tindakan: pemeriksaan umum, resep obat batuk."></textarea>',
                    showCancelButton: true,
                    confirmButtonText: 'Simpan & Selesai',
                    cancelButtonText: 'Batal',
                    focusConfirm: false,
                    preConfirm: () => {
                        const dokter = document.getElementById('swal-dokter').value.trim();
                        if (!dokter) {
                            Swal.showValidationMessage('Nama dokter pemeriksa wajib diisi.');
                            return false;
                        }
                        return {
                            dokter_pemeriksa: dokter,
                            catatan_pemeriksaan: document.getElementById('swal-catatan').value.trim()
                        };
                    }
                });
                if (!r.isConfirmed) return;
                body.catatan_pemeriksaan = r.value.catatan_pemeriksaan || '';
                body.dokter_pemeriksa = r.value.dokter_pemeriksa;
            }
            try {
                let res = await fetch('<?= base_url("pendaftaran/status") ?>/' + id, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                    body: JSON.stringify(body)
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

        // ---- Edit pendaftaran (hanya Menunggu) ----
        let modalEdit = null;
        function bukaEdit(id) {
            // Ambil data baris dari tabel yang sedang tampil (halaman
            // aktif ikut dikirim — baris di halaman 2 tidak ada di
            // halaman 1).
            fetch('<?= base_url("pendaftaran/getData") ?>?tanggal=' + document.getElementById('filterTanggal').value + '&page=' + halamanAktif)
                .then(r => r.json())
                .then(result => {
                    const item = (result.data || []).find(x => String(x.id) === String(id));
                    if (!item) { Swal.fire('Error', 'Data pendaftaran tidak ditemukan.', 'error'); return; }
                    document.getElementById('editId').value = item.id;
                    document.getElementById('editNama').value = item.nama_pasien;
                    document.getElementById('editTglLahir').value = item.tanggal_lahir || '';
                    document.getElementById('editAlamat').value = item.alamat || '';
                    document.getElementById('editJk').value = item.jenis_kelamin || 'L';
                    document.getElementById('editHp').value = item.no_hp || '';
                    document.getElementById('editAlergi').value = item.alergi || '';
                    document.getElementById('editPoli').value = item.kode_poliklinik;
                    document.getElementById('editTanggal').value = (item.tanggal_pendaftaran || '').substring(0, 10);
                    document.getElementById('editPrioritas').checked = (item.prioritas == 1);
                    if (!modalEdit) modalEdit = new bootstrap.Modal(document.getElementById('modalEdit'));
                    modalEdit.show();
                });
        }

        document.getElementById('btnSimpanEdit').addEventListener('click', async () => {
            const id = document.getElementById('editId').value;
            const data = {
                nama_pasien: document.getElementById('editNama').value,
                tanggal_lahir: document.getElementById('editTglLahir').value,
                alamat: document.getElementById('editAlamat').value,
                jenis_kelamin: document.getElementById('editJk').value,
                no_hp: document.getElementById('editHp').value,
                alergi: document.getElementById('editAlergi').value,
                kode_poliklinik: document.getElementById('editPoli').value,
                tanggal_pendaftaran: document.getElementById('editTanggal').value,
                prioritas: document.getElementById('editPrioritas').checked ? 1 : 0
            };
            try {
                let res = await fetch('<?= base_url("pendaftaran/update") ?>/' + id, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                    body: JSON.stringify(data)
                });
                let result = await res.json();
                if (!res.ok) {
                    Swal.fire('Error', result.message || JSON.stringify(result.messages), 'error');
                    return;
                }
                modalEdit.hide();
                Swal.fire('Berhasil', 'Pendaftaran berhasil diubah.' + (result.data.nomor_tampil ? ' Nomor antrian sekarang ' + result.data.nomor_tampil + '.' : ''), 'success');
                loadData();
                loadRingkasan();
            } catch (e) {
                Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
            }
        });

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

        async function panggilUlang(kodePoli) {
            const tanggal = document.getElementById('filterTanggal').value;
            try {
                let res = await fetch('<?= base_url("pendaftaran/panggil-ulang") ?>/' + kodePoli + '?tanggal=' + tanggal, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': CSRF_TOKEN }
                });
                let result = await res.json();
                Swal.fire(res.ok ? 'Memanggil Ulang' : 'Info', result.message, res.ok ? 'success' : 'info');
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
                html = '<div class="col-12"><div class="custom-card p-3 text-center text-muted">Belum ada poliklinik aktif. Tambahkan di halaman Poliklinik.</div></div>';
            } else {
                result.data.forEach(poli => {
                    const sedang = poli.sedang_tampil || '—';
                    const berikut = poli.berikutnya_dipanggil
                        ? 'Giliran berikutnya: <b>' + escapeHtml(poli.berikutnya_dipanggil.nomor_tampil || '') + ' — ' + escapeHtml(poli.berikutnya_dipanggil.nama) + '</b>' + (poli.berikutnya_dipanggil.prioritas ? ' <span class="badge rounded-pill" style="background-color: #fef3c7; color: #92400e;">Prioritas</span>' : '')
                        : 'Tidak ada yang menunggu.';
                    html += `
                        <div class="col-md-4">
                            <div class="custom-card p-3 h-100">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="small text-muted">${escapeHtml(poli.nama_poliklinik)}</div>
                                        <div class="small text-muted">Sedang dipanggil</div>
                                        <div class="antrian-number">${sedang}</div>
                                    </div>
                                    <div class="d-flex flex-column gap-2">
                                        <button class="btn btn-sm btn-teal rounded-pill text-nowrap" onclick="panggilBerikutnya('${escapeHtml(poli.kode_poliklinik)}')">Panggil Berikutnya</button>
                                        <button class="btn btn-sm btn-outline-secondary rounded-pill text-nowrap" onclick="panggilUlang('${escapeHtml(poli.kode_poliklinik)}')">Panggil Ulang</button>
                                    </div>
                                </div>
                                <div class="small mt-2">
                                    <span class="badge badge-status-menunggu rounded-pill">Menunggu: ${poli.menunggu}</span>
                                    <span class="badge badge-status-dipanggil rounded-pill">Dipanggil: ${poli.dipanggil || 0}</span>
                                    <span class="badge badge-status-diperiksa rounded-pill">Diperiksa: ${poli.diperiksa || 0}</span>
                                    <span class="badge badge-status-terlewat rounded-pill">Terlewat: ${poli.terlewat || 0}</span>
                                    <span class="badge badge-status-selesai rounded-pill">Selesai: ${poli.selesai}</span>
                                    <span class="badge bg-light text-dark border rounded-pill">Berikutnya: ${escapeHtml(poli.nomor_berikutnya_tampil || '')}</span>
                                </div>
                                <div class="small text-muted mt-2">${berikut}</div>
                            </div>
                        </div>
                    `;
                });
            }
            document.getElementById('ringkasanAntrian').innerHTML = html;
        }

        // ---- Paginasi (10 baris/halaman) ----
        // State halaman disimpan di variabel ini, BUKAN di-reset tiap
        // tick polling: loadData() selalu memakai halamanAktif, jadi
        // refresh otomatis 5 detik tidak pernah me-reset halaman yang
        // sedang dibuka. Filter yang berubah kembali ke halaman 1.
        let halamanAktif = 1;
        let totalHalaman = 1;
        let bookingHalaman = 1;
        let bookingTotalHalaman = 1;

        // Pager dengan tampilan sama seperti partials/pager.php:
        // «Sebelumnya / nomor halaman / Berikutnya, nomor aktif teal.
        // Jendela nomor: selalu 1 & terakhir, ±2 di sekitar aktif.
        function renderPager(wadahId, page, totalPages, total, fungsiPindah) {
            const wadah = document.getElementById(wadahId);
            if (!wadah) return;
            if (totalPages <= 1) { wadah.innerHTML = ''; return; }
            const nomor = [];
            for (let i = 1; i <= totalPages; i++) {
                if (i === 1 || i === totalPages || Math.abs(i - page) <= 2) nomor.push(i);
            }
            let itemNomor = '';
            let sebelumnya = 0;
            nomor.forEach(n => {
                if (n - sebelumnya > 1) itemNomor += '<li class="page-item disabled"><span class="page-link">&hellip;</span></li>';
                itemNomor += '<li class="page-item' + (n === page ? ' active' : '') + '"><a class="page-link" onclick="' + fungsiPindah + '(' + n + ')">' + n + '</a></li>';
                sebelumnya = n;
            });
            wadah.innerHTML = '<nav aria-label="Navigasi halaman" class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2 mt-3">'
                + '<div class="text-muted small">Halaman ' + page + ' dari ' + totalPages + ' &middot; ' + total + ' data</div>'
                + '<ul class="pagination pagination-sm mb-0">'
                + '<li class="page-item' + (page <= 1 ? ' disabled' : '') + '"><a class="page-link" aria-label="Sebelumnya" onclick="' + (page <= 1 ? '' : fungsiPindah + '(' + (page - 1) + ')') + '">&laquo; Sebelumnya</a></li>'
                + itemNomor
                + '<li class="page-item' + (page >= totalPages ? ' disabled' : '') + '"><a class="page-link" aria-label="Berikutnya" onclick="' + (page >= totalPages ? '' : fungsiPindah + '(' + (page + 1) + ')') + '">Berikutnya &raquo;</a></li>'
                + '</ul></nav>';
        }

        function gotoHalaman(page) {
            halamanAktif = Math.max(1, page);
            loadData();
        }

        function gotoHalamanBooking(page) {
            bookingHalaman = Math.max(1, page);
            loadBookingHariIni();
        }

        async function loadData() {
            const tanggal = document.getElementById('filterTanggal').value;
            const kodePoli = document.getElementById('filterPoli').value;
            const status = document.getElementById('filterStatus').value;
            const params = new URLSearchParams({ tanggal: tanggal, page: halamanAktif });
            if (kodePoli) params.set('kode_poliklinik', kodePoli);
            if (status) params.set('status', status);
            let res = await fetch('<?= base_url("pendaftaran/getData") ?>?' + params.toString());
            let result = await res.json();
            const pg = result.pagination || { page: 1, per_page: 10, total: (result.data || []).length, total_pages: 1 };
            // Halaman bisa kedaluwarsa kalau total menyusut (mis. baris
            // terakhir di halaman itu dibatalkan): kembali ke halaman
            // terakhir yang masih ada, sekali saja.
            if (halamanAktif > pg.total_pages && pg.total_pages >= 1) {
                halamanAktif = pg.total_pages;
                return loadData();
            }
            halamanAktif = pg.page;
            totalHalaman = pg.total_pages;
            let html = '';
            if (result.data.length === 0) {
                html = '<tr><td colspan="7" class="text-center text-muted py-4">Belum ada pendaftaran.</td></tr>';
            } else {
                result.data.forEach(item => {
                    const prioritasBadge = (item.prioritas == 1)
                        ? ' <span class="prioritas-tanda"><i class="bi bi-star-fill"></i>Prioritas</span>'
                        : '';
                    html += `
                        <tr>
                            <td><span class="antrian-number">${nomorAntrian(item)}</span>${prioritasBadge}</td>
                            <td><span class="small text-muted">${escapeHtml(item.no_pendaftaran)}</span></td>
                            <td>
                                <div class="fw-semibold">${escapeHtml(item.nama_pasien)}</div>
                                <div class="small text-muted">RM: ${escapeHtml(item.no_rm)}</div>
                            </td>
                            <td>${escapeHtml(item.nama_poliklinik)}</td>
                            <td>${statusBadge(item.status || 'menunggu')}</td>
                            <td>${formatWaktu(item.tanggal_pendaftaran)}</td>
                            <td><div class="d-flex gap-1 flex-wrap">${tombolAksi(item)}</div></td>
                        </tr>
                    `;
                });
            }
            document.getElementById('pendaftaranList').innerHTML = html;
            renderPager('pagerPendaftaran', halamanAktif, totalHalaman, pg.total, 'gotoHalaman');
        }

        document.getElementById('filterTanggal').valueAsDate = new Date();
        ['filterTanggal', 'filterPoli', 'filterStatus'].forEach(id => {
            document.getElementById(id).addEventListener('change', () => { halamanAktif = 1; bookingHalaman = 1; loadData(); loadRingkasan(); loadBookingHariIni(); });
        });

        // ---- Check-in janji temu hari ini ----
        async function loadBookingHariIni() {
            const tanggal = document.getElementById('filterTanggal').value;
            let res = await fetch('<?= base_url("booking/hari-ini") ?>?tanggal=' + tanggal + '&page=' + bookingHalaman);
            let result = await res.json();
            const list = result.data || [];
            const pg = result.pagination || { page: 1, per_page: 10, total: list.length, total_pages: 1 };
            // Halaman kedaluwarsa (mis. booking terakhir di halaman itu
            // baru check-in): kembali ke halaman terakhir yang masih ada.
            if (bookingHalaman > pg.total_pages && pg.total_pages >= 1) {
                bookingHalaman = pg.total_pages;
                return loadBookingHariIni();
            }
            bookingHalaman = pg.page;
            bookingTotalHalaman = pg.total_pages;
            const kartu = document.getElementById('bookingHariIni');
            const wadah = document.getElementById('bookingHariIniList');
            if (list.length === 0 && pg.total === 0) {
                kartu.style.display = 'none';
                wadah.innerHTML = '';
                renderPager('pagerBooking', bookingHalaman, bookingTotalHalaman, pg.total, 'gotoHalamanBooking');
                return;
            }
            kartu.style.display = 'block';
            wadah.innerHTML = list.map(b => {
                const jam = b.jam ? ' · ' + escapeHtml(b.jam.substring(0, 5)) + ' WIB' : '';
                const keluhan = b.keluhan ? '<div class="small text-muted">Keluhan: ' + escapeHtml(b.keluhan) + '</div>' : '';
                return '<div class="border rounded-3 p-3 mb-2 d-flex justify-content-between align-items-center gap-3 flex-wrap">'
                    + '<div><div class="fw-semibold">' + escapeHtml(b.nama_pasien) + ' <span class="badge bg-light text-dark border ms-1">' + escapeHtml(b.kode_booking) + '</span></div>'
                    + '<div class="small text-muted">' + escapeHtml(b.nama_poliklinik) + jam + ' · RM: ' + escapeHtml(b.no_rm || '-') + '</div>' + keluhan + '</div>'
                    + '<button class="btn btn-sm btn-teal rounded-pill px-3" onclick="checkInBooking(' + b.id + ')"><i class="bi bi-box-arrow-in-right"></i> Check-In</button>'
                    + '</div>';
            }).join('');
            renderPager('pagerBooking', bookingHalaman, bookingTotalHalaman, pg.total, 'gotoHalamanBooking');
        }

        async function checkInBooking(id) {
            try {
                let res = await fetch('<?= base_url("booking/check-in") ?>/' + id, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': CSRF_TOKEN }
                });
                let result = await res.json();
                if (!res.ok) {
                    Swal.fire('Tidak Bisa Check-In', result.message || 'Gagal check-in.', 'error');
                    return;
                }
                const nomor = result.data.pendaftaran.nomor_tampil || '—';
                const tiketUrl = '<?= base_url("pendaftaran/tiket") ?>/' + result.data.pendaftaran.id;
                Swal.fire({
                    title: 'Check-In Berhasil',
                    html: 'Nomor antrian <b style="font-size:1.8rem">' + nomor + '</b><br>' + escapeHtml(result.data.pendaftaran.nama_poliklinik),
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonText: 'Cetak Tiket',
                    cancelButtonText: 'Tutup'
                }).then((r) => {
                    if (r.isConfirmed) window.open(tiketUrl, '_blank');
                    loadData();
                    loadRingkasan();
                    loadBookingHariIni();
                });
            } catch (e) {
                Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
            }
        }

        // ---- Pembaruan otomatis (realtime) ----
        // Daftar + ringkasan + check-in booking di-refresh tiap 5 detik
        // dengan filter yang sedang aktif, tanpa reload halaman.
        const REFRESH_MS = 5000;
        let refreshBerjalan = false;
        let refreshDijeda = false;

        function formatJamWIB(tanggal) {
            const dua = (n) => String(n).padStart(2, '0');
            return dua(tanggal.getHours()) + ':' + dua(tanggal.getMinutes()) + ':' + dua(tanggal.getSeconds()) + ' WIB';
        }

        function refreshDitunda() {
            // Jeda kalau: dijeda manual, tab tidak aktif, ada modal
            // Bootstrap terbuka, ada dialog SweetAlert terbuka, atau
            // pengguna sedang mengetik di form pendaftaran / cari pasien.
            if (refreshDijeda || document.hidden) return true;
            if (document.querySelector('.modal.show')) return true;
            if (document.querySelector('.swal2-container')) return true;
            const aktif = document.activeElement;
            if (!aktif) return false;
            const formDaftar = document.getElementById('formPendaftaran');
            const formEdit = document.getElementById('formEdit');
            if (formDaftar && formDaftar.contains(aktif)) return true;
            if (formEdit && formEdit.contains(aktif)) return true;
            if (aktif.id === 'cariPasien') return true;
            return false;
        }

        async function refreshOtomatis() {
            if (refreshBerjalan || refreshDitunda()) return;
            refreshBerjalan = true;
            try {
                // loadData / loadRingkasan / loadBookingHariIni memakai
                // filter yang sedang dipilih, jadi tick tidak mengubah
                // apa yang sedang dilihat pengguna.
                await Promise.allSettled([loadData(), loadRingkasan(), loadBookingHariIni()]);
                document.getElementById('terakhirUpdate').textContent = formatJamWIB(new Date());
            } finally {
                refreshBerjalan = false;
            }
        }

        document.getElementById('btnJedaRefresh').addEventListener('click', function () {
            refreshDijeda = !refreshDijeda;
            this.textContent = refreshDijeda ? 'Lanjutkan' : 'Jeda';
            document.getElementById('indikatorRefresh').firstChild.textContent =
                refreshDijeda ? 'Pembaruan otomatis dijeda • Terakhir: ' : 'Diperbarui otomatis • Terakhir: ';
        });

        loadPoli();
        loadData();
        loadRingkasan();
        loadBookingHariIni();
        document.getElementById('terakhirUpdate').textContent = formatJamWIB(new Date());
        setInterval(refreshOtomatis, REFRESH_MS);
    </script>
</body>

</html>
