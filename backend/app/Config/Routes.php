<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ==========================================
// HALAMAN UTAMA
// ==========================================

$routes->get('/', static function () {
    return redirect()->to('/login');
});

// ==========================================
// AUTENTIKASI PENGGUNA
// ==========================================

$routes->match(['GET', 'POST'], 'login', 'AuthController::login');
$routes->match(['GET', 'POST'], 'register', 'AuthController::register');
$routes->post('logout', 'AuthController::logout');

// ==========================================
// VERIFIKASI SERTIFIKAT PUBLIK
// Tidak membutuhkan login
// ==========================================

$routes->get(
    'verify',
    'PublicVerificationController::index'
);

$routes->post(
    'verify',
    'PublicVerificationController::verify'
);

// ==========================================
// DASHBOARD PENGGUNA
// ==========================================

$routes->get(
    'dashboard',
    'DashboardController::index',
    ['filter' => 'auth']
);

// ==========================================
// DASHBOARD ADMINISTRATOR
// ==========================================

$routes->get(
    'admin/dashboard',
    'DashboardController::admin',
    ['filter' => 'admin']
);

// ==========================================
// CERTICHAIN - MANAJEMEN SERTIFIKAT
// Khusus administrator
// ==========================================

$routes->group('admin/certificates', ['filter' => 'admin'], static function ($routes) {

    // Menampilkan seluruh sertifikat.
    $routes->get('/', 'CertificateController::index');

    // Formulir penerbitan sertifikat.
    $routes->get('create', 'CertificateController::create');

    // Menyimpan sertifikat baru.
    $routes->post('/', 'CertificateController::store');

    // Detail sertifikat.
    $routes->get('(:num)', 'CertificateController::show/$1');

    // Formulir edit sertifikat.
    $routes->get('(:num)/edit', 'CertificateController::edit/$1');

    // Memperbarui informasi sertifikat.
    $routes->post('(:num)', 'CertificateController::update/$1');

    // Mencabut sertifikat.
    $routes->post('(:num)/revoke', 'CertificateController::revoke/$1');

    // Download dokumen PDF.
    $routes->get('(:num)/download', 'CertificateController::download/$1');

    // Sinkronisasi blockchain.
    $routes->post('(:num)/sync', 'CertificateController::sync/$1');
});