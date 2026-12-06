<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        if (! in_array(session()->get('tipo'), ['1', '2'], true)) {
            // En CI3 esto redirigía a login, que volvía aquí (bucle).
            session()->destroy();

            return redirect()->to('/login')->with('error', 'Tu rol no tiene acceso al sistema.');
        }

        return $this->render('admin/dashboard', ['titulo' => 'Inicio']);
    }

    /** Indicadores de la página de inicio (petición asíncrona). */
    public function resumen()
    {
        $db  = db_connect();
        $hoy = date('Y-m-d');

        $activos = static fn (string $tabla): int => $db->table($tabla)->where('status', 1)->countAllResults();

        return $this->json([
            'trabajadores'  => $activos('trabajador_personal'),
            'turnos_hoy'    => $db->table('turno')->where('status', 1)->where('dia_turno', $hoy)->countAllResults(),
            'turnos_semana' => $db->table('turno')->where('status', 1)
                ->where('dia_turno >=', $hoy)
                ->where('dia_turno <=', date('Y-m-d', strtotime('+6 days')))
                ->countAllResults(),
            'areas'         => $activos('areas'),
            'departamentos' => $activos('departamentos'),
        ]);
    }
}
