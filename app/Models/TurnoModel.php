<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Turnos asistenciales: tabla `turno` (cabecera) + `turno_asistencial` (horario).
 * El `id` que se expone a las vistas es siempre el de `turno`.
 */
class TurnoModel extends Model
{
    protected $table         = 'turno';
    protected $primaryKey    = 'id';
    protected $returnType    = 'object';
    protected $allowedFields = ['trabajador_id', 'descripcion_turno', 'dia_turno', 'status', 'created_at', 'updated_at'];

    private function consultaAsistencial()
    {
        return $this->db->table('turno tu')
            ->select('tu.id, tu.trabajador_id, tu.dia_turno, tu.status, tua.hora_entrada, tua.hora_salida, tua.info_horario, tua.tipo')
            ->join('turno_asistencial tua', 'tua.turno_id = tu.id');
    }

    /** Turnos activos de un trabajador. */
    public function asistencialesDeTrabajador(int $trabajadorId): array
    {
        return $this->consultaAsistencial()
            ->where('tu.trabajador_id', $trabajadorId)
            ->where('tu.status', 1)
            ->orderBy('tu.dia_turno')
            ->orderBy('tua.id')
            ->get()->getResult();
    }

    /** Un turno concreto (array con 0 o 1 elementos, como en CI3). */
    public function asistencialPorId(int $turnoId): array
    {
        return $this->consultaAsistencial()->where('tu.id', $turnoId)->get()->getResult();
    }

    public function guardarAsistencial(array $data): void
    {
        $now = date('Y-m-d H:i:s');
        $this->db->transException(true)->transStart();
        $this->db->table('turno')->insert([
            'trabajador_id'     => $data['id_trabajador'],
            'descripcion_turno' => 'asistencial',
            'dia_turno'         => $data['dia_turno'],
            'created_at'        => $now,
            'status'            => 1,
        ]);
        $this->db->table('turno_asistencial')->insert([
            'turno_id'     => $this->db->insertID(),
            'hora_entrada' => $data['hora_entrada'],
            'hora_salida'  => $data['hora_salida'],
            'info_horario' => $data['info_horario'],
            'tipo'         => $data['tipo'],
            'created_at'   => $now,
            'status'       => 1,
        ]);
        $this->db->transComplete();
    }

    public function actualizarAsistencial(int $turnoId, array $data): void
    {
        $now = date('Y-m-d H:i:s');
        $this->db->transException(true)->transStart();
        $this->db->table('turno')->where('id', $turnoId)->update([
            'dia_turno'  => $data['dia_turno'],
            'updated_at' => $now,
        ]);
        $this->db->table('turno_asistencial')->where('turno_id', $turnoId)->update([
            'hora_entrada' => $data['hora_entrada'],
            'hora_salida'  => $data['hora_salida'],
            'info_horario' => $data['info_horario'],
            'tipo'         => $data['tipo'],
            'updated_at'   => $now,
        ]);
        $this->db->transComplete();
    }

    /** Baja lógica (status = 0). */
    public function darDeBaja(int $turnoId): void
    {
        $this->db->table('turno')->where('id', $turnoId)->update([
            'status'     => 0,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
