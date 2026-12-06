<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'object';
    protected $allowedFields = ['password', 'updated_at'];

    public function buscarActivoPorUsuario(string $username): ?object
    {
        return $this->where('username', $username)->where('status', 1)->first();
    }

    /**
     * Verifica la contraseña. Acepta los hashes MD5 heredados de CI3 y,
     * si coinciden, los sustituye por password_hash() (bcrypt).
     */
    public function verificarPassword(object $usuario, string $password): bool
    {
        $hash = (string) $usuario->password;

        if (password_get_info($hash)['algo'] !== null) {
            if (! password_verify($password, $hash)) {
                return false;
            }
            if (password_needs_rehash($hash, PASSWORD_DEFAULT)) {
                $this->actualizarPassword((int) $usuario->id, $password);
            }

            return true;
        }

        if (preg_match('/^[a-f0-9]{32}$/i', $hash) === 1 && hash_equals(strtolower($hash), md5($password))) {
            $this->actualizarPassword((int) $usuario->id, $password);

            return true;
        }

        return false;
    }

    private function actualizarPassword(int $id, string $password): void
    {
        $this->update($id, [
            'password'   => password_hash($password, PASSWORD_DEFAULT),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
