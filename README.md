# 📋 PANDUAN INSTALASI & PENGUJIAN PROYEK
## Sistem Pencatatan Pasien & Dashboard Klinik — Fahmi-RS

Dokumen ini berisi panduan lengkap langkah demi langkah untuk menginstal, mengonfigurasi, dan menjalankan aplikasi **Fahmi-RS** pada komputer atau laptop lain.

---

## 🛠️ Persyaratan Sistem (Prerequisites)

Sebelum memindahkan proyek, pastikan komputer target telah memiliki software berikut:
1. **XAMPP** (Sangat disarankan versi terbaru dengan **PHP 8.2 atau lebih tinggi**).
2. **Web Browser** modern (Google Chrome, Microsoft Edge, Firefox, dll).
3. **Command Prompt / Terminal** (Bawaan Windows).

---

## 🚀 Langkah-Langkah Instalasi di PC Baru

### Langkah 1: Pindahkan Folder Proyek
1. Salin (Copy) seluruh folder proyek `Fahmi-RS`.
2. Tempel (Paste) folder tersebut ke dalam direktori web server XAMPP komputer baru, biasanya berlokasi di:
   `C:\xampp\htdocs\Fahmi-RS`

---

### Langkah 2: Konfigurasi Basis Data (Database)
Ada **dua cara** mudah untuk menyiapkan database di PC baru:

#### Cara A: Menggunakan CLI Spark Migration (Sangat Direkomendasikan & Praktis)
1. Buka XAMPP Control Panel pada PC baru, lalu aktifkan layanan **Apache** dan **MySQL**.
2. Masuk ke phpMyAdmin melalui browser: [http://localhost/phpmyadmin](http://localhost/phpmyadmin).
3. Buat database baru dengan nama: **`db_fahmi_rs`** (pilih kolasi default, lalu klik *Create*).
4. Buka **Command Prompt (CMD)**, masuk ke folder proyek:
   ```cmd
   cd C:\xampp\htdocs\Fahmi-RS
   ```
5. Jalankan perintah migrasi otomatis bawaan CodeIgniter 4 ini untuk membuat tabel pasien secara instan:
   ```cmd
   php spark migrate
   ```

#### Cara B: Menggunakan SQL Import di phpMyAdmin
Jika ingin membuat tabel secara manual di phpMyAdmin:
1. Buka [http://localhost/phpmyadmin](http://localhost/phpmyadmin) di browser.
2. Buat database baru bernama **`db_fahmi_rs`**.
3. Klik database tersebut, lalu buka tab **SQL** di atas, tempelkan query berikut, dan tekan **Go**:
   ```sql
   CREATE TABLE IF NOT EXISTS pasien (
       id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
       nama_pasien VARCHAR(255) NOT NULL,
       no_rm VARCHAR(50) NOT NULL,
       nik VARCHAR(50) NOT NULL,
       tgl_kunjungan DATE NOT NULL
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
   ```

---

### Langkah 3: Periksa Konfigurasi Lingkungan (`.env`)
1. Buka file `.env` yang berada di dalam folder root `C:\xampp\htdocs\Fahmi-RS\.env` menggunakan Notepad atau editor teks lainnya.
2. Pastikan pengaturan database mengarah ke server lokal Anda:
   ```env
   database.default.hostname = localhost
   database.default.database = db_fahmi_rs
   database.default.username = root
   database.default.password = 
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```
   *(Kosongkan `database.default.password` jika user MySQL/XAMPP target tidak memiliki password).*

---

### Langkah 4: Jalankan Server Pengembangan
1. Buka **Command Prompt (CMD)** baru pada Windows.
2. Masuk ke dalam direktori proyek Anda:
   ```cmd
   cd C:\xampp\htdocs\Fahmi-RS
   ```
3. Jalankan perintah server lokal bawaan CodeIgniter 4 berikut:
   ```cmd
   php spark serve
   ```
4. CMD akan memunculkan informasi bahwa server telah aktif di:
   👉 **`http://localhost:8080`**

---

## 🔑 Akses Masuk Akun Admin (Login)

Demi keamanan, seluruh halaman utama dashboard pasien terlindungi oleh sistem autentikasi. Gunakan akun demo berikut untuk masuk ke sistem:

* 👤 **Username:** `admin`
* 🔑 **Password:** `admin123`

---

## 🌟 Fitur Utama untuk Diuji di PC Baru

Setelah berhasil login, silakan uji fitur premium berikut:
1. **Autentikasi Aman:** Cobalah akses langsung `http://localhost:8080/api/pasien` saat belum login. Anda akan mendapatkan respons penolakan aman **HTTP 401 Unauthorized** (JSON).
2. **Dashboard Interaktif (AJAX):** Menambah, mengedit, dan menghapus pasien diproses secara instan tanpa me-refresh halaman web.
3. **Statistik Kunjungan Terbanyak (Top 5):** Menampilkan daftar 5 pasien dengan kunjungan terbanyak lengkap dengan lencana medali peringkat yang diperbarui secara langsung.
4. **Deteksi Duplikat NIK:** Coba masukkan NIK yang sama beberapa kali. Tabel utama akan memunculkan badge oranye dinamis `🔄 Xx Kunjungan (NIK Duplikat)` untuk memberi tahu frekuensi kunjungan pasien tersebut.
5. **Responsivitas Sempurna:** Tampilan antarmuka otomatis menyesuaikan secara presisi saat dibuka di PC, tablet, maupun smartphone.

---

### ⚠️ Troubleshooting (Kendala Umum)
* **Error "Database connection failed":** Pastikan MySQL di XAMPP Control Panel dalam keadaan aktif (*Green/Running*) dan nama database di phpMyAdmin sama persis dengan di `.env` (`db_fahmi_rs`).
* **Error PHP Version:** Pastikan PC baru menggunakan XAMPP versi PHP 8.2 atau di atasnya. Cek versi dengan mengetik `php -v` di CMD.
