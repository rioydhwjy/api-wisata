<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// REST API Wisata
$routes->group('api', ['namespace' => 'App\Controllers\Api'], static function ($routes) {
    $routes->resource('places', ['except' => 'new,edit']);
    $routes->resource('users', ['except' => 'new,edit']);
    $routes->resource('ratings', ['except' => 'new,edit']);
});