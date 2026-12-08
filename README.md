# 🩺 Fahmi-Klinik — Sistem Pencatatan & Pendaftaran Pasien

**Fahmi-Klinik** adalah aplikasi web untuk pencatatan pasien, pendaftaran
poliklinik, dan laporan kunjungan di klinik. Dibangun dengan
**CodeIgniter 4 (PHP 8.2+)** dan **MySQL**, dengan antarmuka dashboard AJAX
tanpa refresh halaman.

## ✨ Fitur

- **Badge poliklinik beda warna tiap poli** (Umum teal, Gigi biru, Anak
  kuning, dst — warna stabil per kode poli, poli baru ikut kebagian warna
  berikutnya) di tabel pendaftaran, laporan, riwayat, dan chip dashboard
- **Tombol dialog konfirmasi hapus pasien** dibuat sama tinggi dan sejajar
  (ikon tempat sampah tidak lagi membuat tombol "Ya, Hapus!" lebih tinggi
  dari "Batal")

**Admin (petugas / loket)**
- Dashboard pasien: tambah, edit, hapus, dan cari pasien (live search nama / No. RM)
- Pendaftaran pasien baru ke poliklinik, lengkap dengan bukti pendaftaran yang bisa dicetak
- **Nomor antrian & status pendaftaran:** setiap pendaftaran otomatis mendapat
  nomor antrian (urut per poliklinik per hari, mulai dari 1 setiap hari).
  Nomor tampil berhuruf per poli — Umum `A-001`, Gigi `B-001`, Anak `C-001`
  (huruf diatur di halaman Poliklinik, 1 huruf A-Z unik antar poli; nomor
  di database tetap angka, yang berubah hanya tampilannya — di tabel,
  detail, tiket, portal, riwayat, ruang dokter, dan layar antrean, dan
  panggilan suara menyebut hurufnya: "Nomor antrean A 001 ...").
  Status berjalan `menunggu` → `dipanggil` → `diperiksa` → `selesai`
  (atau `batal`); `terlewat` bisa dipanggil lagi; `diperiksa` tidak bisa
  terlewat. Petugas bisa memanggil pasien berikutnya per poliklinik dari
  halaman pendaftaran, dan bukti pendaftaran menampilkan nomor antrian
  besar beserta statusnya. Kalau pasien kelewat saat dipanggil, tombol **Panggil Ulang**
  memanggil lagi nomor yang sama tanpa mengubah urutan antrian
- **Tiket antrean cetak:** setiap pendaftaran bisa dicetak tiketnya (dari
  tombol **Tiket** di tabel, dari halaman detail, atau langsung setelah
  berhasil mendaftar) — nomor besar, nama, No. RM, poli, waktu daftar, dan
  estimasi waktu tunggu (± menit dan jumlah antrean di depan, dihitung dari
  durasi rata-rata per pasien di poliklinik itu)
- **Bukti pendaftaran cetak (1 lembar A4):** dari tombol **Bukti** di tabel
  pendaftaran (samping tombol Tiket) atau dari halaman detail — kop
  Fahmi-Klinik, No. Pendaftaran, nomor antrean berhuruf, nama, No. RM, NIK,
  tanggal lahir, jenis kelamin, alamat, No. HP, alergi, poliklinik, waktu
  daftar, status, badge Jalur Prioritas bila prioritas, dan estimasi tunggu;
  bawahnya kolom tanda tangan Petugas dan Pasien. Dicetak lewat tombol
  **Cetak Bukti** (URL: `/pendaftaran/bukti/{id}`)
- **Daftar Pendaftaran Hari Ini realtime:** tabel, kartu ringkasan, dan
  seksi Check-In Janji Temu Hari Ini diperbarui otomatis tiap 5 detik
  dengan filter yang sedang dipilih (tanggal/poli/status) — tanpa reload
  halaman. Pembaruan dijeda otomatis saat ada modal atau dialog terbuka,
  saat pengguna sedang mengisi form pendaftaran, atau saat tab tidak aktif;
  tombol **Jeda / Lanjutkan** di samping indikator "Terakhir: HH:MM:SS WIB"
  menjeda atau melanjutkan pembaruan manual
- **Jalur prioritas:** pendaftaran bisa dicentang sebagai prioritas (lansia
  ≥60 thn, ibu hamil, disabilitas) — pasien prioritas dipanggil lebih dulu
  dari pasien reguler di poliklinik yang sama, dan ditandai badge
  "Prioritas" di tabel pendaftaran, kartu ringkasan, dan layar antrean
