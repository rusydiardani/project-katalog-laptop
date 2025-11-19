<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Web Routes
$routes->get('/', 'Home::index');
$routes->get('laptop/(:num)', 'Home::detail/$1');

// Auth Routes
$routes->get('login', 'Auth::login');
$routes->post('auth/authenticate', 'Auth::authenticate');
$routes->get('logout', 'Auth::logout');

// Admin Routes (Protected)
$routes->group('admin', ['filter' => 'adminauth'], function($routes) {
    $routes->get('/', 'Admin::index');
    $routes->get('create', 'Admin::create');
    $routes->post('store', 'Admin::store');
    $routes->get('edit/(:num)', 'Admin::edit/$1');
    $routes->post('update/(:num)', 'Admin::update/$1');
    $routes->get('delete/(:num)', 'Admin::delete/$1');
});

// API Routes
$routes->group('api', ['namespace' => 'App\Controllers\Api'], function($routes) {
    // Public API endpoints
    $routes->get('laptops', 'LaptopApi::index');
    $routes->get('laptops/(:num)', 'LaptopApi::show/$1');
    $routes->post('laptops', 'LaptopApi::create');
    $routes->put('laptops/(:num)', 'LaptopApi::update/$1');
    $routes->delete('laptops/(:num)', 'LaptopApi::delete/$1');
});

// Legacy API routes (jika ada)
$routes->group('api', ['filter' => 'api_key'], function($routes) {
    // LOGIN admin (no auth token needed)
    $routes->post('login', 'AuthController::login');

    // public laptop access
    $routes->get('laptops', 'LaptopController::index');
    $routes->get('laptops/(:num)', 'LaptopController::show/$1');

    // admin (protected)
    $routes->group('admin', ['filter' => 'auth'], function($routes) {
        $routes->post('laptops', 'LaptopController::create');
        $routes->put('laptops/(:num)', 'LaptopController::update/$1');
        $routes->delete('laptops/(:num)', 'LaptopController::delete/$1');
    });
});
$routes->get('api/laptops/related/(:num)', 'LaptopController::related/$1');
$routes->post('api/contact', 'ContactController::create', ['filter' => 'api_key']);


