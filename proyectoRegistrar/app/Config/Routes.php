<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
//ruta de login principal
$routes->get('/', 'ControladorLogin::index');
$routes->get('/login', 'ControladorLogin::index');
//ruta de autenticación
$routes->post('/login/auth', 'ControladorLogin::auth');
$routes->get('/logout', 'ControladorLogin::logout');
//ruta del dashboard
$routes->get('dashboard', 'Dashboard::index');
//ruta para guardar un usuario
$routes->post('dashboard/save', 'Dashboard::save');
//ruta para eliminar un usuario
$routes->post('dashboard/delete/(:num)', 'Dashboard::delete/$1');









