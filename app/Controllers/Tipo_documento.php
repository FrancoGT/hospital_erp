<?php

namespace App\Controllers;

use App\Models\TipoDocumentoModel;

class Tipo_documento extends CatalogoController
{
    protected string $modelo   = TipoDocumentoModel::class;
    protected string $segmento = 'tipo_documento';
    protected string $titulo   = 'Tipos de Documento';
    protected string $etiqueta = 'Tipo de Documento';
}
