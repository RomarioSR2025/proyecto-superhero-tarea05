<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/reportes/r1', 'ReporteController::getReporte1');
$routes->get('/reportes/r2','ReporteController::getReport2');
$routes->get('/reportes/r3','ReporteController::getReport3');
$routes->get('/reportes/r4', 'ReporteController::getFiltro');
$routes->get('/reporte/pdfFiltro', 'ReporteController::pdfFiltro');
$routes->get('reportes/r5', 'ReporteController::getReport5');
$routes->get('reportes/r5/pdf', 'ReporteController::pdfReporte5');
$routes->get('test-db', 'ReporteController::testDbConnection');

