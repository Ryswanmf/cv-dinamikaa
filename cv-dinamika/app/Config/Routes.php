<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/tentang-kami', 'Home::about');
$routes->get('/portofolio', 'Home::portfolio');
$routes->get('/produk', 'Home::products');
$routes->get('/produk/detail', 'Home::productDetail');
$routes->get('/blog', 'Home::blog');
$routes->get('/blog/detail', 'Home::blogDetail');
$routes->get('/kontak', 'Home::contact');

// Auth Routes
$routes->get('/login', 'Login::index');
$routes->post('/login', 'Login::index');
$routes->get('/logout', 'Login::logout');

// Admin Routes (Protected)
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Admin::index');
    $routes->get('settings', 'Admin\Settings::index');
    $routes->post('settings/update', 'Admin\Settings::update');

    // Projects
    $routes->get('projects', 'Admin\Projects::index');
    $routes->get('projects/create', 'Admin\Projects::create');
    $routes->post('projects/store', 'Admin\Projects::store');
    $routes->get('projects/edit/(:num)', 'Admin\Projects::edit/$1');
    $routes->post('projects/update/(:num)', 'Admin\Projects::update/$1');
    $routes->get('projects/delete/(:num)', 'Admin\Projects::delete/$1');
});

// Redirect /admin/login to /login for consistency
$routes->get('/admin/login', function() {
    return redirect()->to('/login');
});
