<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Usuarios::login');

$routes->get('/login', 'Usuarios::login');
$routes->post('/login', 'Usuarios::validarLogin');
$routes->get('/logout', 'Usuarios::logout');

$routes->get('/usuarios', 'Usuarios::index');
$routes->post('/usuarios/add', 'Usuarios::add');
$routes->match(['get', 'post'], '/usuarios/edit/(:num)', 'Usuarios::edit/$1');
$routes->get('/usuarios/delete/(:num)', 'Usuarios::delete/$1');

$routes->get('/imagenes', 'Imagenes::index');
$routes->get('/imagenes/crear', 'Imagenes::crear');
$routes->post('/imagenes/guardar', 'Imagenes::guardar');
$routes->get('/imagenes/borrar/(:num)', 'Imagenes::borrar/$1');