<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/profile', 'Siswa::profile');
$routes->get('data-siswa/(:any)/(:any)/(:any)/(:any)/(:any)/(:any)/(:any)', 'Siswa::dataSiswa/$1/$2/$3/$4/$5/$6/$7');
$routes->get('modul', 'Modul::index');
$routes->post('modul/save', 'Modul::save');
$routes->get('pegawai', 'PegawaiController::index');
$routes->get('pegawai/add', 'PegawaiController::add');
$routes->post('pegawai/store', 'PegawaiController::store');
$routes->get('pegawai/show/(:num)', 'PegawaiController::show/$1');
$routes->get('pegawai/edit/(:num)', 'PegawaiController::edit/$1');
$routes->post('pegawai/update/(:num)', 'PegawaiController::update/$1');
$routes->get('pegawai/destroy/(:num)', 'PegawaiController::destroy/$1');
// Register Save
$routes->get('register', 'RegisterController::index');
$routes->post('register/save', 'RegisterController::save');
//login dan dashboard
$routes->get('login', 'LoginController::index');
$routes->post('login/auth', 'LoginController::auth');
$routes->get('logout', 'LoginController::logout');
$routes->get('dashboard', 'DashboardController::index',['filter' => 'auth']);