# 🏥 Fahmi-RS — Sistem Pencatatan & Pendaftaran Pasien

**Fahmi-RS** (Fahmi-RSUD) adalah aplikasi web untuk pencatatan pasien, pendaftaran
poliklinik, dan laporan kunjungan di klinik / rumah sakit. Dibangun dengan
**CodeIgniter 4 (PHP 8.2+)** dan **MySQL**, dengan antarmuka dashboard AJAX
tanpa refresh halaman.

## ✨ Fitur

**Admin (petugas / loket)**
- Dashboard pasien: tambah, edit, hapus, dan cari pasien (live search nama / No. RM)
- Statistik **Top 5 kunjungan terbanyak** (dihitung dari kunjungan berulang per NIK)
- Pendaftaran pasien baru ke poliklinik, lengkap dengan bukti pendaftaran yang bisa dicetak
- Laporan per poliklinik dan laporan per pasien (filter rentang tanggal)
- Riwayat kunjungan pasien (cari berdasarkan nama / No. RM)
- REST API JSON `/api/pasien` (CRUD + top-visits), terlindungi login admin

**Pasien**
- Registrasi akun portal pasien (terhubung ke data pasien berdasarkan NIK)
- Login portal pasien, lalu melihat profil dan riwayat kunjungannya sendiri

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
| `pasien_akun` | akun portal pasien: username, email, password (hash), terhubung ke `pasien` |
| `pendaftaran` | No. pendaftaran (unik), No. RM, nama, tanggal lahir, alamat, jenis kelamin, kode & nama poliklinik, tanggal pendaftaran |
| `admins` | akun admin: username (unik), password (hash) |

## 🛠️ Persyaratan

1. **XAMPP** dengan **PHP 8.2 atau lebih tinggi** (atau PHP + MySQL/MariaDB terpisah)
2. Web browser modern
3. Command Prompt / Terminal

## 🚀 Instalasi

### 1. Pindahkan folder proyek
Salin folder proyek ke direktori web server, misalnya:
`C:\xampp\htdocs\Fahmi-RS`

### 2. Konfigurasi lingkungan
Salin `.env.example` menjadi `.env`, lalu sesuaikan database dan `baseURL`:
```env
app.baseURL = 'http://localhost:8080/'
database.default.hostname = localhost
database.default.database = db_fahmi_rs
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

### 3. Buat database dan jalankan migrasi + seeder
1. Aktifkan **Apache** dan **MySQL** di XAMPP Control Panel.
2. Buat database baru bernama **`db_fahmi_rs`** di phpMyAdmin.
3. Di terminal, masuk ke folder proyek dan jalankan:
   ```cmd
   php spark migrate
   php spark db:seed AdminSeeder
   php spark db:seed DemoSeeder
   ```
   `AdminSeeder` membuat akun admin awal, `DemoSeeder` mengisi data pasien,
   pendaftaran, dan satu akun portal pasien demo (semua data fiktif).

   Alternatif: import file `db_fahmi_rs.sql` di phpMyAdmin untuk membuat
   tabel beserta data demo (akun admin dan akun pasien demo tetap dibuat
   lewat seeder di atas, agar password tersimpan sebagai hash).

### 4. Jalankan server
```cmd
php spark serve
```
Server aktif di 👉 **`http://localhost:8080`**

## 🔑 Akun demo

> ⚠️ **Segera ganti password akun demo setelah instalasi pertama.**

| Peran | Login |
| --- | --- |
| Admin | Username `admin` / password `admin123` (dibuat `AdminSeeder`) |
| Pasien | Username `andi_pratama` / password `pasien123` (dibuat `DemoSeeder`) |

## 🧪 Fitur untuk diuji

1. **Autentikasi:** akses langsung `http://localhost:8080/api/pasien` saat belum
   login — Anda akan mendapat **HTTP 401 Unauthorized** (JSON).
2. **Dashboard AJAX:** tambah, edit, dan hapus pasien tanpa refresh halaman.
3. **Top 5 kunjungan:** masukkan NIK yang sama beberapa kali — tabel akan
   menampilkan badge `🔄 Xx Kunjungan (NIK Duplikat)`.
4. **Pendaftaran:** buka `/pendaftaran`, daftarkan pasien, lalu buka detailnya
   dan cetak bukti pendaftaran.
5. **Laporan & riwayat:** buka `/pendaftaran/laporan` dan
   `/pendaftaran/riwayat`.

## ⚠️ Troubleshooting
- **"Database connection failed":** pastikan MySQL di XAMPP aktif dan nama
  database di phpMyAdmin sama dengan di `.env` (`db_fahmi_rs`).
- **Error PHP Version:** pastikan PHP 8.2 atau di atasnya (`php -v`).
- **Tabel `pendaftaran` tidak ada:** pastikan migrasi sudah dijalankan
  (`php spark migrate`) — tabel ini dibuat oleh migrasi, bukan hanya oleh SQL dump.
- **Login admin gagal setelah migrasi:** pastikan `AdminSeeder` sudah dijalankan.
