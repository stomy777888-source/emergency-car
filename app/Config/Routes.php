<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// الصفحة الرئيسية تحوّل إلى جدول المركبات
$routes->addRedirect('/', 'test');

// فورم إضافة مركبة + حفظها
$routes->get('form', 'Home::index');
$routes->post('form', 'Home::car_post');

// جدول المركبات
$routes->get('test', 'Home::page2');

// تفاصيل مركبة وتحديث حالتها
$routes->get('car_details/(:num)', 'Home::car_details/$1');
$routes->post('update_status/(:num)', 'Home::update_status/$1');
