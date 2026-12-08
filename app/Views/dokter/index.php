<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Dokter | Fahmi-Klinik</title>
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
    </style>
</head>

<body class="admin-layout">
    <?= $this->include('partials/admin_sidebar') ?>

    <main class="container my-5">
        <!-- Form tambah dokter (lebar penuh, field bersebelahan) -->
        <div class="custom-card p-4 mb-4">
            <h5 class="fw-bold mb-2"><i class="bi bi-plus-circle text-teal"></i> Tambah Dokter</h5>
            <p class="text-muted small">Data dokter tersimpan beserta informasinya: spesialisasi, nomor telepon, alamat, dan status aktif.</p>
            <form action="<?= base_url('dokter/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label text-muted small">Kode Dokter</label>
                        <input type="text" class="form-control" name="kode_dokter" placeholder="Otomatis (DOK-001)">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label text-muted small">Nama Dokter *</label>
                        <input type="text" class="form-control" name="nama_dokter" placeholder="Contoh: dr. Ahmad Hidayat" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted small">Spesialisasi *</label>
                        <input type="text" class="form-control" name="spesialisasi" placeholder="Contoh: Dokter Umum" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted small">Poliklinik</label>
                        <select class="form-select" name="kode_poliklinik">
                            <option value="">- Belum ditautkan -</option>
                            <?php foreach ($polis as $p): ?>
                                <option value="<?= esc($p['kode']) ?>"><?= esc($p['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">Ditautkan supaya antrean polinya tampil di Ruang Dokter.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted small">Ruangan</label>
                        <input type="text" class="form-control" name="ruangan" placeholder="Contoh: Ruang Melati">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted small">No. Telepon</label>
                        <input type="text" class="form-control" name="no_telepon" placeholder="Contoh: 0812-3456-7890">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label text-muted small">Alamat</label>
                        <input type="text" class="form-control" name="alamat" placeholder="Contoh: Jl. Contoh No. 1, Jakarta Timur">
                    </div>
                </div>
                <button type="submit" class="btn btn-teal px-4 py-2 fw-semibold shadow-sm mt-3">Tambah
                    Dokter</button>
            </form>
        </div>

        <!-- Daftar dokter (lebar penuh supaya tabel muat) -->
        <div class="custom-card p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-person-badge text-teal"></i> Daftar Dokter</h5>
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Dokter</th>
                            <th>Spesialisasi</th>
                            <th>Poliklinik</th>
                            <th>Ruangan</th>
                            <th>No. Telepon</th>
                            <th>Alamat</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($dokters)): ?>
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">Belum ada dokter.</td>
                            </tr>
                        <?php else: ?>
                            <?php
                            $namaPoli = [];
                            foreach ($polis as $p) $namaPoli[$p['kode']] = $p['nama'];
                            ?>
                            <?php foreach ($dokters as $dokter): ?>
                                <tr>
                                    <td><span class="badge bg-light text-dark border"><?= esc($dokter['kode_dokter']) ?></span></td>
                                    <td class="fw-semibold text-nowrap"><?= esc($dokter['nama_dokter']) ?></td>
                                    <td class="text-nowrap"><?= esc($dokter['spesialisasi']) ?></td>
                                    <td class="text-nowrap"><?= !empty($dokter['kode_poliklinik']) ? esc($namaPoli[$dokter['kode_poliklinik']] ?? $dokter['kode_poliklinik']) : '<span class="text-muted">Belum ditautkan</span>' ?></td>
                                    <td class="text-nowrap"><?= esc($dokter['ruangan'] ?? '-') ?></td>
                                    <td class="text-nowrap"><?= esc($dokter['no_telepon'] ?? '-') ?></td>
                                    <td class="small"><?= esc($dokter['alamat'] ?? '-') ?></td>
                                    <td>
                                        <?php if ($dokter['aktif']): ?>
                                            <span class="badge rounded-pill px-3 py-2" style="background-color: #d1fae5; color: #065f46;">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge rounded-pill px-3 py-2" style="background-color: #e2e8f0; color: #475569;">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 btn-jadwal-dokter"
                                                data-id="<?= $dokter['id'] ?>"
                                                data-nama="<?= esc($dokter['nama_dokter']) ?>"
                                                data-bs-toggle="modal" data-bs-target="#modalJadwal">
                                                <i class="bi bi-calendar-week"></i> Jadwal
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 btn-edit-dokter"
                                                data-id="<?= $dokter['id'] ?>"
                                                data-kode="<?= esc($dokter['kode_dokter']) ?>"
                                                data-nama="<?= esc($dokter['nama_dokter']) ?>"
                                                data-spesialisasi="<?= esc($dokter['spesialisasi']) ?>"
                                                data-poli="<?= esc($dokter['kode_poliklinik'] ?? '') ?>"
                                                data-ruangan="<?= esc($dokter['ruangan'] ?? '') ?>"
                                                data-telepon="<?= esc($dokter['no_telepon'] ?? '') ?>"
                                                data-alamat="<?= esc($dokter['alamat'] ?? '') ?>"
                                                data-bs-toggle="modal" data-bs-target="#modalEditDokter">
                                                <i class="bi bi-pencil"></i> Ubah
                                            </button>
                                            <form action="<?= base_url('dokter/toggle') ?>/<?= $dokter['id'] ?>" method="post" class="d-inline">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                                    <?= $dokter['aktif'] ? 'Nonaktifkan' : 'Aktifkan' ?>
                                                </button>
                                            </form>
                                            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                                onclick="confirmHapusDokter(<?= $dokter['id'] ?>, '<?= esc($dokter['nama_dokter'], 'js') ?>')">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <p class="text-muted small mb-0">Dokter yang dinonaktifkan tetap tersimpan datanya, tapi tidak muncul di daftar dokter aktif.</p>
        </div>
    </main>

    <!-- Modal ubah dokter -->
    <div class="modal fade" id="modalEditDokter" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formEditDokter" method="post">
                    <?= csrf_field() ?>
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Ubah Data Dokter</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label text-muted small">Kode Dokter *</label>
                            <input type="text" class="form-control" name="kode_dokter" id="editKodeDokter" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Nama Dokter *</label>
                            <input type="text" class="form-control" name="nama_dokter" id="editNamaDokter" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Spesialisasi *</label>
                            <input type="text" class="form-control" name="spesialisasi" id="editSpesialisasi" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Poliklinik</label>
                            <select class="form-select" name="kode_poliklinik" id="editPoli">
                                <option value="">- Belum ditautkan -</option>
                                <?php foreach ($polis as $p): ?>
                                    <option value="<?= esc($p['kode']) ?>"><?= esc($p['nama']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Ruangan</label>
                            <input type="text" class="form-control" name="ruangan" id="editRuangan">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">No. Telepon</label>
                            <input type="text" class="form-control" name="no_telepon" id="editNoTelepon">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Alamat</label>
                            <textarea class="form-control" name="alamat" id="editAlamat" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-teal fw-semibold">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal jadwal praktik dokter -->
    <div class="modal fade" id="modalJadwal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Jadwal Praktik — <span id="jadwalDokterNama"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div id="jadwalList"></div>
                    <hr>
                    <h6 class="fw-bold mb-2">Tambah Jadwal</h6>
                    <form action="<?= base_url('dokter/jadwal/store') ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="dokter_id" id="jadwalDokterId">
                        <div class="row g-2">
                            <div class="col-4">
                                <label class="form-label text-muted small">Hari</label>
                                <select class="form-select" name="hari" required>
                                    <?php foreach ($hariList as $h): ?>
                                        <option value="<?= $h ?>"><?= $h ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-4">
                                <label class="form-label text-muted small">Jam Mulai</label>
                                <input type="time" class="form-control" name="jam_mulai" required>
                            </div>
                            <div class="col-4">
                                <label class="form-label text-muted small">Jam Selesai</label>
                                <input type="time" class="form-control" name="jam_selesai" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-teal fw-semibold mt-3">Tambah Jadwal</button>
                    </form>
                    <p class="text-muted small mt-2 mb-0">Satu hari hanya bisa sekali per dokter. Jadwal dipakai di header Ruang Dokter dan form Booking.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Form hapus (disubmit setelah konfirmasi SweetAlert) -->
    <form id="formHapusDokter" method="post" class="d-none">
        <?= csrf_field() ?>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const CSRF_TOKEN = '<?= csrf_hash() ?>';
        const CSRF_NAME = '<?= csrf_token() ?>';
        // Jadwal per dokter (id -> [{id, hari, jam_mulai, jam_selesai, aktif}]).
        const JADWAL_BY_DOKTER = <?= json_encode($jadwalByDokter) ?>;

        // Isi modal jadwal dari data tombol yang diklik.
        document.querySelectorAll('.btn-jadwal-dokter').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const id = btn.dataset.id;
                document.getElementById('jadwalDokterNama').textContent = btn.dataset.nama;
                document.getElementById('jadwalDokterId').value = id;
                const list = JADWAL_BY_DOKTER[id] || [];
                const wadah = document.getElementById('jadwalList');
                if (list.length === 0) {
                    wadah.innerHTML = '<p class="text-muted small mb-3">Belum ada jadwal. Tambahkan di bawah.</p>';
                    return;
                }
                wadah.innerHTML = list.map(function (j) {
                    const jam = String(j.jam_mulai).substring(0, 5) + '–' + String(j.jam_selesai).substring(0, 5) + ' WIB';
                    return '<div class="d-flex justify-content-between align-items-center border rounded-3 p-2 mb-2">'
                        + '<div><span class="fw-semibold">' + j.hari + '</span> <span class="text-muted small">' + jam + '</span></div>'
                        + '<form action="<?= base_url('dokter/jadwal/delete') ?>/' + j.id + '" method="post" class="d-inline">'
                        + '<input type="hidden" name="' + CSRF_NAME + '" value="' + CSRF_TOKEN + '">'
                        + '<button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2" title="Hapus jadwal"><i class="bi bi-trash"></i></button>'
                        + '</form></div>';
                }).join('');
            });
        });

        // Fallback bila CDN SweetAlert2 gagal dimuat: konfirmasi jadi alert() biasa.
        if (typeof Swal === 'undefined') {
            window.Swal = {
                fire: (o) => { const t = (typeof o === 'object' && o) ? (o.title || o.text || '') : o; if (t) alert(t); return Promise.resolve({ isConfirmed: true }); }
            };
        }

        // Isi modal ubah dari data tombol yang diklik.
        document.querySelectorAll('.btn-edit-dokter').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.getElementById('formEditDokter').action = '<?= base_url('dokter/update') ?>/' + btn.dataset.id;
                document.getElementById('editKodeDokter').value = btn.dataset.kode;
                document.getElementById('editNamaDokter').value = btn.dataset.nama;
                document.getElementById('editSpesialisasi').value = btn.dataset.spesialisasi;
                document.getElementById('editPoli').value = btn.dataset.poli || '';
                document.getElementById('editRuangan').value = btn.dataset.ruangan;
                document.getElementById('editNoTelepon').value = btn.dataset.telepon;
                document.getElementById('editAlamat').value = btn.dataset.alamat;
            });
        });

        // Konfirmasi hapus dokter.
        function confirmHapusDokter(id, nama) {
            Swal.fire({
                title: 'Hapus data dokter?',
                html: 'Apakah Anda yakin ingin menghapus dokter <strong>' + nama.replace(/</g, '&lt;') + '</strong>?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    confirmButton: 'btn btn-danger px-4 py-2 rounded-3 d-inline-flex align-items-center',
                    cancelButton: 'btn btn-secondary px-4 py-2 rounded-3 d-inline-flex align-items-center'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    var form = document.getElementById('formHapusDokter');
                    form.action = '<?= base_url('dokter/delete') ?>/' + id;
                    form.submit();
                }
            });
        }
    </script>
</body>

</html>
