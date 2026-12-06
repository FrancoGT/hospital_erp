<?php

namespace App\Controllers;

use App\Models\CatalogoModel;

/**
 * Catálogos (Área, Departamento, Género, Grupo sanguíneo, Tipo de documento).
 *
 * index() devuelve la página (Vue); el resto son endpoints JSON que la página
 * consume con axios: listar, guardar (alta/edición) y eliminar (baja lógica).
 */
abstract class CatalogoController extends BaseController
{
    /** @var class-string<CatalogoModel> */
    protected string $modelo;

    /** Segmento de URL, p. ej. 'area'. */
    protected string $segmento;

    /** Título del listado, p. ej. 'Áreas'. */
    protected string $titulo;

    /** Nombre en singular, p. ej. 'Área'. */
    protected string $etiqueta;

    protected function modelo(): CatalogoModel
    {
        return model($this->modelo);
    }

    public function index()
    {
        return $this->render('catalogo/listado', [
            'titulo'   => $this->titulo,
            'migas'    => ['Catálogos' => null, $this->titulo => null],
            'segmento' => $this->segmento,
            'etiqueta' => $this->etiqueta,
        ]);
    }

    public function listar()
    {
        $filas = array_map(
            static fn ($f) => ['id' => (int) $f->id, 'nombre' => $f->nombre],
            $this->modelo()->orderBy('nombre')->activos(),
        );

        return $this->json($filas);
    }

    public function guardar()
    {
        $id     = (int) $this->request->getPost('id');
        $nombre = trim((string) $this->request->getPost('nombre'));

        if (! $this->validateData(['nombre' => $nombre], ['nombre' => ['label' => 'nombre', 'rules' => 'required|max_length[255]']])) {
            return $this->jsonErrores($this->validator->getErrors());
        }

        $modelo = $this->modelo();

        if ($id > 0 && $modelo->where('status', 1)->find($id) === null) {
            return $this->jsonFallo($this->etiqueta . ' no encontrado(a).', 404);
        }

        $repetido = $modelo->where('status', 1)->where('nombre', $nombre)->where('id !=', $id)->first();
        if ($repetido !== null) {
            return $this->jsonErrores(['nombre' => 'Ya existe un registro activo con este nombre.']);
        }

        if ($id > 0) {
            $modelo->update($id, ['nombre' => $nombre]);
            $mensaje = 'Registro actualizado correctamente.';
        } else {
            $id      = (int) $modelo->insert(['nombre' => $nombre, 'status' => 1]);
            $mensaje = 'Registro guardado correctamente.';
        }

        return $this->json(['ok' => true, 'mensaje' => $mensaje, 'registro' => ['id' => $id, 'nombre' => $nombre]]);
    }

    /** Baja lógica (status = 0). */
    public function eliminar(int $id)
    {
        if ($this->modelo()->where('status', 1)->find($id) === null) {
            return $this->jsonFallo($this->etiqueta . ' no encontrado(a).', 404);
        }

        $this->modelo()->update($id, ['status' => 0]);

        return $this->json(['ok' => true, 'mensaje' => 'Registro dado de baja.']);
    }

    /** Opciones para los selectores del formulario de personal: [{id, text}]. */
    public function opciones()
    {
        $data = [];
        foreach ($this->modelo()->orderBy('nombre')->activos() as $row) {
            $data[] = ['id' => $row->nombre, 'text' => $row->nombre];
        }

        return $this->json($data);
    }
}
