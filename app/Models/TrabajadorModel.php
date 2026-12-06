<?php

namespace App\Models;

use CodeIgniter\Model;

class TrabajadorModel extends Model
{
    protected $table         = 'trabajador_personal';
    protected $primaryKey    = 'id';
    protected $returnType    = 'object';
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $allowedFields = [
        'codigo_persona', 'apellido_paterno', 'apellido_materno', 'nombres',
        'nro_documento', 'tipo_documento', 'fecha_nacimiento', 'sexo', 'foto',
        'grupo_sanguineo', 'estado_civil', 'departamento', 'provincia', 'email',
        'celular', 'telefono_referencia', 'fecha_ingreso', 'tipo_programacion',
        'regimen', 'cargo', 'actividad', 'componente', 'departamento_laboral',
        'area', 'nivel_remunativo', 'condicion_laboral', 'tipo_laboral',
        'jefe_guardia', 'especialista', 'remuneracion', 'status',
    ];

    public function activos(): array
    {
        return $this->where('status', 1)->findAll();
    }

    public function contarActivos(): int
    {
        return $this->where('status', 1)->countAllResults();
    }

    public static function nombreEstado($status): string
    {
        return (int) $status === 1 ? 'Activo' : 'Inactivo';
    }
}
