<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');

$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::authenticate');

$routes->get('/logout', 'AuthController::logout');

$routes->get('/patients', 'PatientController::index');
// Formulaire de création (GET)
$routes->get('/patients/create', 'PatientController::createForm');

// Enregistrement (POST)
$routes->post('/patients/create', 'PatientController::create');

$routes->get('/patient/qr/(:num)', 'PatientController::publicInfo/$1');

$routes->get(
    '/patients/(:num)',
    'PatientController::detail/$1'
);


$routes->post(
    '/patients/update',
    'PatientController::update'
);

$routes->post(
    '/patients/delete',
    'PatientController::delete'
);



