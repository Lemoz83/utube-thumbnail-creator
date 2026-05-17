<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'FaceSwapController::index');
$routes->post('generate', 'FaceSwapController::generate', ['filter' => 'throttle:10,1']);
$routes->get('download/(:segment)', 'FaceSwapController::download/$1');
$routes->get('generated/(:segment)', 'FaceSwapController::serveGenerated/$1');
$routes->get('uploads/(:segment)', 'FaceSwapController::serveUpload/$1');
