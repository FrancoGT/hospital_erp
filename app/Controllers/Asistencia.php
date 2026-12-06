<?php

namespace App\Controllers;

class Asistencia extends BaseController
{
    public function index()
    {
        return $this->render('asistencia/asistencias', [
            'titulo' => 'Asistencia',
            'migas'  => ['Personal' => null, 'Asistencia' => null],
        ]);
    }
}