- **Status Terlewat:** pasien yang dipanggil tapi tidak datang bisa ditandai
  **Terlewat** (dari status Menunggu atau Dipanggil), lalu dipanggil lagi
  lewat tombol **Panggil Lagi** — tanpa kehilangan tempatnya di antrean.
  Terlewat tidak bisa langsung Selesai; pilihannya hanya Panggil Lagi atau
  Batal
- **Status Diperiksa & Ruang Dokter (SOAP):** pasien yang sudah masuk ruang
  dokter berstatus **Diperiksa** (dari Dipanggil, tidak bisa Terlewat lagi).
  Menu **Ruang Dokter** di sidebar: pilih dokter bertugas (dropdown) —
  antrean polinya tampil di kolom kiri (prioritas dulu, lalu nomor), tombol
  **Panggil Berikutnya** dan **Periksa** per baris. Pasien aktif tampil di
  kolom kanan lengkap dengan No. HP dan alergi, lalu dokter mengisi catatan
  **SOAP** (S keluhan dan A diagnosis wajib) dan klik **Selesai Periksa** —
  rekam medis tersimpan dan status menjadi Selesai dengan nama dokter itu.
  Dokter yang belum ditautkan ke poliklinik + ruangan di menu **Dokter**
  tidak menampilkan antrean sampai ditautkan. SOAP tampil di halaman
  detail pendaftaran, riwayat pasien, dan portal pasien (diagnosis)
- **Riwayat pasien di Ruang Dokter:** saat ada pasien aktif (Dipanggil /
  Diperiksa), di bawah banner pasien tampil riwayat kunjungan pasien itu
  sebelumnya — tanggal, poliklinik, dokter pemeriksa, diagnosis, plus
  keluhan dan resep (bisa dibuka per baris). Maksimal 5 kunjungan terakhir;
  bila lebih, tertulis "dan N kunjungan sebelumnya". Pasien tanpa riwayat
  menampilkan "Belum ada kunjungan sebelumnya." Berlaku di Ruang Dokter
  admin maupun dokter (`/dokter/ruang`)
- **Cetak resep:** dari resep yang tersimpan di SOAP (`soap_p`), dokter
  atau admin bisa mencetak resep — tombol **Resep** di daftar "Selesai
  Diperiksa Hari Ini" di Ruang Dokter (hanya bila ada resep) dan di
  **Riwayat Saya** dokter. Halaman resep (`/pemeriksaan/resep/{id}` untuk
  admin; `/dokter/ruang/resep/{id}` untuk dokter) berisi data pasien
  (nama, No. RM, umur, alamat), dokter + poliklinik + ruangan, diagnosis,
  dan isi resep bernomor gaya R/ — muat 1 lembar A4. Dokter hanya bisa
  mencetak resep dari pemeriksaannya sendiri
- **No. HP & alergi pasien:** form pendaftaran punya field No. HP dan
  Alergi (opsional) — tampil di halaman detail, kartu Informasi Pasien di
  portal (bila ada), dan banner pasien aktif di Ruang Dokter
- **Booking janji temu + check-in:** menu **Booking** — buat janji temu
  (kode `BKG-YYYYMMDD-001` per hari; NIK 16 digit, tanggal tidak boleh
  lampau, cari pasien terdaftar untuk isi otomatis). Di halaman
  **Pendaftaran** ada seksi **Check-In Janji Temu Hari Ini** dan di halaman
  Booking ada tombol **Check-In** — hanya pada tanggal booking — yang
  membuat pendaftaran baru hari itu dengan nomor antrian (logika nomor
  yang sama seperti loket) dan menampilkan nomornya beserta tombol Tiket.
  Booking yang sudah check-in atau batal tidak bisa check-in lagi
- **Tutup Hari:** menu **Tutup Hari** — ringkasan hari ini (total,
  menunggu, dipanggil, diperiksa, terlewat, selesai, batal) dan tombol
  **Tutup Hari** (konfirmasi dulu). Semua antrean yang masih menggantung
  dibatalkan dan ringkasannya disimpan ke arsip harian; satu hari hanya
  bisa ditutup sekali — setelah itu tombol nonaktif dan tertulis "Hari Ini
  Sudah Ditutup". Daftar arsip penutupan sebelumnya tampil di halaman yang
  sama
