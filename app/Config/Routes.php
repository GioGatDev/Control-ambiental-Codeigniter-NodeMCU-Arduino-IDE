<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('welcome', 'Home::index');
$routes->get('proyectos', 'Proyectos::index');

$routes->get('sensores/temp', 'Sensores::temp');
$routes->get('sensores/hum', 'Sensores::hum');
$routes->get('sensores/gas', 'Sensores::gas');
$routes->get('sensores/fuego', 'Sensores::fuego');
$routes->get('sensores/luz', 'Sensores::luz');
$routes->get('sensores/getSensorTemperatura', 'Sensores::temp');

$routes->get('sensores/temp.php', 'Sensores::temp');
$routes->get('sensores/hum.php', 'Sensores::hum');
$routes->get('sensores/gas.php', 'Sensores::gas');
$routes->get('sensores/fuego.php', 'Sensores::fuego');
$routes->get('sensores/luz.php', 'Sensores::luz');
$routes->get('sensores/getSensorTemperatura.php', 'Sensores::temp');

$routes->match(['get', 'post'], 'datos/enviardatos', 'Sensores::store');
$routes->match(['get', 'post'], 'datos/enviardatos.php', 'Sensores::store');
