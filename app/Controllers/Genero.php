<?php

namespace App\Controllers;

use App\Models\GeneroModel;

class Genero extends CatalogoController
{
    protected string $modelo   = GeneroModel::class;
    protected string $segmento = 'genero';
    protected string $titulo   = 'Géneros';
    protected string $etiqueta = 'Género';
}
