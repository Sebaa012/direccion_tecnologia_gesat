<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('/debug/tickets/history', 'Solicitudes\SolicitudController::debugTicket');

$routes->get('/login', 'Users\LoginController::viewLogin');

$routes->group('solicitudes', ['namespace' => 'App\Controllers\Solicitudes'],
    function ($routes) {
        $routes->get('/', 'SolicitudController::solicitudes');
        $routes->post('guardar', 'SolicitudController::setSolicitud');
        $routes->get('pdf_ticket/(:num)', 'ReportController::pdfTicket/$1', ['namespace' => 'App\Controllers\Reportes']);
    }
);

$routes->post('/Users/LoginController/login', 'Users\LoginController::login');


$routes->get('/reportes', 'Reportes\ReportController::reportView');
$routes->get('/reportes/bitacora', 'Reportes\ReportController::generateReportBitacoras');
$routes->post('/reportes/historial', 'Reportes\ReportController::generateReportSolicitudes');



$routes->post('/logout', 'Users\LoginController::logout');
$routes->post('notificaciones/suscribir', 'Notificaciones\NotificacionController::suscribir');
$routes->get('notificaciones/estado-sesion', 'Notificaciones\NotificacionController::estadoSesion');
$routes->get('solicitudes/tickets', 'Solicitudes\SolicitudController::viewUserTickets');
$routes->group(
    'administration',
    ['namespace' => 'App\Controllers\Users'],
    function ($routes) {
        $routes->get('/', 'UserController::userAdministration');
        $routes->get('consult', 'UserController::usuarios');
        $routes->get('insert', 'UserController::InsertUser');
        $routes->post('saveUser', 'UserController::saveUser');
        $routes->get('updateUser/(:num)', 'UserController::viewUpdateUser/$1');
        $routes->post('updateUser/(:num)', 'UserController::updateUser/$1');
        $routes->post('disableUser/(:num)', 'UserController::disableUser/$1');
    }
);

$routes->group(
    'tickets',
    ['namespace' => 'App\Controllers\Solicitudes'],
    function ($routes) {
        $routes->post('resolve/(:num)', 'SolicitudController::resolveTicket/$1');
        $routes->post('escalar/(:num)', 'SolicitudController::escalarTicket/$1');
        $routes->get('seguimiento', 'SolicitudController::seguimiento');
        $routes->get('mytickets', 'SolicitudController::misTickets');
        $routes->get('mytickets/listar', 'SolicitudController::listarMisTicketsAjax');
        $routes->get('listar', 'SolicitudController::listarTicketsAjax');
        $routes->get('dashboard', 'SolicitudController::dashboard');
        $routes->get('insert', 'SolicitudController::debugTicketInsert');
        $routes->post('asignar', 'SolicitudController::asignarTicketsAjax');
        $routes->post('reasignar', 'SolicitudController::reasignarTicket');
        $routes->get('pendientes', 'SolicitudController::ticketsPendientes');
    }
);
