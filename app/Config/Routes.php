<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('plc-hmi', 'Home::plcHmi');
$routes->get('lab-view', 'Home::labView');
$routes->get('control-panel', 'Home::controlPanel');
$routes->get('endurance-test', 'Home::enduranceTest');
$routes->get('eol', 'Home::eol');
$routes->get('iot', 'Home::iot');

$routes->post('contact/send', 'ContactController::send');
