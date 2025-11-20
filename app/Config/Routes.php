<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('form', 'Home::index');  // عرض الفورم الذي يحتوي على الحقول المدخلة
$routes->post('form', 'Home::car_post');  // معالجة البيانات المدخلة وحفظها في قاعدة البيانات

$routes->get('test', 'Home::page2');  // عرض بيانات السيارات من قاعدة البيانات في جدول

$routes->get('car_details/(:num)', 'Home::car_details/$1');

// app/Config/Routes.php
$routes->get('notes', 'Home::notes');                      // جميع الملاحظات

$routes->get('notes/(:num)', 'Home::notesByCar/$1');       

$routes->post('update_status/(:num)', 'Home::update_status/$1');

//$routes->post('update_status/(:num)', 'CarController::updateStatus/$1');
