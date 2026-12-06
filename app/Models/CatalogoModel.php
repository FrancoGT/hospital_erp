<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Base de las tablas catálogo (id, nombre, status, created_at, updated_at).
 * Reemplaza a los procedimientos get_areas(), get_generos(), etc. de CI3.
 */
abstract class CatalogoModel extends Model
{
    protected $primaryKey     = 'id';
    protected $returnType     = 'object';
    protected $allowedFields  = ['nombre', 'status'];
    protected $useTimestamps  = true;
    protected $dateFormat     = 'datetime';

    /** Registros activos (status = 1). */
    public function activos(): array
    {
        return $this->where('status', 1)->findAll();
    }

    public function contarActivos(): int
    {
        return $this->where('status', 1)->countAllResults();
    }
}
