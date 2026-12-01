<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Laporan::index');
// Alias route: http://localhost:8080/laporan
$routes->get('laporan', 'Laporan::index');
