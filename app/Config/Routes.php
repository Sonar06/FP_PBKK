<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Halaman Frontend (Customer)
$routes->get('/', 'Home::index');
$routes->get('beranda', static fn () => redirect()->to(site_url('/')));
$routes->get('menu', 'Home::menu');
$routes->get('kontak', 'Home::kontak');
$routes->get('penawaran', 'Home::penawaran');
$routes->get('catering', 'Home::catering');
$routes->get('cerita-nyai', 'Home::ceritaNyai');
$routes->get('crew-outlet', 'Home::crewOutlet');
$routes->post('subscribe', 'Home::subscribe');

// Cart / Keranjang Belanja (Frontend)
$routes->get('cart', 'CartController::index');
$routes->post('cart/add/(:num)', 'CartController::add/$1');
$routes->post('cart/update', 'CartController::update');
$routes->post('cart/remove/(:any)', 'CartController::remove/$1');
$routes->post('cart/clear', 'CartController::clear');
$routes->post('cart/checkout-wa', 'CartController::checkoutWa');

// Authentication
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::authenticate');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::store');
$routes->post('logout', 'AuthController::logout');

// Panel Admin (SB Admin 2 - Dilindungi Filter Role Admin)
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'auth:admin'], static function ($routes) {
    $routes->get('/', 'DashboardController::index');
    $routes->get('dashboard', 'DashboardController::index');
    $routes->get('dashboard/pdf', 'DashboardController::exportPdf');

    // CRUD Kategori
    $routes->get('categories', 'CategoryController::index');
    $routes->get('categories/pdf', 'CategoryController::exportPdf');
    $routes->get('categories/create', 'CategoryController::create');
    $routes->post('categories/store', 'CategoryController::store');
    $routes->get('categories/edit/(:num)', 'CategoryController::edit/$1');
    $routes->post('categories/update/(:num)', 'CategoryController::update/$1');
    $routes->post('categories/delete/(:num)', 'CategoryController::delete/$1');

    // CRUD Produk / Menu
    $routes->get('products', 'ProductController::index');
    $routes->get('products/pdf', 'ProductController::exportPdf');
    $routes->get('products/create', 'ProductController::create');
    $routes->post('products/store', 'ProductController::store');
    $routes->get('products/edit/(:num)', 'ProductController::edit/$1');
    $routes->post('products/update/(:num)', 'ProductController::update/$1');
    $routes->post('products/delete/(:num)', 'ProductController::delete/$1');
    $routes->post('products/delete-image/(:num)', 'ProductController::deleteImage/$1');
});

// Panel Operasional (Admin & Karyawan)
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'auth:admin,karyawan'], static function ($routes) {
    $routes->get('/', 'DashboardController::index');
    $routes->get('dashboard', 'DashboardController::index');
    $routes->get('dashboard/pdf', 'DashboardController::exportPdf');

    // Lihat & Kelola Produk + Stok (Admin & Karyawan)
    $routes->get('products', 'ProductController::index');
    $routes->get('products/pdf', 'ProductController::exportPdf');
    $routes->get('products/create', 'ProductController::create');
    $routes->post('products/store', 'ProductController::store');
    $routes->get('products/edit/(:num)', 'ProductController::edit/$1');
    $routes->post('products/update/(:num)', 'ProductController::update/$1');
    $routes->post('products/update-stock/(:num)', 'ProductController::updateStock/$1');

    // Khusus Role Admin
    $routes->group('', ['filter' => 'auth:admin'], static function ($routes) {
        // CRUD Kategori
        $routes->get('categories', 'CategoryController::index');
        $routes->get('categories/create', 'CategoryController::create');
        $routes->post('categories/store', 'CategoryController::store');
        $routes->get('categories/edit/(:num)', 'CategoryController::edit/$1');
        $routes->post('categories/update/(:num)', 'CategoryController::update/$1');
        $routes->post('categories/delete/(:num)', 'CategoryController::delete/$1');

        // Hapus Produk & Galeri
        $routes->post('products/delete/(:num)', 'ProductController::delete/$1');
        $routes->post('products/delete-image/(:num)', 'ProductController::deleteImage/$1');

        // Manajemen Pengguna & Ubah Status/Role
        $routes->get('users', 'UserController::index');
        $routes->get('users/pdf', 'UserController::exportPdf');
        $routes->post('users/update-role/(:num)', 'UserController::updateRole/$1');
        $routes->post('users/delete/(:num)', 'UserController::delete/$1');
    });
});

