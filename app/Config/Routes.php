<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// Rute publik terbuka (tidak terproteksi)
// Halaman awal: landing publik (tanpa login) dengan menu cek pendaftaran.
$routes->get('/', 'Home::index');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('logout', 'Auth::logout');

// Login dokter (akun dibuat admin dari menu Dokter)
$routes->get('login-dokter', 'AuthDokter::login');
$routes->post('login-dokter', 'AuthDokter::attemptLogin');
$routes->get('logout-dokter', 'AuthDokter::logout');

// Layar antrian ruang tunggu (publik, untuk TV/monitor — tanpa login)
$routes->get('layar-antrian', 'Pendaftaran::layarAntrian');
$routes->get('layar-antrian/data', 'Pendaftaran::layarAntrianData');

// Portal pasien publik — cek antrean & riwayat pakai NIK / No. RM,
// tanpa akun dan tanpa login.
$routes->get('pasien', 'PasienPortal::index');
// Alamat lama portal (dulu butuh login) diarahkan ke portal baru.
$routes->get('pasien/dashboard', function () {
    return redirect()->to(base_url('pasien'));
});

// Rute yang memerlukan login Admin (terproteksi filter auth)
$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('dashboard', 'Pasien::view');
    $routes->resource('api/pasien', ['controller' => 'Pasien']);
    
    // Fitur Pendaftaran
    $routes->get('pendaftaran', 'Pendaftaran::index');
    $routes->get('pendaftaran/getData', 'Pendaftaran::getData');
    $routes->get('pendaftaran/antrian', 'Pendaftaran::antrianHariIni');
    $routes->get('pendaftaran/poliklinik', 'Pendaftaran::daftarPoliklinik');
    $routes->get('pendaftaran/cari-pasien', 'Pendaftaran::cariPasien');
    $routes->post('pendaftaran/status/(:num)', 'Pendaftaran::updateStatus/$1');
    $routes->post('pendaftaran/catatan/(:num)', 'Pendaftaran::updateCatatan/$1');
    $routes->post('pendaftaran/update/(:num)', 'Pendaftaran::update/$1');
    $routes->post('pendaftaran/panggil-berikutnya/(:segment)', 'Pendaftaran::panggilBerikutnya/$1');
    $routes->post('pendaftaran/panggil-ulang/(:segment)', 'Pendaftaran::panggilUlang/$1');
    $routes->post('pendaftaran/panggil-terlewat/(:num)', 'Pendaftaran::panggilTerlewat/$1');
    $routes->get('pendaftaran/tiket/(:num)', 'Pendaftaran::tiket/$1');
    $routes->get('pendaftaran/bukti/(:num)', 'Pendaftaran::bukti/$1');
    $routes->get('pemeriksaan/resep/(:num)', 'Pemeriksaan::resep/$1');
    $routes->get('pendaftaran/laporan', 'Pendaftaran::laporan');
    $routes->get('pendaftaran/laporan/export', 'Pendaftaran::exportLaporan');
    $routes->get('pendaftaran/laporan-pasien', 'Pendaftaran::laporan_pasien');
    $routes->get('pendaftaran/laporan-pasien/export', 'Pendaftaran::exportLaporanPasien');
    $routes->get('pendaftaran/riwayat', 'Pendaftaran::riwayat');
    $routes->get('pendaftaran/detail/(:num)', 'Pendaftaran::detail/$1');
    $routes->post('pendaftaran/store', 'Pendaftaran::store');

    // Statistik dashboard + riwayat pemeriksaan per pasien
    $routes->get('api/statistik', 'Pasien::statistik');
    $routes->get('pasien/riwayat/(:num)', 'Pasien::riwayat/$1');

    // Master Data Poliklinik
    $routes->get('poliklinik', 'Poliklinik::index');
    $routes->post('poliklinik/store', 'Poliklinik::store');
    $routes->post('poliklinik/huruf/(:num)', 'Poliklinik::updateHuruf/$1');
    $routes->post('poliklinik/durasi/(:num)', 'Poliklinik::updateDurasi/$1');
    $routes->post('poliklinik/toggle/(:num)', 'Poliklinik::toggle/$1');

    // Master Data Dokter
    $routes->get('dokter', 'Dokter::index');
    $routes->post('dokter/store', 'Dokter::store');
    $routes->post('dokter/update/(:num)', 'Dokter::update/$1');
    $routes->post('dokter/delete/(:num)', 'Dokter::delete/$1');
    $routes->post('dokter/toggle/(:num)', 'Dokter::toggle/$1');
    $routes->post('dokter/jadwal/store', 'Dokter::jadwalStore');
    $routes->post('dokter/jadwal/delete/(:num)', 'Dokter::jadwalDelete/$1');

    // Akun login dokter (dikelola admin dari menu Dokter)
    $routes->post('dokter/akun/buat/(:num)', 'Dokter::buatAkun/$1');
    $routes->post('dokter/akun/reset/(:num)', 'Dokter::resetAkun/$1');
    $routes->post('dokter/akun/toggle/(:num)', 'Dokter::toggleAkun/$1');

    // Ruang Dokter (SOAP)
    $routes->get('ruang-dokter', 'RuangDokter::index');
    $routes->post('ruang-dokter/panggil-berikutnya', 'RuangDokter::panggilBerikutnya');
    $routes->post('ruang-dokter/mulai-periksa/(:num)', 'RuangDokter::mulaiPeriksa/$1');
    $routes->post('ruang-dokter/selesai-periksa/(:num)', 'RuangDokter::selesaiPeriksa/$1');

    // Booking / Janji Temu + Check-In
    $routes->get('booking', 'Booking::index');
    $routes->get('booking/hari-ini', 'Booking::hariIni');
    $routes->get('booking/jadwal', 'Booking::jadwal');
    $routes->post('booking/store', 'Booking::store');
    $routes->post('booking/batal/(:num)', 'Booking::batal/$1');
    $routes->post('booking/check-in/(:num)', 'Booking::checkIn/$1');
    $routes->post('booking/update/(:num)', 'Booking::update/$1');
    $routes->post('booking/hapus/(:num)', 'Booking::hapus/$1');

    // Tutup Hari (arsip harian)
    $routes->get('tutup-hari', 'TutupHari::index');
    $routes->post('tutup-hari', 'TutupHari::tutup');

    // Ganti Password Admin
    $routes->get('ganti-password', 'Auth::gantiPassword');
    $routes->post('ganti-password', 'Auth::simpanPasswordBaru');
});

// Rute dokter (login sendiri lewat /login-dokter, filter dokterAuth).
// Session admin TIDAK berlaku di sini.
$routes->group('dokter', ['filter' => 'dokterAuth'], function ($routes) {
    $routes->get('ruang', 'DokterRuang::index');
    $routes->post('ruang/panggil-berikutnya', 'DokterRuang::panggilBerikutnya');
    $routes->post('ruang/panggil-ulang/(:segment)', 'DokterRuang::panggilUlang/$1');
    $routes->post('ruang/mulai-periksa/(:num)', 'DokterRuang::mulaiPeriksa/$1');
    $routes->post('ruang/selesai-periksa/(:num)', 'DokterRuang::selesaiPeriksa/$1');
    $routes->get('riwayat', 'DokterRuang::riwayat');
    $routes->get('ruang/resep/(:num)', 'DokterRuang::resep/$1');
    $routes->get('ganti-password', 'DokterRuang::gantiPassword');
    $routes->post('ganti-password', 'DokterRuang::simpanPasswordBaru');
});
