<?php

namespace App\Controllers;

use App\Models\TrabajadorModel;
use App\Models\TurnoModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Turnos asistenciales. index/gestionar_turno devuelven páginas (Vue); el resto
 * son endpoints JSON consumidos con axios.
 */
class Turno extends BaseController
{
    /**
     * Horarios disponibles => tipo de turno.
     * En CI3 el switch no tenía `break` y todo terminaba como 'MN'.
     */
    private const TIPOS = [
        '7:00 - 13:00'                 => 'D',
        '13:00 - 19:00'                => 'T',
        '7:00 - 19:00'                 => 'MT',
        '19:00 - 7:00'                 => 'N',
        '13:00 - 7:00'                 => '',
        '8:00 - 14:00'                 => 'MN',
        '14:00 - 20:00'                => 'MN',
        '7:00 - 13:00 | 19:00 - 7:00'  => 'MN',
        '8:00 - 14:00 | 14:00 - 20:00' => 'MN',
    ];

    /** Lista de trabajadores para elegir a quién gestionar turnos. */
    public function index()
    {
        return $this->render('turno/buscar_trabajador', [
            'titulo' => 'Turnos',
            'migas'  => ['Personal' => null, 'Turnos' => null],
        ]);
    }

    public function gestionar_turno(int $id)
    {
        $t = model(TrabajadorModel::class)->where('status', 1)->find($id);
        if ($t === null) {
            throw PageNotFoundException::forPageNotFound('Trabajador no encontrado');
        }

        $volver = session('tipo') === '2' ? 'turno_maestro' : 'turno';

        return $this->render('turno/gestionar_turno', [
            'titulo'     => 'Turnos de ' . $t->nombres . ' ' . $t->apellido_paterno,
            'migas'      => ['Turnos' => $volver, $t->apellido_paterno . ' ' . $t->apellido_materno . ', ' . $t->nombres => null],
            'trabajador' => $t,
            'horarios'   => array_keys(self::TIPOS),
        ]);
    }

    public function listar(int $id)
    {
        return $this->json(model(TurnoModel::class)->asistencialesDeTrabajador($id));
    }

    /** Eventos para FullCalendar. */
    public function json_events_asistencial(int $id)
    {
        $data = [];
        foreach (model(TurnoModel::class)->asistencialesDeTrabajador($id) as $turno) {
            $data[] = [
                'id'              => (int) $turno->id,
                'title'           => $turno->info_horario . ($turno->tipo !== '' ? ' (' . $turno->tipo . ')' : ''),
                'start'           => $turno->dia_turno,
                'allDay'          => true,
                'backgroundColor' => '#2a9d5c',
                'borderColor'     => '#2a9d5c',
                'textColor'       => '#ffffff',
            ];
        }

        return $this->json($data);
    }

    /** Alta. Un horario doble ("A | B") crea dos turnos el mismo día. */
    public function guardar_turno_asistencial()
    {
        $trabajadorId = (int) $this->request->getPost('id');
        if (model(TrabajadorModel::class)->where('status', 1)->find($trabajadorId) === null) {
            return $this->jsonFallo('Trabajador no encontrado.', 404);
        }

        $datos = $this->validarTurno('info_horario', 'dia_turno');
        if (! is_array($datos)) {
            return $datos;
        }
        [$infoHorario, $diaTurno] = $datos;

        $model    = model(TurnoModel::class);
        $horarios = $this->separarHorarios($infoHorario);
        foreach ($horarios as [$entrada, $salida, $info]) {
            $model->guardarAsistencial([
                'id_trabajador' => $trabajadorId,
                'hora_entrada'  => $entrada,
                'hora_salida'   => $salida,
                'info_horario'  => $info,
                'dia_turno'     => $diaTurno,
                'tipo'          => self::TIPOS[$infoHorario],
            ]);
        }

        return $this->json(['ok' => true, 'mensaje' => count($horarios) > 1 ? 'Turnos asignados correctamente.' : 'Turno asignado correctamente.']);
    }

    public function actualizar_turno_asistencial()
    {
        $turnoId = (int) $this->request->getPost('id_turno');
        $model   = model(TurnoModel::class);
        $turno   = $model->where('status', 1)->find($turnoId);
        if ($turno === null) {
            return $this->jsonFallo('Turno no encontrado.', 404);
        }

        $datos = $this->validarTurno('info_horario', 'dia_turno', true);
        if (! is_array($datos)) {
            return $datos;
        }
        [$infoHorario, $diaTurno] = $datos;

        [[$entrada, $salida]] = $this->separarHorarios($infoHorario);
        $model->actualizarAsistencial($turnoId, [
            'hora_entrada' => $entrada,
            'hora_salida'  => $salida,
            'info_horario' => $infoHorario,
            'dia_turno'    => $diaTurno,
            'tipo'         => self::TIPOS[$infoHorario],
        ]);

        return $this->json(['ok' => true, 'mensaje' => 'Turno actualizado correctamente.']);
    }

    /** Baja lógica (status = 0). */
    public function eliminar_turno_asistencial(int $id)
    {
        $model = model(TurnoModel::class);
        if ($model->where('status', 1)->find($id) === null) {
            return $this->jsonFallo('Turno no encontrado.', 404);
        }

        $model->darDeBaja($id);

        return $this->json(['ok' => true, 'mensaje' => 'Turno dado de baja.']);
    }

    /**
     * Valida horario y fecha. Devuelve [horario, fecha] o la respuesta 422.
     *
     * @return array{0:string,1:string}|\CodeIgniter\HTTP\ResponseInterface
     */
    private function validarTurno(string $campoHorario, string $campoFecha, bool $soloSimple = false)
    {
        $horarios = array_keys(self::TIPOS);
        if ($soloSimple) {
            $horarios = array_values(array_filter($horarios, static fn ($h) => ! str_contains($h, '|')));
        }

        $datos = [
            'info_horario' => trim((string) $this->request->getPost($campoHorario)),
            'dia_turno'    => trim((string) $this->request->getPost($campoFecha)),
        ];
        $reglas = [
            'info_horario' => ['label' => 'horario', 'rules' => 'required|in_list[' . implode(',', $horarios) . ']'],
            'dia_turno'    => ['label' => 'fecha', 'rules' => 'required|valid_date[Y-m-d]'],
        ];

        if (! $this->validateData($datos, $reglas)) {
            return $this->jsonErrores($this->validator->getErrors());
        }

        return [$datos['info_horario'], $datos['dia_turno']];
    }

    /**
     * "7:00 - 13:00 | 19:00 - 7:00" => [['7:00','13:00','7:00 - 13:00'], ['19:00','7:00','19:00 - 7:00']]
     *
     * @return list<array{0:string,1:string,2:string}>
     */
    private function separarHorarios(string $infoHorario): array
    {
        $resultado = [];
        foreach (explode(' | ', $infoHorario) as $tramo) {
            [$entrada, $salida] = explode(' - ', $tramo);
            $resultado[] = [$entrada, $salida, $tramo];
        }

        return $resultado;
    }
}
