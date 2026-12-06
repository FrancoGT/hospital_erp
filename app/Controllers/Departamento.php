<?php

namespace App\Controllers;

use App\Models\DepartamentoModel;

class Departamento extends CatalogoController
{
    protected string $modelo   = DepartamentoModel::class;
    protected string $segmento = 'departamento';
    protected string $titulo   = 'Departamentos';
    protected string $etiqueta = 'Departamento';
}
