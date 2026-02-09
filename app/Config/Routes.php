<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

// routes/web.php
$routes->get('/berita', function () {
    return view('berita');
});

// routes/web.php
$routes->get('/berita/detail/{id}', [BeritaController::class, 'detail']);

$routes->get('mahasiswa/form', 'FormMahasiswa::index');
$routes->post('mahasiswa/submit', 'FormMahasiswa::submit');

$routes->get('/mahasiswa', 'Mahasiswa::index');

$routes->get('/card-berita', 'CardBerita::index');

$routes->get('/', 'Home::index');
$routes->get('/produk', 'Home::index');






