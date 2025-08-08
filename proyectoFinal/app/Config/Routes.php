<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

 // ruta base donde se muestra el login
$routes->get('/', 'LoginController::index');
// Rutas para el acceso y autenticación
$routes->get('/acceso', 'LoginController::index');
// Ruta para autenticar al usuario
$routes->post('/acceso/autenticar', 'LoginController::autenticar');
// Ruta para el formulario de inicio cuando el  usuario es autenticado
$routes->get('/inicio', 'InicioController::index');
$routes->get('/inicio', 'InicioController::pacienteForm');
$routes->post('/inicio', 'InicioController::guardarPaciente');
$routes->post('/inicio/(:num)', 'InicioController::eliminarPaciente/$1');
$routes->get('/inicio/(:num)', 'InicioController::eliminarPaciente/$1');


