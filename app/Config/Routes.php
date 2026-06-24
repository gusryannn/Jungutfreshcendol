<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Pages::index');
$routes->get('menu', 'Pages::menu');
$routes->get('about', 'Pages::about');
$routes->get('kontak', 'Pages::kontak');
$routes->get('cart', 'Pages::cart');

// Payment Routes
$routes->post('payment/checkout', 'Payment::checkout');
$routes->post('payment/notification', 'Payment::notification');
$routes->get('payment/success', 'Payment::success');

// Staff Auth Routes
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/loginProcess', 'Auth::loginProcess');
$routes->get('auth/logout', 'Auth::logout');

// Customer Auth Routes
$routes->get('customer/auth', 'CustomerAuth::showLoginRegister');
$routes->post('customer/register', 'CustomerAuth::register');
$routes->post('customer/login', 'CustomerAuth::login');
$routes->get('customer/logout', 'CustomerAuth::logout');
$routes->get('customer/checkLogin', 'CustomerAuth::checkLogin');

// Notification Route
$routes->post('notification/getUpdates', 'Notification::getUpdates');

// Review Routes
$routes->get('review/getAll', 'Review::getAll');
$routes->post('review/submit', 'Review::submit');

// Chat Routes
$routes->get('chat/getMessages/(:segment)', 'Chat::getMessages/$1');
$routes->post('chat/sendMessage', 'Chat::sendMessage');

// Admin & Kurir
$routes->get('admin', 'Admin::index', ['filter' => 'staffAuth:admin']);
$routes->get('kurir', 'Kurir::index', ['filter' => 'staffAuth:kurir']);

// Order Routes
$routes->get('order/track/(:segment)', 'Order::track/$1');
$routes->match(['get', 'post'], 'order/courierUpdate/(:segment)', 'Order::courierUpdate/$1');
$routes->get('pesanan', 'Order::history');
$routes->post('order/getHistory', 'Order::getHistory');
