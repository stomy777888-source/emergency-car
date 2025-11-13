<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('form', 'Home::index');  // عرض الفورم الذي يحتوي على الحقول المدخلة
$routes->post('form', 'Home::car_post');  // معالجة البيانات المدخلة وحفظها في قاعدة البيانات

$routes->get('test', 'Home::page2');  // عرض بيانات السيارات من قاعدة البيانات في جدول
