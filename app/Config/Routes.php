<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =====================
// DEFAULT
// =====================
$routes->get('/', 'Home::index');

// =====================
// AUTH
// =====================
$routes->get('login', 'AuthController::login');
$routes->get('login/manager', 'AuthController::loginManager');
$routes->get('login/pelanggan', 'AuthController::loginPelanggan');
$routes->post('login', 'AuthController::authenticate');
$routes->get('logout', 'AuthController::logout');

// =====================
// RESERVATION (UMUM)
// =====================
$routes->get('reservation', 'ReservationController::index');
$routes->post('reservation/store', 'ReservationController::store');
$routes->get('reservation/(:num)', 'ReservationController::show/$1');
$routes->get('reservation/(:num)/edit', 'ReservationController::edit/$1');
$routes->post('reservation/update/(:num)', 'ReservationController::update/$1');
$routes->post('reservation/delete/(:num)', 'ReservationController::delete/$1');

// =====================
// ROOM
// =====================
$routes->get('room', 'RoomController::index');
$routes->get('room/create', 'RoomController::create');
$routes->post('room/store', 'RoomController::store');
$routes->get('room/edit/(:num)', 'RoomController::edit/$1');
$routes->post('room/update/(:num)', 'RoomController::update/$1');
$routes->get('room/delete/(:num)', 'RoomController::delete/$1');

// =====================
// REGISTER PELANGGAN
// =====================
$routes->get('register', 'PelangganController::register');
$routes->post('register', 'PelangganController::storeRegister');

// =====================
// MANAGER
// =====================
$routes->group('manager', ['filter' => 'auth:manager'], function ($routes) {

    // list reservation
    $routes->get('reservation', 'ManagerReservationController::index');

    // approve / reject
    $routes->post('reservation/(:num)/status','ManagerReservationController::updateStatus/$1');

    // edit
    $routes->get('reservation/edit/(:num)','ManagerReservationController::edit/$1');

    // update
    $routes->post('reservation/update/(:num)','ManagerReservationController::update/$1'
    );

    // delete
    $routes->post('reservation/delete/(:num)','ManagerReservationController::delete/$1');
});

// =====================
// PELANGGAN
// =====================
$routes->group('pelanggan', ['filter' => 'auth:pelanggan'], function ($routes) {

    $routes->get('reservation', 'PelangganReservationController::index');
    $routes->get('reservation/create', 'PelangganReservationController::create');
    $routes->post('reservation/store', 'PelangganReservationController::store');

    $routes->get('rooms', 'PelangganReservationController::rooms');
});