<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public Authentication Routes
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->post('logout', 'Auth::logout');

// Protected Admin Routes
$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
    $routes->get('/', 'Home::index');

    // Students
    $routes->get('students', 'Students::index');
    $routes->get('students/create', 'Students::create');
    $routes->post('students/store', 'Students::store');
    $routes->get('students/(:num)', 'Students::show/$1');
    $routes->get('students/edit/(:num)', 'Students::edit/$1');
    $routes->post('students/update/(:num)', 'Students::update/$1');
    $routes->post('students/delete/(:num)', 'Students::delete/$1');

    // Classes
    $routes->get('classes', 'Classes::index');
    $routes->get('classes/create', 'Classes::create');
    $routes->post('classes/store', 'Classes::store');
    $routes->get('classes/edit/(:num)', 'Classes::edit/$1');
    $routes->post('classes/update/(:num)', 'Classes::update/$1');
    $routes->post('classes/delete/(:num)', 'Classes::delete/$1');

    // Subjects
    $routes->get('subjects', 'Subjects::index');
    $routes->get('subjects/create', 'Subjects::create');
    $routes->post('subjects/store', 'Subjects::store');
    $routes->get('subjects/edit/(:num)', 'Subjects::edit/$1');
    $routes->post('subjects/update/(:num)', 'Subjects::update/$1');
    $routes->post('subjects/delete/(:num)', 'Subjects::delete/$1');

    // Academic Sessions
    $routes->get('sessions', 'Sessions::index');
    $routes->get('sessions/create', 'Sessions::create');
    $routes->post('sessions/store', 'Sessions::store');
    $routes->get('sessions/edit/(:num)', 'Sessions::edit/$1');
    $routes->post('sessions/update/(:num)', 'Sessions::update/$1');
    $routes->post('sessions/activate/(:num)', 'Sessions::activate/$1');
    $routes->post('sessions/delete/(:num)', 'Sessions::delete/$1');

    // Grading & Transcripts
    $routes->get('grading', 'Grading::index');
    $routes->get('grading/create', 'Grading::create');
    $routes->post('grading/store', 'Grading::store');
    $routes->get('grading/edit/(:num)', 'Grading::edit/$1');
    $routes->post('grading/update/(:num)', 'Grading::update/$1');
    $routes->post('grading/delete/(:num)', 'Grading::delete/$1');
    $routes->get('grading/transcript/(:num)', 'Grading::transcript/$1');
});
