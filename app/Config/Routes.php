<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('form', 'Home::index');
$routes->post('form', 'Home::car_post');

$routes->get('test', 'Home::page2');