- **Layar antrian ruang tunggu:** halaman publik `/layar-antrian` untuk TV /
  monitor — nomor yang sedang dipanggil ditampilkan besar, lengkap dengan
  daftar tunggu per poliklinik; diperbarui otomatis tiap 5 detik, tanpa perlu
  login, dengan tombol layar penuh dan bunyi panggilan (opsional). Kalau
  suara dinyalakan, panggilan juga **diucapkan** (Text-to-Speech Bahasa
  Indonesia: "Nomor antrean ..., atas nama ..., silakan menuju ke ..."),
  dan tombol **Ulangi Panggilan** mengulang bunyi + suara panggilan terakhir
- **Pendaftaran terhubung ke data pasien:** form pendaftaran bisa mencari
  pasien yang sudah terdaftar (nama / No. RM / NIK) dan mengisi otomatis —
  tidak perlu ketik ulang dan tidak ada lagi data ganda. Pasien baru boleh
  dikosongkan No. RM-nya — dibuat otomatis `RM-XXXXX`. Setiap pendaftaran
  langsung tercatat sebagai kunjungan di tabel `pasien`, jadi langsung masuk
  riwayat kunjungan dan laporan pasien
- **Edit pendaftaran:** pendaftaran yang masih `menunggu` bisa diubah
  (nama, tanggal lahir, alamat, jenis kelamin, poli, tanggal). Pindah poli
  atau tanggal menghitung ulang nomor antrian; baris kunjungan terkait ikut
  diperbarui. Pendaftaran yang dibatalkan ikut menghapus kunjungan yang
  dibuatnya (batal bukan kunjungan)
- **Catatan pemeriksaan:** saat status menjadi `selesai`, petugas bisa
  menuliskan diagnosa / tindakan / obat. Catatan tampil di bukti pendaftaran
  dan di portal pasien, dan bisa diubah dari halaman detail.
  **Nama dokter pemeriksa wajib dicatat** saat menyelesaikan pendaftaran —
  karena catatan itu sumbernya dari dokter yang memeriksa, bukan dari
  petugas loket. Nama dokter tampil di detail, riwayat pasien, portal
  pasien, dan export CSV
- **Master data poliklinik:** daftar poli (Poli Umum, Poli Gigi, Poli Anak)
  disimpan di tabel `poliklinik` dan dikelola dari halaman **Poliklinik**
  (tambah poli, aktif/nonaktif, atur **durasi rata-rata per pasien** dalam
  menit — dipakai estimasi waktu tunggu di tiket antrean) — form pendaftaran,
  filter, ringkasan antrian, dan laporan semuanya membaca dari satu sumber
  yang sama
- Laporan per poliklinik dan laporan per pasien (filter rentang tanggal)
- **Export laporan ke CSV:** kedua halaman laporan punya tombol Export CSV —
  filenya mengikuti filter yang sedang aktif dan langsung terbuka rapi di
  Excel (pemisah ';' + BOM UTF-8)
- Riwayat kunjungan pasien (cari berdasarkan nama / No. RM)
- **Riwayat pemeriksaan pasien:** klik tombol jam di tiap baris tabel pasien
  untuk melihat satu halaman timeline pasien itu —
  semua kunjungan + pendaftaran + catatan pemeriksaannya, terbaru dulu
- **Statistik dashboard:** kartu ringkasan (total pasien, kunjungan hari ini,
  menunggu, selesai hari ini) dan grafik kunjungan 7 hari terakhir beserta
  rincian per poli hari ini
