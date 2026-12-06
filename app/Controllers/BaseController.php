<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Controlador base.
 *
 * - render(): página completa (cabecera, menú según rol, título, vista, pie).
 * - json() / jsonErrores(): respuestas para las peticiones asíncronas (axios)
 *   que además devuelven el token CSRF renovado en la cabecera X-CSRF-Hash.
 */
abstract class BaseController extends Controller
{
    /**
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    protected $helpers = ['url', 'form'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    /** Datos del usuario autenticado que usa la cabecera. */
    protected function datosUsuario(): array
    {
        $s = session();

        return [
            'fullname' => trim($s->get('nombres') . ' ' . $s->get('apellidos')),
            'name'     => $s->get('nombres'),
            'email'    => $s->get('email'),
            'tipo'     => $s->get('tipo'),
        ];
    }

    /**
     * @param array $data Debe incluir 'titulo' y opcionalmente 'migas'
     *                    (['Texto' => 'ruta' | null]).
     */
    protected function render(string $vista, array $data = []): string
    {
        $data = array_merge($this->datosUsuario(), $data);

        $flash = session()->getFlashdata('mensaje');
        if (is_array($flash)) {
            $data['flash'] = $flash;
        }

        return view('template/header', $data)
            . view('template/sidebar', $data)
            . view('template/pagina_inicio', $data)
            . view($vista, $data)
            . view('template/footer', $data);
    }

    /** Mensaje (toast) para mostrar en la siguiente página. */
    protected function flash(string $titulo, string $icono = 'success'): void
    {
        session()->setFlashdata('mensaje', ['titulo' => $titulo, 'icono' => $icono]);
    }

    protected function json($data, int $status = 200): ResponseInterface
    {
        return $this->response
            ->setStatusCode($status)
            ->setHeader('X-CSRF-Hash', csrf_hash())
            ->setHeader('Cache-Control', 'no-store')
            ->setJSON($data);
    }

    /** 422 con los errores de validación por campo. */
    protected function jsonErrores(array $errores, string $mensaje = 'Revise los campos marcados.'): ResponseInterface
    {
        return $this->json(['ok' => false, 'mensaje' => $mensaje, 'errores' => $errores], 422);
    }

    /** Respuesta de error sin campos (404, 409…). */
    protected function jsonFallo(string $mensaje, int $status = 400): ResponseInterface
    {
        return $this->json(['ok' => false, 'mensaje' => $mensaje], $status);
    }
}
