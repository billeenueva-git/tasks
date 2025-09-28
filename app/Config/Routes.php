<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

//$routes->get('dashboard', 'Dashboard::index');

$routes->get('/tasks', 'TaskController::index');
$routes->get('/tasks/create', 'TaskController::create');
$routes->post('/tasks/store', 'TaskController::store');
$routes->get('/tasks/edit/(:num)', 'TaskController::edit/$1');
$routes->post('/tasks/update/(:any)', 'TaskController::update/$1');
//$routes->get('/tasks/delete/(:any)', 'TaskController::deleteRecord/$1');
$routes->get('tasks/delete/(:any)', 'TaskController::delete/$1');
// Use GET for delete; in production, consider POST for security
