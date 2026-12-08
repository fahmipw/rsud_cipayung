# Deploy Fahmi-Klinik ke InfinityFree (Gratis)

Panduan langkah demi langkah untuk memindahkan aplikasi dari Laragon
(localhost) ke hosting gratis InfinityFree, supaya bisa dibuka dari
internet. Tidak perlu SSH dan tidak perlu `php spark` di server —
semua langkah memakai panel web InfinityFree dan phpMyAdmin.

> **Kenapa tidak perlu migrate di server?** File `db_fahmi_klinik.sql`
> di repo ini sudah berisi skema lengkap (semua 6 migrasi sudah
> diterapkan) + data demo. Jadi cukup import file itu — tabel langsung
> jadi. Yang tidak ada di dump hanyalah akun admin (sengaja 0 baris),
> dan itu dibuat lewat `deploy/admin_awal.sql` di langkah 3.

## 0. Syarat

- Akun InfinityFree (Fahmi sudah punya — UndanganKamu juga di sana).
- File zip deploy: `fahmi-klinik-infinityfree.zip`
  (isinya seluruh aplikasi + `db_fahmi_klinik.sql` + panduan ini).
- Password admin & dokter masih default (`admin123` / `dokter123`)
  — **wajib diganti** setelah deploy (langkah 7).

## 1. Buat subdomain di panel InfinityFree

1. Masuk ke panel InfinityFree (app.infinityfree.net) → **Subdomains**.
2. Buat subdomain baru, misal `fahmi-klinik` → jadinya
   `https://fahmi-klinik.infinityfreeapp.com/`.
3. Catat alamat subdomain ini — dipakai sebagai `app.baseURL` di
   langkah 5.

## 2. Buat database MySQL di panel

1. Di panel InfinityFree → **MySQL Databases** → **Create Database**.
2. Isi nama database, misal `fahmi_klinik` (nama akhirnya bisa
   berbeda-beda, misal ditambah awalan akun — catat nama persisnya).
3. Catat empat hal ini baik-baik:
   - **MySQL Hostname** — biasanya `sqlXXX.infinityfree.com`
     (lihat di panel, jangan ditebak)
   - **Database Name**
   - **MySQL Username**
   - **MySQL Password**

## 3. Import database lewat phpMyAdmin

1. Di panel InfinityFree → **phpMyAdmin** (atau dari menu database),
   pilih database yang baru dibuat di langkah 2.
2. Tab **Import** → pilih file `db_fahmi_klinik.sql` dari zip deploy →
   **Go**. Tunggu sampai selesai — tabel + data demo (10 dokter,
   10 akun dokter, jadwal, poli) langsung terbentuk.
3. Masih di tab **SQL** phpMyAdmin, tempel isi file
   `deploy/admin_awal.sql` lalu **Go**. Ini membuat akun admin
   pertama (`admin` / `admin123`). Aman dijalankan dua kali —
   tidak akan membuat admin duplikat.

## 4. Upload file aplikasi ke htdocs

1. Buka file manager di panel InfinityFree (atau FileZilla lewat FTP).
2. Masuk ke folder **htdocs** milik subdomain langkah 1.
3. Upload **seluruh isi** zip deploy ke dalam `htdocs` — jadi
   `htdocs` berisi folder `app/`, `public/`, `system/`,
   `db_fahmi_klinik.sql`, `DEPLOY-INFINITYFREE.md`, `deploy/`,
   dan file-file lainnya.
4. **Penting:** tampilkan file tersembunyi (*hidden files*) di file
   manager/FTP sebelum upload, supaya file `.env` dan `.htaccess`
   ikut ter-upload. Kalau tidak, aplikasi tidak akan jalan.
   (Di FileZilla: *Server → Force showing hidden files*.)

## 5. Buat file .env produksi

1. Di `htdocs`, salin file `.env.production.example` menjadi `.env`.
2. Buka `.env` lalu isi:
   - `app.baseURL` = alamat subdomain langkah 1,
     misal `https://fahmi-klinik.infinityfreeapp.com/`
     (harus diakhiri garis miring `/`).
   - `database.default.hostname` = hostname langkah 2.
   - `database.default.database` = nama database langkah 2.
   - `database.default.username` = username database langkah 2.
   - `database.default.password` = password database langkah 2.
3. Pastikan `CI_ENVIRONMENT = production` (sudah begitu di template).
4. **Jangan** upload file `.env` ini ke GitHub — file ini hanya
   ada di server.

## 6. Pilih versi PHP 8.2 di panel (bila ada pilihan)

Di panel InfinityFree → **PHP Configuration** / **Select PHP Version**,
pilih **PHP 8.2** (atau yang paling baru yang tersedia, minimal 8.2).
Kalau tidak ada pilihan versi, lewati langkah ini — versi bawaan
InfinityFree saat ini sudah cukup.

## 7. Buka situs & ganti password admin

1. Buka `https://fahmi-klinik.infinityfreeapp.com/` di browser.
   Saat pertama dibuka mungkin muncul halaman pengecekan bot
   InfinityFree — tunggu sebentar, halaman akan terbuka sendiri.
2. Buka halaman login admin (`/login`), login dengan
   **admin / admin123**.
3. **LANGSUNG** ganti password: sidebar kiri → **Ganti Password**,
   isi password lama `admin123`, lalu password baru (minimal
   6 karakter) → Simpan. Logout, lalu login lagi dengan
   password baru untuk memastikan.
4. Lakukan hal yang sama untuk akun dokter: login dokter di
   `/login-dokter` (misal `ahmad` / `dokter123`), lalu menu
   **Ganti Password** di halaman dokter.

## 8. Checklist tes setelah deploy

- [ ] Halaman awal (landing) terbuka, form Cek Pendaftaran tampil.
- [ ] Login admin berhasil, dashboard tampil.
- [ ] Daftarkan satu pasien baru (data tes), nomor antrean muncul.
- [ ] Layar antrean (`/layar-antrian`) terbuka dan menampilkan antrean.
- [ ] Login dokter (`/login-dokter`, misal `ahmad` / `dokter123`)
      berhasil, Ruang Dokter tampil.
- [ ] Password admin & dokter sudah diganti dari password default.

## 9. Troubleshooting

- **Muncul halaman pengecekan bot InfinityFree** — normal di
  InfinityFree gratis. Buka situs sekali di browser, tunggu
  sampai lolos, halaman akan terbuka. Pengunjung lain juga
  akan melewati halaman yang sama sekali di awal.
- **Error 500 / halaman putih** — hampir selalu karena `.env`:
  periksa lagi `app.baseURL` (harus alamat situs persis +
  garis miring) dan kredensial database langkah 2. Periksa juga
  versi PHP (langkah 6).
- **Halaman login tidak bisa dibuka / redirect aneh** — pastikan
  `app.baseURL` sama persis dengan alamat situs (https, bukan
  http, dan diakhiri `/`).
- **File `.env` atau `.htaccess` tidak ada di server** — tampilkan
  hidden files di file manager/FTP (langkah 4), lalu upload ulang
  kedua file itu.
- **Login admin gagal ("Username atau password salah")** — pastikan
  langkah 3 sudah dijalankan (import dump + `admin_awal.sql`).
  Cek di phpMyAdmin: tabel `admins` harus berisi 1 baris
  username `admin`.
- **Data demo tidak muncul** — pastikan import `db_fahmi_klinik.sql`
  selesai tanpa error dan database yang dipilih di phpMyAdmin
  adalah database yang sama dengan yang ditulis di `.env`.
