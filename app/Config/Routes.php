<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('health', static fn () => service('response')->setJSON(['status' => 'ok']));
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->post('logout', 'Auth::logout', ['filter' => 'operatorAuth']);
$routes->get('/', 'Home::index', ['filter' => 'operatorAuth']);
$routes->post('workspace/(:segment)', 'WisataWorkspace::create/$1', ['filter' => 'operatorAuth']);
$routes->post('workspace/(:segment)/(:num)/update', 'WisataWorkspace::update/$1/$2', ['filter' => 'operatorAuth']);
$routes->post('workspace/(:segment)/(:num)/delete', 'WisataWorkspace::delete/$1/$2', ['filter' => 'operatorAuth']);

// REST API Wisata
$routes->group('api', ['namespace' => 'App\\Controllers\\Api', 'filter' => 'apiKey'], static function ($routes) {
    $routes->resource('places', ['except' => 'new,edit']);
    $routes->resource('users', ['except' => 'new,edit']);
    $routes->resource('ratings', ['except' => 'new,edit']);
});