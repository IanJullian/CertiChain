<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Halaman utama diarahkan ke login.
$routes->get('/', static function () {
    return redirect()->to('/login');
});

// Autentikasi pengguna.
$routes->match(['get', 'post'], 'login', 'AuthController::login');
$routes->match(['get', 'post'], 'register', 'AuthController::register');
$routes->post('logout', 'AuthController::logout');

// Dashboard pengguna.
// Hanya dapat diakses setelah login.
$routes->get(
    'dashboard',
    'DashboardController::index',
    ['filter' => 'auth']
);

// Dashboard administrator.
// Hanya dapat diakses oleh akun dengan role admin.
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

    $routes->post('(:num)/sync', 'CertificateController::sync/$1');

});