- REST API JSON `/api/pasien` (CRUD), terlindungi login admin
- **Master data dokter:** menu Dokter di sidebar admin — tambah, ubah,
  hapus, dan aktif/nonaktifkan dokter beserta informasinya (kode, nama,
  spesialisasi, nomor telepon, alamat). Kode otomatis DOK-001, dst.
  Dokter bisa ditautkan ke **poliklinik dan ruangan** (dipakai Ruang Dokter).
  Tiap dokter punya **jadwal praktik** (tombol **Jadwal** di tiap baris —
  tambah hari + jam mulai/selesai, hapus baris; satu hari hanya sekali per
  dokter). Jadwal hari ini tampil di header **Ruang Dokter** ("Jadwal hari
  ini: 08:00–16:00" atau "Tidak praktik hari ini"), dan form **Booking**
  menampilkan dokter yang praktik di poli + tanggal yang dipilih (atau
  peringatan bila tidak ada dokter yang praktik hari itu — booking tetap
  bisa disimpan)
- **Sidebar admin:** semua menu admin (Dashboard, Pendaftaran, Booking,
  Riwayat, Lap. Poli, Lap. Pasien, Poliklinik, Dokter, Ruang Dokter, Tutup
  Hari, Layar Antrian) ada di sidebar kiri;
  di layar kecil sidebar disembunyikan dan dibuka lewat tombol hamburger

**Pasien (portal publik — tanpa akun, tanpa login)**
- Buka `/pasien`, masukkan NIK saja (16 digit angka) — lalu melihat profil
  lengkap (nama, No. RM, NIK, tanggal lahir, jenis kelamin, alamat),
  riwayat kunjungannya sendiri (bisa difilter per bulan), **dan pendaftaran
  & antriannya sendiri** (nomor antrian, poliklinik, status, catatan pemeriksaan)
- **Riwayat pemeriksaan sendiri:** semua diagnosa / tindakan dari
  pemeriksaan yang sudah selesai, dalam satu daftar kronologis
**Keamanan**
- Login admin memakai akun di database (`admins`) dengan password hash bcrypt —
  bukan hardcode di kode
- Perlindungan CSRF aktif untuk semua request POST/PUT/DELETE (fetch mengirim
  header `X-CSRF-TOKEN`)
- Output data pasien di-escape untuk mencegah XSS
- File `.env` tidak di-commit (lihat `.env.example`); file runtime
  (`writable/debugbar`, `writable/logs`, `writable/session`) tidak di-commit

## 🗂️ Struktur data

| Tabel | Isi |
| --- | --- |
| `pasien` | nama, No. RM, NIK (16 digit), tanggal kunjungan. Satu baris = satu kunjungan |
| `pendaftaran` | No. pendaftaran (unik), nomor antrian (urut per poli per hari), status (menunggu/dipanggil/diperiksa/terlewat/selesai/batal), prioritas, No. RM, NIK, No. HP, alergi, keluhan, kunjungan_id (tautan ke baris kunjungan di `pasien`), nama, tanggal lahir, alamat, jenis kelamin, kode & nama poliklinik, catatan pemeriksaan, dokter pemeriksa, tanggal pendaftaran |
| `pemeriksaan` | rekam medis SOAP per pendaftaran (pendaftaran_id unik): nama dokter, S (keluhan), O (tanda vital), A (diagnosis), P (resep/rencana) |
| `booking` | janji temu: kode booking (unik, BKG-YYYYMMDD-001 per hari), nama, NIK, No. RM, tanggal booking, poli, jam, tanggal lahir, alamat, jenis kelamin, keluhan, No. HP, status (terjadwal/check-in/batal), pendaftaran_id (diisi saat check-in) |
| `arsip_harian` | arsip penutupan harian: tanggal (unik), total pendaftaran, selesai, dibatalkan |
| `jadwal_dokter` | jadwal praktik dokter: dokter_id, hari (Senin–Minggu), jam mulai, jam selesai, aktif (unik dokter_id + hari) |
| `poliklinik` | master data poliklinik: kode (unik), nama, huruf antrean (unik, A/B/C), durasi rata-rata per pasien, aktif |
| `dokter` | master data dokter: kode (unik), nama, spesialisasi, kode poliklinik, ruangan, nomor telepon, alamat, aktif |
| `admins` | akun admin: username (unik), password (hash) |

## 🛠️ Persyaratan

1. **XAMPP** dengan **PHP 8.2 atau lebih tinggi** (atau PHP + MySQL/MariaDB terpisah)
2. Web browser modern
3. Command Prompt / Terminal

## 🚀 Instalasi

### 1. Pindahkan folder proyek
Salin folder proyek ke direktori web server, misalnya:
`C:\xampp\htdocs\Fahmi-Klinik`

### 2. Konfigurasi lingkungan
Salin `.env.example` menjadi `.env`, lalu sesuaikan database dan `baseURL`:
```env
app.baseURL = 'http://localhost:8080/'
database.default.hostname = localhost
database.default.database = db_fahmi_klinik
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

### 3. Buat database dan jalankan migrasi + seeder
1. Aktifkan **Apache** dan **MySQL** di XAMPP Control Panel.
2. Buat database baru bernama **`db_fahmi_klinik`** di phpMyAdmin.
3. Di terminal, masuk ke folder proyek dan jalankan:
   ```cmd
   php spark migrate
   php spark db:seed AdminSeeder
   php spark db:seed DemoSeeder
   php spark db:seed PoliklinikSeeder
   ```
   `AdminSeeder` membuat akun admin awal, `DemoSeeder` mengisi data pasien
   dan pendaftaran demo (semua data fiktif),
   `PoliklinikSeeder` mengisi master data poliklinik (Poli Umum, Poli Gigi,
   Poli Anak). `DemoSeeder` juga memastikan ketiga poli itu ada, jadi
   `PoliklinikSeeder` boleh dilewati kalau `DemoSeeder` sudah dijalankan.

   Alternatif: import file `db_fahmi_klinik.sql` di phpMyAdmin untuk membuat
   tabel beserta data demo (akun admin tetap dibuat lewat seeder di atas,
   agar password tersimpan sebagai hash).

### 4. Jalankan server
```cmd
php spark serve
```
Server aktif di 👉 **`http://localhost:8080`** — halaman awalnya landing publik
(tanpa login) dengan menu Cek Pendaftaran; dashboard admin ada di
**`/dashboard**` (setelah login).

## ☁️ Deploy ke InfinityFree

Untuk memindahkan aplikasi ke hosting gratis InfinityFree supaya bisa
dibuka dari internet, ikuti panduan lengkap di
**[`DEPLOY-INFINITYFREE.md`](DEPLOY-INFINITYFREE.md)** (buat subdomain,
buat database, import `db_fahmi_klinik.sql` + `deploy/admin_awal.sql`,
upload file, isi `.env`, lalu ganti password admin). File zip deploy
(`fahmi-klinik-infinityfree.zip`) berisi seluruh aplikasi yang siap
upload. Ringkasnya: di server **tidak perlu** `php spark migrate` —
dump sudah berisi skema lengkap; admin pertama dibuat lewat
`deploy/admin_awal.sql` di phpMyAdmin, lalu passwordnya diganti
lewat menu **Ganti Password** di sidebar admin.

## 🔑 Akun demo

> ⚠️ **Segera ganti password akun demo setelah instalasi pertama.**

| Peran | Login |
| --- | --- |
| Admin | Username `admin` / password `admin123` (dibuat `AdminSeeder`) |
| Dokter | Username nama depan dokter / password awal `dokter123` (dibuat `DemoSeeder`) — lihat tabel di bawah |

Pasien tidak perlu akun: buka `/pasien` lalu masukkan NIK atau No. RM.

## 🩺 Login Dokter

Dokter punya akun dan halaman sendiri, terpisah dari admin:

- **Login:** buka `http://localhost:8080/login-dokter` (atau klik "Masuk sebagai Dokter" di bawah kartu login admin). Setelah login, dokter langsung masuk ke **Ruang Dokter** (`/dokter/ruang`) — hanya antrean polikliniknya sendiri yang tampil, tanpa dropdown pilih dokter.
- **Halaman dokter:** Ruang Dokter (panggil, periksa, SOAP, selesai), **Riwayat Saya** (`/dokter/riwayat` — hanya pemeriksaan dokter itu), dan **Ganti Password** (`/dokter/ganti-password`). Dokter tidak bisa membuka halaman admin (`/dashboard`, `/pendaftaran`, `/dokter`, dan lain-lain); session admin juga tidak berlaku di halaman dokter, dan sebaliknya.
- **Akun demo dokter** (password awal semuanya `dokter123`):

| Dokter | Username | Poliklinik |
| --- | --- | --- |
| dr. Ahmad Hidayat | `ahmad` | Poli Umum |
| drg. Maya Kusuma | `maya` | Poli Gigi |
| dr. Sari Wijaya | `sari` | Poli Anak |
| dr. Budi Santoso | `budi` | Poli Umum |
| dr. Rina Marlina | `rina` | Poli Umum |
| drg. Andi Firmansyah | `andi` | Poli Gigi |
| dr. Dewi Anggraini | `dewi` | Poli Anak |
| dr. Eko Prasetyo | `eko` | Poli Umum |
| drg. Sinta Puspita | `sinta` | Poli Gigi |
| dr. Fajar Nugroho | `fajar` | Poli Anak |

- **Admin mengelola akun dokter** dari menu **Dokter** (kolom Akun): **Buat Akun** (username otomatis dari nama depan, password awal `dokter123` — kredensial ditampilkan sekali di dialog), **Reset Password** (kembali ke `dokter123`), dan **Aktifkan/Nonaktifkan Akun** (akun nonaktif tidak bisa login). Akun hanya bisa dibuat untuk dokter aktif.
- **Dokter ganti password sendiri** dari menu Ganti Password (password lama + baru min. 6 karakter + konfirmasi).
- **Dokter tanpa poliklinik** yang tertaut akan melihat pesan untuk minta admin menautkannya di menu Dokter.

## 🧪 Fitur untuk diuji

1. **Autentikasi:** akses langsung `http://localhost:8080/api/pasien` saat belum
   login — Anda akan mendapat **HTTP 401 Unauthorized** (JSON).
2. **Dashboard AJAX:** tambah, edit, dan hapus pasien tanpa refresh halaman.
3. **Kunjungan berulang (NIK duplikat):** masukkan NIK yang sama beberapa kali — tabel akan
   menampilkan badge `🔄 Xx Kunjungan (NIK Duplikat)`.
4. **Pendaftaran:** buka `/pendaftaran`, daftarkan pasien, lalu buka detailnya
   dan cetak bukti pendaftaran.
5. **Nomor antrian & status:** daftarkan dua pasien ke poli yang sama —
   nomor antriannya berurutan (001, 002); poli lain mulai lagi dari 001.
   Klik **Panggil Berikutnya** di kartu poliklinik — pasien pertama berubah
   jadi `Dipanggil`; klik **Selesai** untuk menandainya selesai.
   Ubah filter tanggal / poli / status untuk melihat antrian lain.
6. **Alur yang terhubung:** di form pendaftaran, ketik "Andi" di kotak
   Cari Pasien — pilih Andi Pratama, dan form terisi otomatis dari datanya.
   Daftarkan pasien baru tanpa mengisi No. RM — No. RM dibuat otomatis.
   Setelah mendaftar, cek dashboard: kunjungan pasien itu bertambah, dan
   buka `/pasien` lalu masukkan NIK pasien itu — pendaftaran dan nomor
   antriannya tampil di portal pasien.
7. **Edit & catatan:** pendaftaran yang masih `Menunggu` punya tombol
   **Edit** — ubah polinya dan nomor antriannya dihitung ulang. Saat klik
   **Selesai**, isi catatan pemeriksaan; catatan tampil di detail
   pendaftaran dan di portal pasien.
8. **Kelola poli:** buka `/poliklinik` — tambah poli baru (mis. POL-004
   Poli Kulit), dan poli itu langsung muncul di form pendaftaran.
9. **Laporan & riwayat:** buka `/pendaftaran/laporan` dan
   `/pendaftaran/riwayat`.
10. **Statistik dashboard:** di dashboard (`/dashboard`), kartu ringkasan menampilkan
    total pasien, kunjungan hari ini, dan status antrian hari ini; grafik
    batang menunjukkan kunjungan 7 hari terakhir.
11. **Riwayat pemeriksaan:** di tabel pasien, klik tombol jam di baris Andi
    Pratama — halaman timeline menampilkan kunjungannya (20 Nov 2026:
    selesai + catatan batuk ringan; 1 Des 2026: dipanggil). Buka `/pasien`
    lalu masukkan NIK Andi Pratama — kartu "Riwayat Pemeriksaan Saya"
    menampilkan catatan pemeriksaannya.
12. **Export CSV:** di `/pendaftaran/laporan`, atur filter tanggal lalu klik
    **Export CSV** — file `.csv` terunduh dan terbuka rapi di Excel.
13. **Nama dokter pemeriksa:** selesaikan satu pendaftaran yang masih
    `Dipanggil` — form meminta nama dokter (wajib) dan catatan. Coba
    kosongkan nama dokternya: status tidak berubah dan muncul pesan
    "Nama dokter pemeriksa wajib diisi." Nama dokter tampil di detail,
    riwayat pasien, dan portal pasien.
14. **Cetak bukti:** di halaman detail pendaftaran, klik **Cetak Bukti
    Pendaftaran** — yang tercetak hanya struk ringkas (no pendaftaran,
    nomor antrian, data pasien, poli, catatan + dokter). Header, tombol,
    dan form edit tidak ikut tercetak.
15. **Responsif (mobile):** buka aplikasi di HP atau perkecil jendela
    browser ke lebar ponsel — menu atas berubah jadi tombol hamburger
    (ketuk untuk membuka menu), tabel bisa digeser ke kanan untuk melihat
    kolom yang tersembunyi (mis. kolom Aksi di daftar pasien), dan
    tidak ada bagian halaman yang terpotong. Di desktop tampilannya
    tetap seperti biasa.
16. **Layar antrian:** buka `http://localhost:8080/layar-antrian` tanpa login
    (atau klik **Layar Antrian** di menu halaman pendaftaran) — tampil nomor
    yang sedang dipanggil dan daftar tunggu per poli. Daftarkan pasien baru
    lalu panggil lewat tombol **Panggil Berikutnya** di `/pendaftaran` —
    layar ikut berubah dalam 5 detik. Tombol **Suara** membunyikan nada
    saat nomor baru dipanggil; tombol **Layar Penuh** untuk TV.
17. **No. RM tidak ganda:** daftarkan pasien yang NIK-nya sudah terdaftar,
    tapi kosongkan kolom No. RM — pendaftaran memakai No. RM lama pasien
    tersebut, bukan membuat No. RM baru. (Pasien yang benar-benar baru
    tetap mendapat No. RM baru otomatis.)
18. **Panggil ulang:** setelah memanggil satu nomor, klik **Panggil Ulang**
    di kartu poliklinik yang sama — nomor yang sama dipanggil lagi (layar
    antrian berkedip dan berbunyi lagi), urutan antrian tidak berubah.
    Kalau belum ada nomor yang dipanggil di poli itu, tampil pesan
    "Belum ada nomor yang dipanggil di poliklinik ini."
19. **Ruang Dokter + SOAP:** buka `/ruang-dokter` — pilih dr. Ahmad Hidayat
    (Poli Umum, Ruang 1). Daftarkan dua pasien ke Poli Umum, satu
    prioritas. Klik **Panggil Berikutnya** — pasien prioritas dipanggil
    dulu. Klik **Periksa** di baris pasien (atau **Mulai Periksa** di
    banner) — status menjadi `Diperiksa` dan layar antrian tetap
    menampilkan nomornya sebagai sedang dilayani. Isi form SOAP (S dan A
    wajib — coba kosongkan: muncul pesan wajib diisi dan status tidak
    berubah), lalu klik **Simpan Rekam Medis & Selesaikan Konsultasi** —
    status menjadi Selesai, dokter pemeriksa terisi, dan SOAP tampil di
    halaman detail pendaftaran. Coba ubah status Diperiksa jadi Terlewat
    dari halaman pendaftaran — ditolak.
20. **Booking + check-in:** buka `/booking` — sudah ada satu booking demo
    (Siti Rahma, Poli Gigi, hari ini, Terjadwal). Buat booking baru dengan
    NIK salah (ditolak) dan tanggal lampau (ditolak). Klik **Check-In**
    pada booking hari ini — nomor antrian terbit beserta tombol Tiket;
    klik Check-In lagi pada booking yang sama — ditolak. Booking besok
    tidak bisa check-in hari ini. Di halaman `/pendaftaran`, seksi
    **Check-In Janji Temu Hari Ini** menampilkan booking hari ini yang
    masih terjadwal.
21. **Tutup Hari:** buka `/tutup-hari` — ringkasan hari ini tampil per
    status (termasuk Diperiksa). Klik **Tutup Hari** dan konfirmasi —
    semua antrean yang masih menggantung menjadi Batal, arsip tersimpan,
    dan tombol berubah menjadi "Hari Ini Sudah Ditutup". Klik lagi —
    ditolak. Pendaftaran yang sudah Selesai tetap Selesai.

## ⚠️ Troubleshooting
- **"Database connection failed":** pastikan MySQL di XAMPP aktif dan nama
  database di phpMyAdmin sama dengan di `.env` (`db_fahmi_klinik`).
- **Error PHP Version:** pastikan PHP 8.2 atau di atasnya (`php -v`).
- **Tabel `pendaftaran` tidak ada:** pastikan migrasi sudah dijalankan
  (`php spark migrate`) — tabel ini dibuat oleh migrasi, bukan hanya oleh SQL dump.
- **Login admin gagal setelah migrasi:** pastikan `AdminSeeder` sudah dijalankan.
