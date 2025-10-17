<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
//desplegar la vista
$routes->get('/websocket', 'WebSocketController::index');
