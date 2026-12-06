<?php

namespace App\Filters;

use App\Models\UsuarioModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Exige sesión iniciada con un usuario activo.
 * Uso opcional con roles: 'auth:1,2' (ids de la tabla role).
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $id      = session()->get('user_id');
        $usuario = $id ? model(UsuarioModel::class)->find($id) : null;

        if (! $usuario || (int) $usuario->status !== 1) {
            session()->destroy();

            if ($request instanceof \CodeIgniter\HTTP\IncomingRequest && $request->isAJAX()) {
                return service('response')->setStatusCode(401)->setJSON(['error' => 'Sesión expirada']);
            }

            return redirect()->to('/login');
        }

        if ($arguments !== null && $arguments !== [] && ! in_array((string) $usuario->role_id, $arguments, true)) {
            return service('response')->setStatusCode(403)->setBody('No tienes permisos para acceder a esta sección.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $response->setHeader('Cache-Control', 'no-store, private');
    }
}
