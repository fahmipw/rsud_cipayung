# 📖 PANDUAN PENGGUNAAN
## Sistem Pencatatan & Pendaftaran Pasien — Fahmi-Klinik

Dokumen ini adalah panduan cara menggunakan fitur **Pendaftaran Pasien Baru** yang telah terintegrasi di dalam aplikasi Fahmi-Klinik. 

Pastikan Anda sudah mengikuti langkah instalasi pada file `README.md` utama dan server pengembangan (XAMPP/CodeIgniter) dalam kondisi aktif.

---

## 1. Mengakses Halaman Pendaftaran
Fitur pendaftaran diperuntukkan bagi Administrator atau staf loket/registrasi.
1. Buka browser dan kunjungi: **`http://localhost:8080/pendaftaran`**
2. Pastikan Anda sudah login menggunakan akun Admin (dibuat oleh `AdminSeeder`,
   lihat `README.md`):
   * **Username:** `admin`
   * **Password:** `admin123` (segera ganti setelah instalasi pertama)
3. Setelah login, Anda akan langsung diarahkan atau dapat membuka ulang link di atas untuk melihat halaman **Form Pendaftaran Baru**.

---

## 2. Cara Mendaftarkan Pasien Baru
1. Pada menu sebelah kiri halaman `/pendaftaran`, lengkapi form **Pendaftaran Baru**:
   - **No. Rekam Medis (RM):** Masukkan nomor RM pasien (contoh: RM-00129).
   - **Nama Pasien:** Nama lengkap pasien.
   - **Tanggal Lahir:** Pilih tanggal lahir pasien dari kalender.
   - **Alamat:** Masukkan alamat domisili pasien.
   - **Jenis Kelamin:** Pilih 'Laki-Laki' atau 'Perempuan'.
   - **Poliklinik Tujuan:** Pilih poliklinik yang dituju (contoh: Poli Umum, Poli Gigi).
2. Klik tombol hijau bertuliskan **"Daftarkan Pasien"**.
3. Jika berhasil, sistem akan menampilkan notifikasi *Sukses*, menyimpan data, dan data pasien akan otomatis muncul di tabel **Daftar Pendaftaran Hari Ini** di sebelah kanan.

---

## 3. Melihat Detail & Mencetak Bukti Pendaftaran
1. Pada tabel daftar pasien di halaman pendaftaran, klik tombol **"Detail"** pada salah satu pasien.
2. Anda akan dibawa ke halaman Bukti Pendaftaran (Detail Pasien). Halaman ini merangkum waktu mendaftar, poli tujuan, dan data pribadi pasien.
3. Untuk mencetak struk/bukti ini agar bisa diberikan ke pasien, klik tombol **"Cetak Bukti Pendaftaran"** di bagian bawah. Jendela cetak (Print) dari browser akan otomatis terbuka.

---

## 4. Melihat Laporan Berdasarkan Poliklinik
1. Klik menu navigasi **"Laporan"** di bagian atas halaman, atau kunjungi langsung: **`http://localhost:8080/pendaftaran/laporan`**.
2. Halaman ini akan menampilkan kartu ringkasan visual untuk setiap poliklinik beserta total jumlah pasien yang mendaftar ke poli tersebut.
3. Fitur ini sangat berguna untuk keperluan rekap harian petugas maupun manajemen.

---

## 5. Melacak Riwayat Kunjungan Pasien
1. Klik menu navigasi **"Riwayat"** di bagian atas halaman, atau kunjungi langsung: **`http://localhost:8080/pendaftaran/riwayat`**.
2. Anda akan melihat tabel lengkap riwayat semua orang yang pernah mendaftar.
3. Untuk melacak riwayat pasien tertentu, gunakan **Kolom Pencarian** (Search bar):
   - Ketikkan **Nama Pasien** atau **Nomor RM** pada kolom pencarian dan klik "Cari".
   - Sistem akan memfilter dan hanya menampilkan riwayat tanggal kedatangan pasien tersebut beserta poli mana yang dia kunjungi di masa lampau.

---

🎉 *Selamat menggunakan sistem! Jika Anda menemui kendala, pastikan database dan perintah `php spark serve` sedang berjalan dengan normal.*
