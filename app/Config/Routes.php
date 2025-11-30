<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Home -> login
$routes->get('/', 'AuthController::login');

// Auth
$routes->get('login', 'AuthController::login');
$routes->post('doLogin', 'AuthController::doLogin');

$routes->get('register', 'AuthController::register');
$routes->post('doRegister', 'AuthController::doRegister');

$routes->get('logout', 'AuthController::logout');

// Gallery
$routes->get('gallery', 'GalleryController::index');
$routes->post('upload', 'GalleryController::upload');
$routes->get('delete/(:any)', 'GalleryController::delete/$1');

// Admin
$routes->get('admin/users', 'AdminController::users');
$routes->get('admin/gallery/(:num)', 'AdminController::gallery/$1');
$routes->get('admin/user/edit/(:num)', 'AdminController::edit/$1');
$routes->post('admin/user/update/(:num)', 'AdminController::update/$1');
$routes->get('admin/user/delete/(:num)', 'AdminController::delete/$1');
