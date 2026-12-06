<?php

namespace App\Controllers;

use App\Models\AreaModel;

class Area extends CatalogoController
{
    protected string $modelo   = AreaModel::class;
    protected string $segmento = 'area';
    protected string $titulo   = 'Áreas';
    protected string $etiqueta = 'Área';
}
