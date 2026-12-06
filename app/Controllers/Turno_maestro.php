<?php

namespace App\Controllers;

/**
 * "Maestro de turnos" (menú del rol Secretaria): misma lista de trabajadores
 * que Turnos, desde donde se gestiona el horario de cada uno.
 * En CI3 esta página mostraba por error la lista de géneros.
 */
class Turno_maestro extends BaseController
{
    public function index()
    {
        return $this->render('turno/buscar_trabajador', [
            'titulo' => 'Maestro de turnos',
            'migas'  => ['Maestro de turnos' => null],
        ]);
    }
}
