<?php

namespace App\Controllers;

use App\Models\GrupoSanguineoModel;

class Grupo_sanguineo extends CatalogoController
{
    protected string $modelo   = GrupoSanguineoModel::class;
    protected string $segmento = 'grupo_sanguineo';
    protected string $titulo   = 'Grupos Sanguíneos';
    protected string $etiqueta = 'Grupo Sanguíneo';
}
