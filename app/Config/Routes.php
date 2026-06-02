<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'User::index');
$routes->post('user/upload', 'User::upload');
$routes->get('user/viewUsers', 'User::viewUsers');