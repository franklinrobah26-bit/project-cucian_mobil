<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Auth Routes
$routes->get('login', 'Auth::index');
$routes->post('login/process', 'Auth::process');
$routes->get('logout', 'Auth::logout');

// Group with Auth Filter
$routes->group('', ['filter' => 'auth'], static function ($routes) {

    // Shared / Kasir Accessible
    $routes->get('/', 'Dashboard::index');
    $routes->get('dashboard', 'Dashboard::index');

    // Transaksi Pembayaran & Cetak Struk (Kasir, Admin & Owner)
    $routes->get('pembayaran', 'Pembayaran::index');
    $routes->get('pembayaran/create', 'Pembayaran::create');
    $routes->post('pembayaran/store', 'Pembayaran::store');
    $routes->get('pembayaran/get_total/(:num)', 'Pembayaran::getTotalTagihan/$1');
    $routes->get('pembayaran/cetak/(:num)', 'Pembayaran::cetakStruk/$1');
    $routes->get('pembayaran/edit/(:num)', 'Pembayaran::edit/$1');
    $routes->post('pembayaran/update/(:num)', 'Pembayaran::update/$1');
    $routes->post('pembayaran/delete/(:num)', 'Pembayaran::delete/$1');

    // Hanya Admin & Owner
    $routes->group('', ['filter' => 'auth:admin|owner'], static function ($routes) {

        // Pelanggan
        $routes->get('pelanggan', 'Pelanggan::index');
        $routes->get('pelanggan/create', 'Pelanggan::create');
        $routes->post('pelanggan/store', 'Pelanggan::store');
        $routes->get('pelanggan/edit/(:num)', 'Pelanggan::edit/$1');
        $routes->post('pelanggan/update/(:num)', 'Pelanggan::update/$1');
        $routes->post('pelanggan/delete/(:num)', 'Pelanggan::delete/$1');

        // Kendaraan (Mobil)
        $routes->get('kendaraan', 'Kendaraan::index');
        $routes->get('kendaraan/create', 'Kendaraan::create');
        $routes->post('kendaraan/store', 'Kendaraan::store');
        $routes->get('kendaraan/edit/(:num)', 'Kendaraan::edit/$1');
        $routes->post('kendaraan/update/(:num)', 'Kendaraan::update/$1');
        $routes->post('kendaraan/delete/(:num)', 'Kendaraan::delete/$1');

        // Cucian (transaksi cuci mobil)
        $routes->get('cucian', 'Cucian::index');
        $routes->get('cucian/create', 'Cucian::create');
        $routes->post('cucian/store', 'Cucian::store');
        $routes->get('cucian/detail/(:num)', 'Cucian::detail/$1');
        $routes->get('cucian/edit/(:num)', 'Cucian::edit/$1');
        $routes->post('cucian/update/(:num)', 'Cucian::update/$1');
        $routes->post('cucian/delete/(:num)', 'Cucian::delete/$1');

        // Layanan
        $routes->get('layanan', 'Layanan::index');
        $routes->get('layanan/create', 'Layanan::create');
        $routes->post('layanan/store', 'Layanan::store');
        $routes->get('layanan/edit/(:num)', 'Layanan::edit/$1');
        $routes->post('layanan/update/(:num)', 'Layanan::update/$1');
        $routes->post('layanan/delete/(:num)', 'Layanan::delete/$1');

        // Petugas
        $routes->get('petugas', 'Petugas::index');
        $routes->get('petugas/create', 'Petugas::create');
        $routes->post('petugas/store', 'Petugas::store');
        $routes->get('petugas/edit/(:num)', 'Petugas::edit/$1');
        $routes->post('petugas/update/(:num)', 'Petugas::update/$1');
        $routes->post('petugas/delete/(:num)', 'Petugas::delete/$1');

        // Pengaturan User
        $routes->get('users', 'Users::index');
        $routes->get('users/create', 'Users::create');
        $routes->post('users/store', 'Users::store');
        $routes->get('users/edit/(:num)', 'Users::edit/$1');
        $routes->post('users/update/(:num)', 'Users::update/$1');
        $routes->post('users/delete/(:num)', 'Users::delete/$1');

        // Laporan (export Excel)
        $routes->get('laporan', 'Laporan::index');
        $routes->get('laporan/export', 'Laporan::exportExcel');
    });
});
