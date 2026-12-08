-- ==================================================================
-- Admin pertama Fahmi-Klinik — jalankan di phpMyAdmin
-- (pilih database klinik, tab SQL, tempel isi file ini, lalu Go)
-- ==================================================================
-- Password awal admin adalah: admin123
-- (hash bcrypt di bawah sudah diverifikasi cocok dengan admin123)
--
-- PENTING: begitu berhasil login pertama kali, SEGERA ganti
-- password lewat menu "Ganti Password" di sidebar admin.
-- Jangan biarkan password default dipakai di situs yang sudah
-- bisa diakses orang dari internet.
-- ==================================================================
-- Aman dijalankan dua kali: bila admin 'admin' sudah ada,
-- perintah ini tidak membuat duplikat.
-- ==================================================================

INSERT INTO `admins` (`username`, `password`, `created_at`, `updated_at`)
SELECT 'admin', '$2y$10$.wIMrCfgcEoKPdPa8NTEpOj7AggSokIYZRwwiNQJnuorfWHBMCGn.', NOW(), NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `admins` WHERE `username` = 'admin');
