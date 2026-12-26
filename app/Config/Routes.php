<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->addRedirect('/', 'vehicles');

$routes->get('vehicles', 'Vehicles::index');
$routes->get('vehicles/new', 'Vehicles::new');
$routes->post('vehicles', 'Vehicles::create');
$routes->get('vehicles/(:num)', 'Vehicles::show/$1');
$routes->get('vehicles/(:num)/edit', 'Vehicles::edit/$1');
$routes->post('vehicles/(:num)', 'Vehicles::update/$1');
$routes->post('vehicles/(:num)/status', 'Vehicles::updateStatus/$1');
$routes->post('vehicles/(:num)/delete', 'Vehicles::delete/$1');

// Addresses from the first version keep working.
$routes->addRedirect('test', 'vehicles');
$routes->addRedirect('form', 'vehicles/new');
$routes->addRedirect('car_details/(:num)', 'vehicles/$1');
