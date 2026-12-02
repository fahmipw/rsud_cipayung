<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// Rute publik terbuka (tidak terproteksi)
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('logout', 'Auth::logout');

// Layar antrian ruang tunggu (publik, untuk TV/monitor — tanpa login)
$routes->get('layar-antrian', 'Pendaftaran::layarAntrian');
$routes->get('layar-antrian/data', 'Pendaftaran::layarAntrianData');

// Rute Autentikasi Pasien
$routes->get('pasien/login', 'PasienAuth::login');
$routes->post('pasien/login', 'PasienAuth::attemptLogin');
$routes->get('pasien/register', 'PasienAuth::register');
$routes->post('pasien/register', 'PasienAuth::attemptRegister');
$routes->get('pasien/logout', 'PasienAuth::logout');

// Rute yang memerlukan login Admin (terproteksi filter auth)
$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Pasien::view');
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
    $routes->post('poliklinik/toggle/(:num)', 'Poliklinik::toggle/$1');
});

// Rute yang memerlukan login Pasien (terproteksi filter pasien_auth)
$routes->group('pasien', ['filter' => 'pasien_auth'], function ($routes) {
    $routes->get('dashboard', 'PasienPortal::index');
});
