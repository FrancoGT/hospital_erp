<?php

namespace App\Controllers;

use App\Models\TrabajadorModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Trabajadores. index/nuevo/editar devuelven páginas (Vue); listar, datos,
 * guardar_trabajador y eliminar son endpoints JSON consumidos con axios.
 */
class Personal extends BaseController
{
    /** Campo => [etiqueta, reglas]. */
    private const CAMPOS = [
        // Datos personales
        'codigo_persona'       => ['código de persona', 'required|max_length[50]|is_unique[trabajador_personal.codigo_persona,id,{id}]'],
        'apellido_paterno'     => ['apellido paterno', 'required|max_length[100]'],
        'apellido_materno'     => ['apellido materno', 'required|max_length[100]'],
        'nombres'              => ['nombres', 'required|max_length[150]'],
        'tipo_documento'       => ['tipo de documento', 'required|max_length[100]'],
        'nro_documento'        => ['número de documento', 'required|max_length[20]|is_unique[trabajador_personal.nro_documento,id,{id}]'],
        'fecha_nacimiento'     => ['fecha de nacimiento', 'required|valid_date[Y-m-d]'],
        'sexo'                 => ['sexo', 'required|max_length[50]'],
        'grupo_sanguineo'      => ['grupo sanguíneo', 'required|max_length[20]'],
        'estado_civil'         => ['estado civil', 'required|max_length[50]'],
        // Contacto (email, celular y teléfono son únicos en la base de datos)
        'departamento'         => ['departamento', 'permit_empty|max_length[100]'],
        'provincia'            => ['provincia', 'permit_empty|max_length[100]'],
        'email'                => ['correo electrónico', 'required|valid_email|max_length[150]|is_unique[trabajador_personal.email,id,{id}]'],
        'celular'              => ['celular', 'required|max_length[20]|is_unique[trabajador_personal.celular,id,{id}]'],
        'telefono_referencia'  => ['teléfono de referencia', 'required|max_length[20]|is_unique[trabajador_personal.telefono_referencia,id,{id}]'],
        // Información laboral
        'fecha_ingreso'        => ['fecha de ingreso', 'required|valid_date[Y-m-d]'],
        'tipo_programacion'    => ['tipo de programación', 'required|max_length[100]'],
        'regimen'              => ['régimen', 'required|max_length[100]'],
        'cargo'                => ['cargo', 'required|max_length[150]'],
        'actividad'            => ['actividad', 'required|max_length[150]'],
        'componente'           => ['componente', 'required|max_length[150]'],
        'departamento_laboral' => ['departamento laboral', 'required|max_length[150]'],
        'area'                 => ['área', 'required|max_length[150]'],
        'nivel_remunativo'     => ['nivel remunerativo', 'required|max_length[100]'],
        'condicion_laboral'    => ['condición laboral', 'required|max_length[150]'],
        'tipo_laboral'         => ['tipo laboral', 'required|max_length[150]'],
        'jefe_guardia'         => ['jefe de guardia', 'required|in_list[0,1]'],
        'especialista'         => ['especialista', 'required|in_list[0,1]'],
        'remuneracion'         => ['remuneración', 'required|decimal|greater_than_equal_to[0]'],
    ];

    /** Opciones fijas de los selectores (las de catálogos se cargan por AJAX). */
    private const OPCIONES = [
        'estado_civil'      => ['Soltero', 'Casado', 'Conviviente', 'Divorciado', 'Viudo'],
        'departamento'      => ['Arequipa', 'Lima'],
        'provincia'         => ['Arequipa', 'Callao'],
        'tipo_programacion' => ['NINGUNO', 'GUARDIAS', 'RETENES', 'RACIONAMIENTO'],
        'regimen'           => ['AFP', 'IPSS'],
        'cargo'             => ['TECNICO EN ESTADISTICA I'],
        'actividad'         => ['GESTION ADMINISTRATIVA'],
        'componente'        => ['GESTION ADMINISTRATIVA'],
        'nivel_remunativo'  => ['SERVIDOR TECNICO TF'],
        'condicion_laboral' => ['CONTRATOS TECNICOS/AUXILARES'],
        'tipo_laboral'      => ['ADMINISTRATIVOS 276'],
    ];

    public function index()
    {
        return $this->render('informacion_personal/info_personal', [
            'titulo' => 'Trabajadores',
            'migas'  => ['Personal' => null, 'Trabajadores' => null],
        ]);
    }

    public function nuevo()
    {
        return $this->formulario(null);
    }

    public function editar(int $id)
    {
        if ($this->buscarActivo($id) === null) {
            throw PageNotFoundException::forPageNotFound('Trabajador no encontrado');
        }

        return $this->formulario($id);
    }

    public function listar()
    {
        $filas = model(TrabajadorModel::class)
            ->select('id, codigo_persona, apellido_paterno, apellido_materno, nombres, tipo_documento, nro_documento, cargo, area, email, celular, status')
            ->orderBy('apellido_paterno')->orderBy('apellido_materno')
            ->activos();

        return $this->json($filas);
    }

    public function datos(int $id)
    {
        $t = $this->buscarActivo($id);

        return $t === null ? $this->jsonFallo('Trabajador no encontrado.', 404) : $this->json($t);
    }

    /** Alta (sin id) o actualización (con id). */
    public function guardar_trabajador()
    {
        $id = (int) $this->request->getPost('id');
        if ($id > 0 && $this->buscarActivo($id) === null) {
            return $this->jsonFallo('Trabajador no encontrado.', 404);
        }

        $data   = ['id' => $id > 0 ? (string) $id : ''];
        $reglas = ['id' => 'permit_empty|is_natural_no_zero'];
        foreach (self::CAMPOS as $campo => [$etiqueta, $regla]) {
            $data[$campo]   = trim((string) $this->request->getPost($campo));
            $reglas[$campo] = ['label' => $etiqueta, 'rules' => $regla];
        }

        if (! $this->validateData($data, $reglas)) {
            return $this->jsonErrores($this->validator->getErrors());
        }

        unset($data['id']);
        $data['jefe_guardia'] = (int) $data['jefe_guardia'];
        $data['especialista'] = (int) $data['especialista'];
        $data['remuneracion'] = round((float) $data['remuneracion'], 2);

        $model = model(TrabajadorModel::class);
        if ($id > 0) {
            $model->update($id, $data);
            $this->flash('Trabajador actualizado correctamente.');
        } else {
            $id = (int) $model->insert($data + ['foto' => '', 'status' => 1]);
            $this->flash('Trabajador registrado correctamente.');
        }

        return $this->json(['ok' => true, 'id' => $id, 'redirect' => site_url('personal')]);
    }

    /** Baja lógica (status = 0). */
    public function eliminar(int $id)
    {
        if ($this->buscarActivo($id) === null) {
            return $this->jsonFallo('Trabajador no encontrado.', 404);
        }

        model(TrabajadorModel::class)->update($id, ['status' => 0]);

        return $this->json(['ok' => true, 'mensaje' => 'Trabajador dado de baja.']);
    }

    private function formulario(?int $id): string
    {
        $titulo = $id ? 'Editar trabajador' : 'Nuevo trabajador';

        return $this->render('informacion_personal/registrar_trabajador', [
            'titulo'   => $titulo,
            'migas'    => ['Personal' => null, 'Trabajadores' => 'personal', $titulo => null],
            'id'       => $id,
            'opciones' => self::OPCIONES,
        ]);
    }

    private function buscarActivo(int $id): ?object
    {
        return model(TrabajadorModel::class)->where('status', 1)->find($id);
    }
}
