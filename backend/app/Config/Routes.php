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
