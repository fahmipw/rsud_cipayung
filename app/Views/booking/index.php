<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Janji Temu | Fahmi-Klinik</title>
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

        .badge-status-terjadwal {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .badge-status-check-in {
            background-color: #d1fae5;
            color: #065f46;
        }

        .badge-status-batal {
            background-color: #e2e8f0;
            color: #475569;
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

<body class="admin-layout">
    <?= $this->include('partials/admin_sidebar') ?>

    <main class="container my-5">
        <div class="row g-4">
            <!-- Form booking baru -->
            <div class="col-lg-4">
                <div class="custom-card p-4">
                    <h5 class="fw-bold mb-4"><i class="bi bi-calendar-plus text-teal"></i> Booking Janji Temu Baru</h5>
                    <!-- Cari pasien terdaftar supaya data tidak diketik ulang -->
                    <div class="mb-3">
                        <label class="form-label text-muted small">Cari Pasien Terdaftar</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="cariPasien" placeholder="Nama / No. RM / NIK" autocomplete="off">
                            <button type="button" class="btn btn-outline-secondary" id="btnPasienBaru" title="Booking untuk pasien baru">Pasien Baru</button>
                        </div>
                        <div id="hasilCariPasien" class="border rounded-3 mt-1 bg-white shadow-sm" style="display:none; max-height: 220px; overflow-y: auto;"></div>
                        <div id="pasienTerpilih" class="alert alert-success py-2 px-3 mt-2 mb-0" style="display:none;">
                            <i class="bi bi-check-circle me-1"></i><span id="pasienTerpilihNama"></span>
                            <button type="button" class="btn btn-link btn-sm p-0 ms-2" id="btnBatalPilih">Ganti pasien</button>
                        </div>
                    </div>
                    <form id="formBooking">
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
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Tanggal Lahir *</label>
                            <input type="date" class="form-control" name="tanggal_lahir" id="inputTglLahir" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Alamat *</label>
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
                            <label class="form-label text-muted small">Poliklinik Tujuan *</label>
                            <select class="form-select" name="kode_poliklinik" id="selectPoli" required>
                                <option value="">- Pilih Poli -</option>
                                <?php foreach ($polis as $p): ?>
                                    <option value="<?= esc($p['kode']) ?>"><?= esc($p['nama']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row g-2">
                            <div class="col-7 mb-3">
                                <label class="form-label text-muted small">Tanggal Booking *</label>
                                <input type="date" class="form-control" name="tanggal_booking" id="inputTanggalBooking" required>
                                <div class="form-text">Tidak boleh tanggal lampau.</div>
                            </div>
                            <div class="col-5 mb-3">
                                <label class="form-label text-muted small">Jam</label>
                                <input type="time" class="form-control" name="jam" id="inputJam">
                            </div>
                        </div>
                        <!-- Dokter yang praktik di poli + tanggal yang dipilih -->
                        <div class="mb-3" id="jadwalDokterBox" style="display:none;">
                            <label class="form-label text-muted small">Dokter yang Praktik</label>
                            <div id="jadwalDokterList" class="border rounded-3 p-3 small" style="background-color: #f8fafc;"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Keluhan</label>
                            <textarea class="form-control" name="keluhan" id="inputKeluhan" rows="2" placeholder="Contoh: Sakit gigi sejak kemarin"></textarea>
                        </div>
                        <button type="submit" class="btn btn-teal w-100 py-2 fw-semibold shadow-sm">Simpan Booking</button>
                    </form>
                </div>
            </div>

            <!-- Daftar booking -->
            <div class="col-lg-8">
                <div class="custom-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold m-0"><i class="bi bi-calendar-check text-teal"></i> Daftar Janji Temu</h5>
                        <span class="badge bg-light text-dark border"><?= (int) ($total ?? count($bookings)) ?> booking</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode Booking</th>
                                    <th>Pasien</th>
                                    <th>Tanggal &amp; Jam</th>
                                    <th>Poli</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="bookingList">
                                <?php if (empty($bookings)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">Belum ada booking.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php $hariIni = date('Y-m-d'); ?>
                                    <?php foreach ($bookings as $b): ?>
                                        <tr>
                                            <td><span class="badge bg-light text-dark border"><?= esc($b['kode_booking']) ?></span></td>
                                            <td>
                                                <div class="fw-semibold"><?= esc($b['nama_pasien']) ?></div>
                                                <div class="small text-muted">RM: <?= esc($b['no_rm'] ?? '-') ?> · <span class="text-break">NIK: <?= esc($b['nik']) ?></span></div>
                                                <?php if (!empty($b['keluhan'])): ?>
                                                    <div class="small text-muted">Keluhan: <?= esc($b['keluhan']) ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-nowrap">
                                                <?= date('d M Y', strtotime($b['tanggal_booking'])) ?>
                                                <?php if (!empty($b['jam'])): ?><br><span class="text-muted small"><?= substr($b['jam'], 0, 5) ?> WIB</span><?php endif; ?>
                                            </td>
                                            <td><?= esc($b['nama_poliklinik']) ?></td>
                                            <td>
                                                <?php
                                                $labelStatus = ['terjadwal' => 'Terjadwal', 'check-in' => 'Check-In', 'batal' => 'Batal'];
                                                ?>
                                                <span class="badge badge-status-<?= esc($b['status']) ?> rounded-pill px-3 py-2"><?= $labelStatus[$b['status']] ?? esc($b['status']) ?></span>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column gap-1 align-items-start">
                                                    <?php if ($b['status'] === 'terjadwal' && $b['tanggal_booking'] === $hariIni): ?>
                                                        <button class="btn btn-sm btn-teal rounded-pill px-3 text-nowrap" onclick="checkInBooking(<?= $b['id'] ?>)">
                                                            <i class="bi bi-box-arrow-in-right"></i> Check-In
                                                        </button>
                                                    <?php endif; ?>
                                                    <?php if ($b['status'] === 'terjadwal'): ?>
                                                        <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="batalBooking(<?= $b['id'] ?>, '<?= esc($b['kode_booking'], 'js') ?>')">Batal</button>
                                                    <?php endif; ?>
                                                    <?php if ($b['status'] === 'terjadwal'): ?>
                                                        <?php $dataEdit = ['id' => $b['id'], 'kode_booking' => $b['kode_booking'], 'nama_pasien' => $b['nama_pasien'], 'tanggal_booking' => $b['tanggal_booking'], 'jam' => $b['jam'], 'kode_poliklinik' => $b['kode_poliklinik'], 'keluhan' => $b['keluhan']]; ?>
                                                        <button class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="bukaModalEdit(this)" data-booking="<?= esc(json_encode($dataEdit), 'attr') ?>">
                                                            <i class="bi bi-pencil"></i> Edit
                                                        </button>
                                                        <button class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="hapusBooking(<?= $b['id'] ?>, '<?= esc($b['kode_booking'], 'js') ?>')">Hapus</button>
                                                    <?php endif; ?>
                                                    <?php if ($b['status'] === 'check-in' && !empty($b['pendaftaran_id'])): ?>
                                                        <a class="btn btn-sm btn-outline-dark rounded-pill px-3 text-nowrap" href="<?= base_url('pendaftaran/tiket') ?>/<?= $b['pendaftaran_id'] ?>" target="_blank" title="Cetak tiket antrean"><i class="bi bi-printer"></i> Tiket</a>
                                                    <?php endif; ?>
                                                    <?php if ($b['status'] === 'batal'): ?>
                                                        <span class="text-muted small">—</span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <?= $this->include('partials/pager') ?>
                    <p class="text-muted small mb-0">Check-In hanya bisa dilakukan pada tanggal booking. Check-in membuat pendaftaran baru hari itu dengan nomor antrian.</p>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal edit booking (hanya untuk status terjadwal; pasien tidak bisa diubah) -->
    <div class="modal fade" id="modalEditBooking" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil text-teal"></i> Edit Booking</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="formEditBooking">
                    <div class="modal-body">
                        <div class="alert alert-light border small mb-3" id="editBookingInfo"></div>
                        <input type="hidden" id="editBookingId">
                        <div class="mb-3">
                            <label class="form-label text-muted small">Tanggal Booking *</label>
                            <input type="date" class="form-control" id="editTanggalBooking" required>
                            <div class="form-text">Tidak boleh tanggal lampau.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Jam</label>
                            <input type="time" class="form-control" id="editJam">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Poliklinik Tujuan *</label>
                            <select class="form-select" id="editPoli" required>
                                <?php foreach ($polis as $p): ?>
                                    <option value="<?= esc($p['kode']) ?>"><?= esc($p['nama']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Keluhan</label>
                            <textarea class="form-control" id="editKeluhan" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-teal fw-semibold">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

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
                    hasilCari.innerHTML = '<div class="p-3 text-muted small">Pasien tidak ditemukan. Klik "Pasien Baru" untuk booking pasien baru.</div>';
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

        document.getElementById('inputTanggalBooking').valueAsDate = new Date();

        // ---- Dokter yang praktik di poli + tanggal yang dipilih ----
        const selectPoliJadwal = document.getElementById('selectPoli');
        const inputTanggalJadwal = document.getElementById('inputTanggalBooking');
        const jadwalBox = document.getElementById('jadwalDokterBox');
        const jadwalList = document.getElementById('jadwalDokterList');
        async function loadJadwalDokter() {
            const kodePoli = selectPoliJadwal.value;
            const tanggal = inputTanggalJadwal.value;
            if (!kodePoli || !tanggal) { jadwalBox.style.display = 'none'; return; }
            try {
                let res = await fetch('<?= base_url("booking/jadwal") ?>?kode_poli=' + encodeURIComponent(kodePoli) + '&tanggal=' + encodeURIComponent(tanggal));
                let result = await res.json();
                const list = result.data || [];
                jadwalBox.style.display = 'block';
                if (list.length === 0) {
                    jadwalList.innerHTML = '<div class="alert alert-warning py-2 px-3 mb-0"><i class="bi bi-exclamation-triangle me-1"></i>Tidak ada dokter yang praktik pada tanggal tersebut' + (result.hari ? ' (' + escapeHtml(result.hari) + ')' : '') + '. Booking tetap bisa disimpan.</div>';
                } else {
                    jadwalList.innerHTML = '<div class="text-muted mb-2">' + escapeHtml(result.hari || '') + ', dokter yang praktik:</div>'
                        + list.map(d => '<div class="d-flex justify-content-between gap-2 py-1 border-bottom"><span class="fw-semibold">' + escapeHtml(d.nama_dokter) + '</span><span class="text-muted text-nowrap">' + escapeHtml(d.jam_mulai) + '–' + escapeHtml(d.jam_selesai) + ' WIB</span></div>').join('');
                }
            } catch (e) {
                jadwalBox.style.display = 'none';
            }
        }
        selectPoliJadwal.addEventListener('change', loadJadwalDokter);
        inputTanggalJadwal.addEventListener('change', loadJadwalDokter);

        document.getElementById('formBooking').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData.entries());
            if (!/^\d{16}$/.test(data.nik || '')) {
                Swal.fire('Error', 'NIK wajib diisi tepat 16 digit angka.', 'error');
                return;
            }
            try {
                let res = await fetch('<?= base_url("booking/store") ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                    body: JSON.stringify(data)
                });
                let result = await res.json();
                if (res.ok) {
                    Swal.fire('Booking Berhasil', 'Kode booking: <b>' + escapeHtml(result.data.kode_booking) + '</b><br>' + escapeHtml(result.data.nama_pasien) + ' · ' + escapeHtml(result.data.nama_poliklinik), 'success');
                    e.target.reset();
                    document.getElementById('inputTanggalBooking').valueAsDate = new Date();
                    resetPilihanPasien();
                    setTimeout(() => location.reload(), 1200);
                } else {
                    Swal.fire('Error', result.message || JSON.stringify(result.messages), 'error');
                }
            } catch (e) {
                Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
            }
        });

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
                    location.reload();
                });
            } catch (e) {
                Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
            }
        }

        async function batalBooking(id, kode) {
            const r = await Swal.fire({
                title: 'Batalkan booking?',
                html: 'Booking <strong>' + escapeHtml(kode) + '</strong> akan dibatalkan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Batalkan',
                cancelButtonText: 'Tidak'
            });
            if (!r.isConfirmed) return;
            try {
                let res = await fetch('<?= base_url("booking/batal") ?>/' + id, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': CSRF_TOKEN }
                });
                let result = await res.json();
                Swal.fire(res.ok ? 'Berhasil' : 'Error', result.message, res.ok ? 'success' : 'error');
                if (res.ok) location.reload();
            } catch (e) {
                Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
            }
        }

        // ---- Edit booking terjadwal (tanggal, jam, poli, keluhan) ----
        const modalEditBooking = new bootstrap.Modal(document.getElementById('modalEditBooking'));

        function bukaModalEdit(btn) {
            const b = JSON.parse(btn.getAttribute('data-booking'));
            document.getElementById('editBookingId').value = b.id;
            document.getElementById('editBookingInfo').innerHTML = '<b>' + escapeHtml(b.kode_booking) + '</b> · ' + escapeHtml(b.nama_pasien) + '<br><span class="text-muted">Pasien tidak bisa diubah — ganti pasien = booking baru.</span>';
            document.getElementById('editTanggalBooking').value = b.tanggal_booking || '';
            document.getElementById('editJam').value = (b.jam || '').substring(0, 5);
            document.getElementById('editPoli').value = b.kode_poliklinik || '';
            document.getElementById('editKeluhan').value = b.keluhan || '';
            modalEditBooking.show();
        }

        document.getElementById('formEditBooking').addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = document.getElementById('editBookingId').value;
            const data = {
                tanggal_booking: document.getElementById('editTanggalBooking').value,
                jam: document.getElementById('editJam').value,
                kode_poliklinik: document.getElementById('editPoli').value,
                keluhan: document.getElementById('editKeluhan').value
            };
            try {
                let res = await fetch('<?= base_url("booking/update") ?>/' + id, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                    body: JSON.stringify(data)
                });
                let result = await res.json();
                if (res.ok) {
                    modalEditBooking.hide();
                    Swal.fire('Berhasil', result.message || 'Booking berhasil diubah.', 'success');
                    setTimeout(() => location.reload(), 1200);
                } else {
                    Swal.fire('Error', result.message || JSON.stringify(result.messages), 'error');
                }
            } catch (e) {
                Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
            }
        });

        // ---- Hapus booking terjadwal secara permanen (beda dengan Batal) ----
        async function hapusBooking(id, kode) {
            const r = await Swal.fire({
                title: 'Hapus booking?',
                html: 'Booking <strong>' + escapeHtml(kode) + '</strong> akan <strong>dihapus permanen</strong> dan tidak bisa dikembalikan. Berbeda dengan Batal — booking yang dibatalkan masih tersimpan sebagai riwayat.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Tidak'
            });
            if (!r.isConfirmed) return;
            try {
                let res = await fetch('<?= base_url("booking/hapus") ?>/' + id, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': CSRF_TOKEN }
                });
                let result = await res.json();
                Swal.fire(res.ok ? 'Berhasil' : 'Error', result.message, res.ok ? 'success' : 'error');
                if (res.ok) location.reload();
            } catch (e) {
                Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
            }
        }
    </script>
</body>

</html>
