<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class Login extends BaseController
{
    public function index()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/dashboard');
        }

        return view('login/index', ['error' => session()->getFlashdata('error')]);
    }

    /**
     * Responde JSON a la petición asíncrona del formulario (Vue + axios).
     * Sin JavaScript, redirige como un formulario normal.
     */
    public function autenticar()
    {
        $ajax = $this->request->isAJAX();

        $datos = [
            'username' => trim((string) $this->request->getPost('username')),
            'password' => (string) $this->request->getPost('password'),
        ];
        $reglas = [
            'username' => ['label' => 'Usuario', 'rules' => 'required'],
            'password' => ['label' => 'Contraseña', 'rules' => 'required'],
        ];

        if (! $this->validateData($datos, $reglas)) {
            return $ajax
                ? $this->jsonErrores($this->validator->getErrors(), 'Ingrese usuario y contraseña.')
                : redirect()->to('/login')->with('error', 'Ingrese usuario y contraseña.');
        }

        $model   = model(UsuarioModel::class);
        $usuario = $model->buscarActivoPorUsuario($datos['username']);

        if (! $usuario || ! $model->verificarPassword($usuario, $datos['password'])) {
            $mensaje = 'Usuario y/o contraseña incorrectos o el usuario está inactivo.';

            // 422 y no 401: el 401 lo reserva el filtro de sesión (redirige al login).
            return $ajax ? $this->jsonErrores([], $mensaje) : redirect()->to('/login')->with('error', $mensaje);
        }

        session()->regenerate(true);
        session()->set([
            'user_id'   => (int) $usuario->id,
            'user_name' => $usuario->username,
            'nombres'   => $usuario->firstname,
            'apellidos' => $usuario->lastname,
            'email'     => $usuario->email,
            'tipo'      => (string) $usuario->role_id,
        ]);

        return $ajax
            ? $this->json(['ok' => true, 'redirect' => site_url('dashboard')])
            : redirect()->to('/dashboard');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}
