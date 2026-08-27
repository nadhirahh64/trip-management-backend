<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->group('api', function($routes) {
    $routes->post('auth/register', 'Auth::register');
    $routes->post('auth/login', 'Auth::login');
    $routes->post('auth/logout', 'Auth::logout');
    $routes->get('auth/me', 'Auth::me');

    $routes->get('trips', 'Trip::index');
    $routes->get('trips/(:num)', 'Trip::show/$1');
    $routes->post('trips', 'Trip::create');
    $routes->put('trips/(:num)', 'Trip::update/$1');
    $routes->delete('trips/(:num)', 'Trip::delete/$1');

    $routes->get('trips/(:num)/participants', 'Participant::byTrip/$1');
    $routes->post('participants', 'Participant::create');
    $routes->put('participants/(:num)', 'Participant::update/$1');
    $routes->delete('participants/(:num)', 'Participant::delete/$1');
});
$routes->get('/', 'Home::index');
