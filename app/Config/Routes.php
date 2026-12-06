<?php

use CodeIgniter\Router\RouteCollection;

/**
 * Rutas explícitas (autoRoute desactivado).
 *
 * Las páginas se sirven por GET y cargan sus datos con peticiones asíncronas
 * (Vue + axios) a los endpoints JSON. Todo POST exige token CSRF.
 *
 * @var RouteCollection $routes
 */
$routes->setAutoRoute(false);

// Autenticación
$routes->get('/', 'Login::index');
$routes->get('login', 'Login::index');
$routes->post('login', 'Login::autenticar', ['filter' => 'csrf']);
$routes->get('login/logout', 'Login::logout');

$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('dashboard/resumen', 'Dashboard::resumen');

    // Catálogos: segmento de URL => [controlador, ruta de opciones heredada de CI3]
    $catalogos = [
        'area'            => ['Area', 'get_json_areas'],
        'departamento'    => ['Departamento', 'get_json_dep'],
        'genero'          => ['Genero', 'get_json_generos'],
        'grupo_sanguineo' => ['Grupo_sanguineo', 'get_json_grupos_sanguineos'],
        'tipo_documento'  => ['Tipo_documento', 'get_json_tipos_documento'],
    ];

    foreach ($catalogos as $segmento => [$controlador, $opciones]) {
        $routes->get($segmento, $controlador . '::index');
        $routes->get($segmento . '/listar', $controlador . '::listar');
        $routes->get($segmento . '/' . $opciones, $controlador . '::opciones');
        $routes->post($segmento . '/guardar', $controlador . '::guardar', ['filter' => 'csrf']);
        $routes->post($segmento . '/eliminar/(:num)', $controlador . '::eliminar/$1', ['filter' => 'csrf']);
    }

    // Asistencia (pendiente de implementar)
    $routes->get('asistencia', 'Asistencia::index');

    // Personal
    $routes->get('personal', 'Personal::index');
    $routes->get('personal/nuevo', 'Personal::nuevo');
    $routes->get('personal/editar/(:num)', 'Personal::editar/$1');
    $routes->get('personal/listar', 'Personal::listar');
    $routes->get('personal/datos/(:num)', 'Personal::datos/$1');
    $routes->post('personal/guardar_trabajador', 'Personal::guardar_trabajador', ['filter' => 'csrf']);
    $routes->post('personal/eliminar/(:num)', 'Personal::eliminar/$1', ['filter' => 'csrf']);

    // Turnos
    $routes->get('turno', 'Turno::index');
    $routes->get('turno/gestionar_turno/(:num)', 'Turno::gestionar_turno/$1');
    $routes->get('turno/listar/(:num)', 'Turno::listar/$1');
    $routes->get('turno/json_events_asistencial/(:num)', 'Turno::json_events_asistencial/$1');
    $routes->post('turno/guardar_turno_asistencial', 'Turno::guardar_turno_asistencial', ['filter' => 'csrf']);
    $routes->post('turno/actualizar_turno_asistencial', 'Turno::actualizar_turno_asistencial', ['filter' => 'csrf']);
    $routes->post('turno/eliminar_turno_asistencial/(:num)', 'Turno::eliminar_turno_asistencial/$1', ['filter' => 'csrf']);

    // Maestro de turnos (rol Secretaria)
    $routes->get('turno_maestro', 'Turno_maestro::index');
});
